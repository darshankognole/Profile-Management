<?php
/** Shared PHP helpers: escaping, icons, button classes and form-field renderers. */

const INPUT_CLS = 'block w-full rounded-md border border-stone-300 bg-white px-3 text-sm text-stone-900 placeholder:text-stone-400 transition focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/20 disabled:cursor-not-allowed disabled:bg-stone-100 disabled:text-stone-500 [&[readonly]]:cursor-not-allowed [&[readonly]]:bg-stone-100 [&[readonly]]:text-stone-500 aria-[invalid=true]:border-red-500 aria-[invalid=true]:focus:ring-red-500/20';
const BTN_PRIMARY = 'inline-flex h-10 items-center justify-center gap-2 rounded-md bg-brand-600 px-4 text-sm font-medium text-white transition hover:bg-brand-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2 disabled:opacity-50';
const BTN_SECONDARY = 'inline-flex h-10 items-center justify-center gap-2 rounded-md border border-stone-300 bg-white px-4 text-sm font-medium text-stone-700 transition hover:bg-stone-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-600 focus-visible:ring-offset-2 disabled:opacity-50';

function e($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function icon(string $name, string $cls = 'h-5 w-5'): string
{
    static $p = [
        'user'     => 'M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z',
        'users'    => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z',
        'cube'     => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9',
        'book'     => 'M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25',
        'document' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z',
        'bars'     => 'M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5',
        'collapse' => 'M18.75 19.5l-7.5-7.5 7.5-7.5m-6 15L5.25 12l7.5-7.5',
        'x'        => 'M6 18L18 6M6 6l12 12',
        'plus'     => 'M12 4.5v15m7.5-7.5h-15',
        'trash'    => 'M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0',
        'pencil'   => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125',
        'logout'   => 'M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75',
        'check'    => 'M4.5 12.75l6 6 9-13.5',
        'table'    => 'M3.75 5.25h16.5v13.5H3.75zM3.75 10.5h16.5M3.75 15h16.5M9.75 5.25v13.5',
        'grid'     => 'M4.5 4.5h6v6h-6zM13.5 4.5h6v6h-6zM4.5 13.5h6v6h-6zM13.5 13.5h6v6h-6z',
    ];
    return '<svg class="' . $cls . ' shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="' . $p[$name] . '"/></svg>';
}

/**
 * Label + control + hint + error slot. $GLOBALS['profile'] supplies prefilled values.
 * data-rule picks the JS/PHP validation rule: select | name | address | location | pin | pan | gst
 * Options: type, rule, required, options, span, placeholder, maxlength, inputmode, autocomplete, upper, digits, hint
 */
function field(string $label, string $name, array $o = []): void
{
    $type = $o['type'] ?? 'text';
    $req  = $o['required'] ?? true;
    $rule = $o['rule'] ?? ($type === 'select' ? 'select' : 'name');
    $val  = $o['value'] ?? ($GLOBALS['profile'][$name] ?? '');
    $attr = ' id="' . e($name) . '" name="' . e($name) . '" data-label="' . e($label) . '" data-rule="' . e($rule) . '"' . ($req ? ' required' : '');
    foreach (['placeholder', 'maxlength', 'inputmode', 'autocomplete'] as $a) {
        if (isset($o[$a])) $attr .= ' ' . $a . '="' . e($o[$a]) . '"';
    }
    if (!empty($o['upper']))  $attr .= ' data-upper="1"';
    if (!empty($o['digits'])) $attr .= ' data-digits="1"';

    echo '<div class="field ' . e($o['span'] ?? '') . '">';
    echo '<label for="' . e($name) . '" class="mb-1.5 flex items-baseline gap-1 text-[13px] font-medium text-stone-700">' . e($label)
        . ($req ? '<span class="text-red-600" aria-hidden="true">*</span>' : '<span class="text-xs font-normal text-stone-400">(optional)</span>') . '</label>';
    if ($type === 'select') {
        echo '<select class="' . INPUT_CLS . ' h-10"' . $attr . '><option value="">Select ' . e(strtolower($label)) . '</option>';
        foreach ($o['options'] as $opt) {
            echo '<option value="' . e($opt) . '"' . ($opt === $val ? ' selected' : '') . '>' . e($opt) . '</option>';
        }
        echo '</select>';
    } elseif ($type === 'textarea') {
        echo '<textarea rows="2" class="' . INPUT_CLS . ' min-h-[4.5rem] resize-y py-2"' . $attr . '>' . e($val) . '</textarea>';
    } else {
        echo '<input type="' . e($type) . '" value="' . e($val) . '" class="' . INPUT_CLS . ' h-10' . (!empty($o['upper']) ? ' uppercase' : '') . '"' . $attr . '>';
    }
    // Hint line. PIN fields always get one (empty = hidden) so the PIN lookup can show its status there.
    $hint = $o['hint'] ?? '';
    if ($hint !== '' || $rule === 'pin') {
        echo '<p id="' . e($name) . '-hint" class="mt-1 text-xs text-stone-500 empty:hidden" aria-live="polite">' . e($hint) . '</p>';
    }
    echo '<p class="err mt-1 hidden text-xs text-red-600" role="alert"></p></div>';
}

/** One removable row for the multi-entry mobile / email lists. */
function contactRow(string $kind, string $value = '', bool $removable = false): void
{
    $isMobile = $kind === 'mobile';
    echo '<div class="row flex items-start gap-2"><div class="field min-w-0 flex-1">';
    echo '<div class="flex">';
    if ($isMobile) echo '<span class="inline-flex h-10 items-center rounded-l-md border border-r-0 border-stone-300 bg-stone-50 px-3 text-sm text-stone-500">+91</span>';
    echo '<input type="' . ($isMobile ? 'tel' : 'email') . '" name="' . $kind . '[]" value="' . e($value) . '" required data-rule="' . $kind . '" data-group="' . $kind . '"'
        . ' data-label="' . ($isMobile ? 'mobile number' : 'email address') . '" aria-label="' . ($isMobile ? 'Mobile number' : 'Email address') . '"'
        . ' placeholder="' . ($isMobile ? '10-digit mobile number' : 'name@company.com') . '"'
        . ($isMobile ? ' maxlength="10" inputmode="numeric" autocomplete="tel-national" data-digits="1"' : ' maxlength="254" autocomplete="email"')
        . ' class="' . INPUT_CLS . ' h-10 min-w-0' . ($isMobile ? ' rounded-l-none' : '') . '">';
    echo '</div><p class="err mt-1 hidden text-xs text-red-600" role="alert"></p></div>';
    if ($removable) {
        echo '<button type="button" data-remove class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-md text-stone-500 transition hover:bg-red-50 hover:text-red-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500" title="Remove" aria-label="Remove ' . $kind . '">' . icon('x', 'h-4 w-4') . '</button>';
    } else {
        echo '<span class="w-10 shrink-0" aria-hidden="true"></span>';
    }
    echo '</div>';
}

function sectionOpen(string $title, string $desc): void
{
    echo '<section class="rounded-lg border border-stone-200 bg-white"><header class="border-b border-stone-200 px-5 py-4">'
        . '<h2 class="text-[15px] font-semibold text-stone-900">' . e($title) . '</h2>'
        . '<p class="mt-0.5 text-[13px] text-stone-500">' . e($desc) . '</p></header><div class="p-5">';
}
function sectionClose(): void { echo '</div></section>'; }