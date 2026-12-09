<?php
/**
 * dal/dal_profile.php — profile functions: server-side validation, save, get list, get one.
 * Pages never write SQL; they call these functions.
 */
require_once __DIR__ . '/dal_db.php';

/** Thrown for problems we can show to the user (duplicate PAN, profile not found ...). */
class ProfileException extends RuntimeException {}

const PROFILE_STATES = [
    'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat',
    'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh',
    'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab',
    'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand',
    'West Bengal', 'Andaman and Nicobar Islands', 'Chandigarh',
    'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Jammu and Kashmir', 'Ladakh',
    'Lakshadweep', 'Puducherry',
];

const PROFILE_MAX_CONTACTS = 5;
const PAN_HOLDER_TYPES = 'PCHFATBLJG';

/* ------------------------------------------------------------------ */
/* Server-side validation (same rules as js/profile-form.js)           */
/* ------------------------------------------------------------------ */

function gstChecksumOk(string $g): bool
{
    $chars = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $sum = 0;
    for ($i = 0; $i < 14; $i++) {
        $v = strpos($chars, $g[$i]) * ($i % 2 === 0 ? 1 : 2);
        $sum += intdiv($v, 36) + ($v % 36);
    }
    return $chars[(36 - ($sum % 36)) % 36] === $g[14];
}

/**
 * @return array{0: array, 1: array}  [cleanData, errors]  — errors is field => message (empty = valid)
 */
function validateProfileInput(array $in): array
{
    $err = [];
    $str = static fn($k) => (isset($in[$k]) && is_string($in[$k])) ? trim($in[$k]) : '';

    $d = ['id' => max(0, (int)($in['profile_id'] ?? 0))];

    // Profile information
    $d['profile_type'] = $str('profile_type');
    if (!in_array($d['profile_type'], ['Party', 'Broker'], true)) $err['profile_type'] = 'Select a valid profile type.';

    $d['profile_name'] = $str('profile_name');
    if ($d['profile_name'] === '') $err['profile_name'] = 'Enter profile name.';
    elseif (!preg_match('/^[\p{L}\p{M}\p{N}][\p{L}\p{M}\p{N}\s.,&\'()\/-]{1,99}$/u', $d['profile_name']))
        $err['profile_name'] = "Use letters, numbers and . , & ' ( ) / - only (2 to 100 characters).";

    // Addresses
    foreach (['perm' => 'permanent', 'temp' => 'temporary'] as $p => $word) {
        $a = $d[$p . '_address'] = $str($p . '_address');
        if ($a === '') $err[$p . '_address'] = "Enter $word address.";
        elseif (!preg_match('/^.{5,250}$/us', $a) || preg_match('/[<>\x00-\x08\x0B\x0C\x0E-\x1F]/', $a))
            $err[$p . '_address'] = 'Enter 5 to 250 characters. The characters < and > are not allowed.';

        $pin = $d[$p . '_pin'] = $str($p . '_pin');
        if ($pin === '') $err[$p . '_pin'] = "Enter $word PIN code.";
        elseif (!preg_match('/^[1-9][0-9]{5}$/', $pin)) $err[$p . '_pin'] = 'Enter a valid 6-digit PIN code.';

        foreach (['city', 'district'] as $k) {
            $v = $d[$p . '_' . $k] = $str($p . '_' . $k);
            if ($v === '') $err[$p . '_' . $k] = "Enter $word $k.";
            elseif (!preg_match('/^\p{L}[\p{L}\p{M}\s.\'()-]{1,49}$/u', $v))
                $err[$p . '_' . $k] = "Enter a valid $k (letters only, 2 to 50 characters).";
        }

        $st = $d[$p . '_state'] = $str($p . '_state');
        if ($st === '') $err[$p . '_state'] = "Select $word state.";
        elseif (!in_array($st, PROFILE_STATES, true)) $err[$p . '_state'] = 'Select a valid state.';
    }

    // Contacts
    foreach (['mobiles' => 'mobile number', 'emails' => 'email address'] as $key => $noun) {
        $isMobile = $key === 'mobiles';
        $list = (isset($in[$key]) && is_array($in[$key])) ? array_values($in[$key]) : [];
        $clean = [];
        if (count($list) < 1) $err[$key] = "Add at least one $noun.";
        elseif (count($list) > PROFILE_MAX_CONTACTS) $err[$key] = 'You can add at most ' . PROFILE_MAX_CONTACTS . " {$noun}s.";
        else {
            $seen = [];
            foreach ($list as $i => $raw) {
                $v = is_string($raw) ? trim($raw) : '';
                if (!$isMobile) $v = strtolower($v);
                $clean[] = $v;
                if ($v === '') { $err["$key.$i"] = "Enter $noun."; continue; }
                if ($isMobile) {
                    if (!preg_match('/^[6-9][0-9]{9}$/', $v)) { $err["$key.$i"] = 'Enter a valid 10-digit mobile number starting with 6, 7, 8 or 9.'; continue; }
                } elseif (strlen($v) > 254 || !preg_match('/^[A-Za-z0-9._%+-]+@[A-Za-z0-9-]+(\.[A-Za-z0-9-]+)*\.[A-Za-z]{2,}$/', $v)) {
                    $err["$key.$i"] = 'Enter a valid email address, e.g. name@example.com.'; continue;
                }
                if (isset($seen[$v])) $err["$key.$i"] = "This $noun is already entered above.";
                $seen[$v] = true;
            }
        }
        $d[$key] = $clean;
    }

    // Tax
    $d['tds'] = in_array($in['tds'] ?? false, [true, 1, '1', 'yes', 'true'], true);

    $d['pan'] = strtoupper($str('pan'));
    if ($d['pan'] === '') $err['pan'] = 'Enter PAN number.';
    elseif (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $d['pan'])) $err['pan'] = 'Enter a valid PAN in the format ABCDE1234F.';
    elseif (strpos(PAN_HOLDER_TYPES, $d['pan'][3]) === false) $err['pan'] = 'The 4th character of a PAN must be one of P, C, H, F, A, T, B, L, J, G.';

    $d['gst'] = strtoupper($str('gst'));
    if ($d['gst'] !== '') {
        $g = $d['gst'];
        if (!preg_match('/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/', $g)) $err['gst'] = 'Enter a valid 15-character GST number.';
        else {
            $code = (int)substr($g, 0, 2);
            if (!(($code >= 1 && $code <= 38) || $code === 97 || $code === 99)) $err['gst'] = 'The first two digits of a GST number must be a valid state code.';
            elseif (strpos(PAN_HOLDER_TYPES, $g[5]) === false) $err['gst'] = 'The PAN inside this GST number is not valid.';
            elseif (!gstChecksumOk($g)) $err['gst'] = 'This GST number fails the check-digit test. Re-check the last character.';
            elseif (!isset($err['pan']) && substr($g, 2, 10) !== $d['pan']) $err['pan'] = 'PAN does not match the PAN inside the GST number.';
        }
    }

    return [$d, $err];
}

/* ------------------------------------------------------------------ */
/* Save / read                                                         */
/* ------------------------------------------------------------------ */

/**
 * Insert (id = 0) or update (id > 0) a profile. $d must come from validateProfileInput().
 * @return array{id:int, code:string}
 * @throws ProfileException for user-facing problems, PDOException for anything else
 */
function saveProfile(array $d): array
{
    $pdo = getDB();
    $cols = ['profile_type', 'profile_name',
             'perm_address', 'perm_pin', 'perm_city', 'perm_district', 'perm_state',
             'temp_address', 'temp_pin', 'temp_city', 'temp_district', 'temp_state', 'tds', 'pan', 'gst'];
    $vals = [];
    foreach ($cols as $c) $vals[] = $d[$c] ?? null;
    $vals[array_search('tds', $cols)] = $d['tds'] ? 1 : 0;
    $vals[array_search('gst', $cols)] = ($d['gst'] ?? '') === '' ? null : $d['gst'];

    $pdo->beginTransaction();
    try {
        $id = (int)$d['id'];
        if ($id > 0) {
            $q = $pdo->prepare('SELECT code FROM profiles WHERE id = ?');
            $q->execute([$id]);
            $code = $q->fetchColumn();
            if ($code === false) throw new ProfileException('This profile no longer exists.');
            $set = implode(', ', array_map(fn($c) => "$c = ?", $cols));
            $pdo->prepare("UPDATE profiles SET $set WHERE id = ?")->execute([...$vals, $id]);
            $pdo->prepare('DELETE FROM profile_contacts WHERE profile_id = ?')->execute([$id]);
        } else {
            $ph = implode(', ', array_fill(0, count($cols), '?'));
            $pdo->prepare('INSERT INTO profiles (' . implode(', ', $cols) . ") VALUES ($ph)")->execute($vals);
            $id = (int)$pdo->lastInsertId();
            $code = sprintf('PRF-%04d', $id);
            $pdo->prepare('UPDATE profiles SET code = ? WHERE id = ?')->execute([$code, $id]);
        }

        $ins = $pdo->prepare('INSERT INTO profile_contacts (profile_id, type, value, sort_order) VALUES (?, ?, ?, ?)');
        foreach (['mobile' => 'mobiles', 'email' => 'emails'] as $type => $key) {
            foreach ($d[$key] as $i => $v) $ins->execute([$id, $type, $v, $i]);
        }
        $pdo->commit();
        return ['id' => $id, 'code' => (string)$code];
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) $pdo->rollBack();
        if ($e instanceof PDOException && (string)$e->getCode() === '23000') {
            throw new ProfileException('A profile with this PAN already exists.');
        }
        throw $e;
    }
}

/** Attach mobiles[] / emails[] to profile rows and cast types. */
function hydrateProfiles(array $rows): array
{
    if (!$rows) return [];
    $ids = array_column($rows, 'id');
    $in  = implode(',', array_fill(0, count($ids), '?'));
    $q = getDB()->prepare("SELECT profile_id, type, value FROM profile_contacts WHERE profile_id IN ($in) ORDER BY profile_id, sort_order, id");
    $q->execute($ids);
    $contacts = [];
    foreach ($q as $c) $contacts[$c['profile_id']][$c['type']][] = $c['value'];

    foreach ($rows as &$r) {
        $r['id']      = (int)$r['id'];
        $r['tds']     = (bool)$r['tds'];
        $r['gst']     = (string)($r['gst'] ?? '');
        $r['mobiles'] = $contacts[$r['id']]['mobile'] ?? [];
        $r['emails']  = $contacts[$r['id']]['email'] ?? [];
    }
    return $rows;
}

/** All profiles for the list page (newest first). */
function getProfiles(): array
{
    $rows = getDB()->query('SELECT * FROM profiles ORDER BY id DESC')->fetchAll();
    return hydrateProfiles($rows);
}

/** One profile (for the edit form) or null. */
function getProfileById(int $id): ?array
{
    $q = getDB()->prepare('SELECT * FROM profiles WHERE id = ?');
    $q->execute([$id]);
    $row = $q->fetch();
    return $row ? hydrateProfiles([$row])[0] : null;
}