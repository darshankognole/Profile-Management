<?php
include __DIR__ . '/dal_load_data.php';

// states list used by profile-form.php for both state dropdowns
if (!defined('PROFILE_STATES')) {
    define('PROFILE_STATES', [
        'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh',
        'Goa', 'Gujarat', 'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka',
        'Kerala', 'Madhya Pradesh', 'Maharashtra', 'Manipur', 'Meghalaya',
        'Mizoram', 'Nagaland', 'Odisha', 'Punjab', 'Rajasthan', 'Sikkim',
        'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand',
        'West Bengal', 'Andaman and Nicobar Islands', 'Chandigarh',
        'Dadra and Nagar Haveli and Daman and Diu', 'Delhi',
        'Jammu and Kashmir', 'Ladakh', 'Lakshadweep', 'Puducherry'
    ]);
}

// profile types: key = p_profile_type_id sent to the profile sp, value = label shown in the form
if (!defined('PROFILE_TYPES')) {
	define('PROFILE_TYPES', [
		1 => 'Party',
		2 => 'Broker'
	]);
}

// returns one profile (for the edit form) as an array, or null when not found
// db columns are aliased to the field names used by profile-form.php (profile_address as perm_address, etc.)

function getProfileById($profile_id)
{
    $profile_id = (int)$profile_id;

    if ($profile_id <= 0) {
        return null;
    }

    $profile_columns = "tp.profile_id,tp.profile_type_id,tp.profile_name,
        tp.profile_address as perm_address,tp.pin_code as perm_pin,tp.city as perm_city,tp.district as perm_district,tp.state as perm_state,
        tp.temp_profile_address as temp_address,tp.temp_pin_code as temp_pin,tp.temp_city,tp.temp_district,tp.temp_state,
        tp.is_tds_applicable as tds,tp.pan,coalesce(tp.gstin,'') as gst,
        group_concat(case when tpp.contact_type='mobile' then tpp.contact_value end order by tpp.profile_pert_id separator '|') as mobiles,
        group_concat(case when tpp.contact_type='email' then tpp.contact_value end order by tpp.profile_pert_id separator '|') as emails";

    $profile_tables = "tbl_profile tp
        left join tbl_profile_pert tpp on tpp.profile_id=tp.profile_id
        where tp.profile_id=" . $profile_id . "
        group by tp.profile_id";

    $profile_result = get_data($profile_columns, $profile_tables);

    if ($profile_result === null) {
        return null;
    }

    $profile = mysqli_fetch_assoc($profile_result);

    if (!$profile) {
        return null;
    }

    $profile['profile_id']      = (int)$profile['profile_id'];
    $profile['profile_type_id'] = (int)$profile['profile_type_id'];
    $profile['profile_type']    = PROFILE_TYPES[$profile['profile_type_id']] ?? '';
    $profile['tds']             = (bool)$profile['tds'];

    $profile['mobiles'] = !empty($profile['mobiles'])
        ? explode('|', $profile['mobiles'])
        : [];

    $profile['emails'] = !empty($profile['emails'])
        ? explode('|', $profile['emails'])
        : [];

    return $profile;
}


// clears the extra result sets that a CALL can leave behind, so the next query on the same connection works
function clearCallResults($con)
{
	while (mysqli_more_results($con)) {
		mysqli_next_result($con);
	}
}

// saves one contact type (mobile / email) of a profile through the profile_pert sp
// existing contacts are updated one by one (mode 2), extra new ones inserted (mode 1), removed ones deleted (mode 3)
function saveProfileContacts($con, $profile_id, $contact_type, $contact_list, $yid, $add_user_id, $add_user_date)
{
    if ((int)$profile_id <= 0) {
		throw new Exception('contacts not saved: invalid profile_id ' . (int)$profile_id);
	}

	$profile_id = (int)$profile_id;
	$contact_type_escaped = mysqli_real_escape_string($con, $contact_type);
	$existing_profile_pert_ids = array();
	$contact_result = get_data("profile_pert_id", "tbl_profile_pert where profile_id=" . $profile_id . " and contact_type='" . $contact_type_escaped . "' order by profile_pert_id");
	if (isset($contact_result)) {
		while ($contact = mysqli_fetch_assoc($contact_result)) {
			$existing_profile_pert_ids[] = (int)$contact['profile_pert_id'];
		}
	}
	$contact_total = max(count($existing_profile_pert_ids), count($contact_list));
	for ($index = 0; $index < $contact_total; $index++) {
		if ($index < count($contact_list)) {
			$contact_value = mysqli_real_escape_string($con, $contact_list[$index]);
			if ($index < count($existing_profile_pert_ids)) {
				$profile_pert_id = $existing_profile_pert_ids[$index];
				$contact_mode = 2;
			} else {
				$profile_pert_id = 0;
				$contact_mode = 1;
			}
		} else {
			$profile_pert_id = $existing_profile_pert_ids[$index];
			$contact_value = '';
			$contact_mode = 3;
		}
		//echo "call profile_pert($profile_pert_id,$profile_id,'$contact_type_escaped','$contact_value',$yid,$add_user_id,'$add_user_date',$contact_mode)";
		// Pass the existing contact ID into the MySQL INOUT variable.
		mysqli_query(
			$con,
			"SET @p_profile_pert_id = " . (int)$profile_pert_id
		);

		$save_contact_result = mysqli_query(
			$con,
			"CALL profile_pert(
        @p_profile_pert_id,
        $profile_id,
        '$contact_type_escaped',
        '$contact_value',
        $yid,
        $add_user_id,
        '$add_user_date',
        $contact_mode
    )"
		);

		if ($save_contact_result === false) {
			throw new Exception(
				'profile_pert failed: ' . mysqli_error($con)
			);
		}

		clearCallResults($con);

		// Read the ID returned by the procedure.
		$id_result = mysqli_query(
			$con,
			"SELECT @p_profile_pert_id AS profile_pert_id"
		);

		$id_row = mysqli_fetch_assoc($id_result);

		$profile_pert_id = (int)$id_row['profile_pert_id'];
		if ($save_contact_result === false) {
			throw new Exception('profile_pert failed: ' . mysqli_error($con));
		}
		clearCallResults($con);
	}
}

// ===================== LIST SECTION: NOT CHANGED YET (done in the next step with get all) =====================

// returns all profiles as an array (used by profile-list.php), newest first

function getProfiles()
{
    $con = getDBConnection();
    // profile_type_id is turned into the label in PHP (PROFILE_TYPES), so the labels live in one place only
    $profile_query = "
        SELECT
            tp.profile_id,
            CAST(tp.profile_id AS CHAR) AS code,
            tp.profile_type_id,
            tp.profile_name,
            COALESCE(contacts.mobiles, '') AS mobiles,
            COALESCE(contacts.emails, '') AS emails,
            COALESCE(tp.city, '') AS perm_city,
            COALESCE(tp.state, '') AS perm_state,
            tp.is_tds_applicable AS tds,
            COALESCE(tp.pan, '') AS pan,
            COALESCE(tp.gstin, '') AS gst
        FROM tbl_profile tp
        LEFT JOIN (
            SELECT
                profile_id,
                GROUP_CONCAT(
                    CASE
                        WHEN LOWER(TRIM(contact_type)) = 'mobile'
                        THEN contact_value
                    END
                    ORDER BY profile_pert_id
                    SEPARATOR '|'
                ) AS mobiles,
                GROUP_CONCAT(
                    CASE
                        WHEN LOWER(TRIM(contact_type)) = 'email'
                        THEN contact_value
                    END
                    ORDER BY profile_pert_id
                    SEPARATOR '|'
                ) AS emails
            FROM tbl_profile_pert
            GROUP BY profile_id
        ) contacts
            ON contacts.profile_id = tp.profile_id
        ORDER BY tp.profile_id DESC
    ";
    $profile_result = mysqli_query($con, $profile_query);
    if ($profile_result === false) {
        error_log('getProfiles error: ' . mysqli_error($con));
        mysqli_close($con);
        throw new RuntimeException('Unable to retrieve profiles.');
    }
    $profiles = [];
    while ($profile = mysqli_fetch_assoc($profile_result)) {
        $profile['profile_id']      = (int)$profile['profile_id'];
        $profile['profile_type_id'] = (int)$profile['profile_type_id'];
        $profile['profile_type']    = PROFILE_TYPES[$profile['profile_type_id']] ?? 'Unknown';
        $profile['tds']             = (bool)$profile['tds'];
        $profile['mobiles'] = !empty($profile['mobiles'])
            ? explode('|', $profile['mobiles'])
            : [];
        $profile['emails'] = !empty($profile['emails'])
            ? explode('|', $profile['emails'])
            : [];
        $profiles[] = $profile;
    }
    mysqli_free_result($profile_result);
    mysqli_close($con);
    return $profiles;
}

if (isset($_POST['get_profiles'])) {
    // same join query style as getProfileById(): no view, contacts come back as 'a|b|c'
    $profile_columns = "tp.profile_id, cast(tp.profile_id as char) as code, tp.profile_type_id, tp.profile_name,
        coalesce(group_concat(case when tpp.contact_type='mobile' then tpp.contact_value end order by tpp.profile_pert_id separator '|'),'') as mobiles,
        coalesce(group_concat(case when tpp.contact_type='email' then tpp.contact_value end order by tpp.profile_pert_id separator '|'),'') as emails,
        tp.profile_address as perm_address, tp.pin_code as perm_pin, tp.city as perm_city, tp.district as perm_district, tp.state as perm_state,
        tp.temp_profile_address as temp_address, tp.temp_pin_code as temp_pin, tp.temp_city, tp.temp_district, tp.temp_state,
        tp.is_tds_applicable as tds, coalesce(tp.pan,'') as pan, coalesce(tp.gstin,'') as gst";
    $profile_tables = "tbl_profile tp
        left join tbl_profile_pert tpp on tpp.profile_id=tp.profile_id
        group by tp.profile_id
        order by tp.profile_id desc";
    $profile_result = get_data($profile_columns, $profile_tables);
    if ($profile_result === null) {
        echo '<table id="documentTable" class="min-w-full divide-y divide-stone-200 text-sm">
                <tbody>
                    <tr>
                        <td class="px-4 py-3 text-center text-stone-500">
                            No records found
                        </td>
                    </tr>
                </tbody>
              </table>';
        exit;
    }

    $profiles_html = '
    <div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
        <table id="documentTable" class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-50">
                <tr>
                    <th class="hidden">Profile ID</th>
                    <th class="px-4 py-3 text-left">Code</th>
                    <th class="px-4 py-3 text-left">Type</th>
                    <th class="px-4 py-3 text-left">Profile Name</th>
                    <th class="px-4 py-3 text-left">Mobile</th>
                    <th class="px-4 py-3 text-left">Email</th>
                    <th class="hidden">Permanent Address</th>
                    <th class="hidden">Permanent PIN</th>
                    <th class="hidden">Permanent City</th>
                    <th class="hidden">Permanent District</th>
                    <th class="hidden">Permanent State</th>
                    <th class="hidden">Temporary Address</th>
                    <th class="hidden">Temporary PIN</th>
                    <th class="hidden">Temporary City</th>
                    <th class="hidden">Temporary District</th>
                    <th class="hidden">Temporary State</th>
                    <th class="px-4 py-3 text-left">TDS</th>
                    <th class="px-4 py-3 text-left">PAN</th>
                    <th class="px-4 py-3 text-left">GST</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">';

    while ($profile = mysqli_fetch_assoc($profile_result)) {
        $profile_id = (int)$profile['profile_id'];
        $profile_type = PROFILE_TYPES[(int)$profile['profile_type_id']] ?? 'Unknown';
        $tds_text = ((int)$profile['tds'] === 1) ? 'Yes' : 'No';
        $tds_class = ((int)$profile['tds'] === 1)
            ? 'bg-green-50 text-green-700'
            : 'bg-stone-100 text-stone-600';

        $escape_html = function ($value) {
            return htmlspecialchars(
                (string)($value ?? ''),
                ENT_QUOTES,
                'UTF-8'
            );
        };

        $mobiles_text = !empty($profile['mobiles'])
            ? implode(', ', explode('|', $profile['mobiles']))
            : '';

        $emails_text = !empty($profile['emails'])
            ? implode(', ', explode('|', $profile['emails']))
            : '';

        $profiles_html .= '
            <tr id="' . $profile_id . '" class="hover:bg-stone-50">
                <td class="hidden" id="profile_id_' . $profile_id . '">' . $profile_id . '</td>
                <td class="px-4 py-3" id="code_' . $profile_id . '">' . $escape_html($profile['code']) . '</td>
                <td class="px-4 py-3" id="profile_type_' . $profile_id . '">' . $escape_html($profile_type) . '</td>
                <td class="px-4 py-3 font-medium" id="profile_name_' . $profile_id . '">' . $escape_html($profile['profile_name']) . '</td>
                <td class="px-4 py-3" id="mobiles_' . $profile_id . '">' . $escape_html($mobiles_text) . '</td>
                <td class="px-4 py-3" id="emails_' . $profile_id . '">' . $escape_html($emails_text) . '</td>
                <td class="hidden" id="perm_address_' . $profile_id . '">' . $escape_html($profile['perm_address']) . '</td>
                <td class="hidden" id="perm_pin_' . $profile_id . '">' . $escape_html($profile['perm_pin']) . '</td>
                <td class="hidden" id="perm_city_' . $profile_id . '">' . $escape_html($profile['perm_city']) . '</td>
                <td class="hidden" id="perm_district_' . $profile_id . '">' . $escape_html($profile['perm_district']) . '</td>
                <td class="hidden" id="perm_state_' . $profile_id . '">' . $escape_html($profile['perm_state']) . '</td>
                <td class="hidden" id="temp_address_' . $profile_id . '">' . $escape_html($profile['temp_address']) . '</td>
                <td class="hidden" id="temp_pin_' . $profile_id . '">' . $escape_html($profile['temp_pin']) . '</td>
                <td class="hidden" id="temp_city_' . $profile_id . '">' . $escape_html($profile['temp_city']) . '</td>
                <td class="hidden" id="temp_district_' . $profile_id . '">' . $escape_html($profile['temp_district']) . '</td>
                <td class="hidden" id="temp_state_' . $profile_id . '">' . $escape_html($profile['temp_state']) . '</td>
                <td class="px-4 py-3" id="tds_' . $profile_id . '">
                    <span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium ' . $tds_class . '">
                        ' . $tds_text . '
                    </span>
                </td>
                <td class="px-4 py-3" id="pan_' . $profile_id . '">' . $escape_html($profile['pan']) . '</td>
                <td class="px-4 py-3" id="gst_' . $profile_id . '">' . $escape_html($profile['gst']) . '</td>
                <td class="px-4 py-3 text-right">
                    <button
                        type="button"
                        class="inline-flex items-center rounded-md bg-blue-600 p-1.5 text-white hover:bg-blue-700"
                        title="Edit Profile"
                        onclick="edit_profile(' . $profile_id . ')">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/>
                        </svg>
                    </button>
                </td>
            </tr>';
    }
    $profiles_html .= '
            </tbody>
        </table>
    </div>';
    echo $profiles_html;
    exit;
}

// ===================== END OF LIST SECTION =====================

// if (isset($_POST['save_profile'])) {
// 	header('Content-Type: application/json; charset=utf-8');
// 	if (session_status() === PHP_SESSION_NONE) {
// 		session_start();
// 	}
// 	try {
// 		$con = getDBConnection();
// 		$profile_id = (int)($_POST['profile_id'] ?? 0);
// 		$mode = 1;
// 		if ($profile_id != 0) {
// 			$mode = 2;
// 		}

// 		// form sends the label (Party / Broker), the profile sp needs p_profile_type_id from PROFILE_TYPES
// 		$profile_type_id = array_search($_POST['profile_type'] ?? '', PROFILE_TYPES, true);
// 		if ($profile_type_id === false) {
// 			echo json_encode(array('success' => false, 'message' => 'Select a valid profile type.'));
// 			mysqli_close($con);
// 			exit;
// 		}

// 		// values are escaped because they are typed by the user
// 		$profile_name  = mysqli_real_escape_string($con, $_POST['profile_name']  ?? '');
// 		$perm_address  = mysqli_real_escape_string($con, $_POST['perm_address']  ?? '');
// 		$perm_pin      = mysqli_real_escape_string($con, $_POST['perm_pin']      ?? '');
// 		$perm_city     = mysqli_real_escape_string($con, $_POST['perm_city']     ?? '');
// 		$perm_district = mysqli_real_escape_string($con, $_POST['perm_district'] ?? '');
// 		$perm_state    = mysqli_real_escape_string($con, $_POST['perm_state']    ?? '');
// 		$temp_address  = mysqli_real_escape_string($con, $_POST['temp_address']  ?? '');
// 		$temp_pin      = mysqli_real_escape_string($con, $_POST['temp_pin']      ?? '');
// 		$temp_city     = mysqli_real_escape_string($con, $_POST['temp_city']     ?? '');
// 		$temp_district = mysqli_real_escape_string($con, $_POST['temp_district'] ?? '');
// 		$temp_state    = mysqli_real_escape_string($con, $_POST['temp_state']    ?? '');
// 		$pan           = mysqli_real_escape_string($con, $_POST['pan']           ?? '');
// 		$gst           = mysqli_real_escape_string($con, $_POST['gst']           ?? '');
// 		$tds           = (isset($_POST['tds']) && ($_POST['tds'] === 'true' || $_POST['tds'] === '1')) ? 1 : 0;

// 		// not part of the form: new profile starts with 0 / 0 / active, an edit keeps what is already stored
// 		$opening_balance = 0;
// 		$closing_balance = 0;
// 		$is_active = 1;
// 		if ($mode == 2) {
// 			$existing_profile_result = get_data("opening_balance,closing_balance,is_active", "tbl_profile where profile_id=" . $profile_id);
// 			if (isset($existing_profile_result)) {
// 				$existing_profile = mysqli_fetch_assoc($existing_profile_result);
// 				$opening_balance = (float)$existing_profile['opening_balance'];
// 				$closing_balance = (float)$existing_profile['closing_balance'];
// 				$is_active = (int)$existing_profile['is_active'];
// 			}
// 		}

// 		// financial year and logged in user (session keys: confirm with your login code)
// 		$yid = (int)($_SESSION['yid'] ?? 0);
// 		$add_user_id = (int)($_SESSION['user_id'] ?? 0);
// 		$add_user_date = date('Y-m-d H:i:s');

// 		$mobile_list = (isset($_POST['mobiles']) && is_array($_POST['mobiles'])) ? array_values(array_filter(array_map('trim', $_POST['mobiles']), 'strlen')) : array();
// 		$email_list  = (isset($_POST['emails'])  && is_array($_POST['emails']))  ? array_values(array_filter(array_map('trim', $_POST['emails']), 'strlen'))  : array();

// 		// echo "set @p_profile_id =" . $profile_id . "; call profile(@p_profile_id,$profile_type_id,'$profile_name','$perm_address','$perm_pin','$perm_city','$perm_district','$perm_state','$temp_address','$temp_pin','$temp_city','$temp_district','$temp_state','$gst','$pan',$tds,$opening_balance,$closing_balance,$is_active,$yid,$add_user_id,'$add_user_date',$mode); select @p_profile_id;";

// 		mysqli_query($con, "set @p_profile_id =" . $profile_id);
// 		$save_profile_result = mysqli_query($con, "call profile(@p_profile_id,$profile_type_id,'$profile_name','$perm_address','$perm_pin','$perm_city','$perm_district','$perm_state','$temp_address','$temp_pin','$temp_city','$temp_district','$temp_state','$gst','$pan',$tds,$opening_balance,$closing_balance,$is_active,$yid,$add_user_id,'$add_user_date',$mode)");
// 		if ($save_profile_result === false) {
// 			throw new Exception('profile failed: ' . mysqli_error($con));
// 		}
// 		clearCallResults($con);
// 		$profile_id_result = mysqli_query($con, "SELECT @p_profile_id");
// 		$profile_id_row = mysqli_fetch_assoc($profile_id_result);
// 		$saved_profile_id = (int)$profile_id_row['@p_profile_id'];
// 		if ($saved_profile_id == 0) {
// 			throw new Exception('profile sp did not return a profile_id');
// 		}

// 		// contacts of the profile go to profile_pert (second table)
// 		saveProfileContacts($con, $saved_profile_id, 'mobile', $mobile_list, $yid, $add_user_id, $add_user_date);
// 		saveProfileContacts($con, $saved_profile_id, 'email', $email_list, $yid, $add_user_id, $add_user_date);

// 		echo json_encode(array(
// 			'success'    => true,
// 			'profile_id' => $saved_profile_id,
// 			'message'    => ($mode == 1) ? 'Profile created.' : 'Profile updated.'
// 		));
// 	} catch (Throwable $e) {
// 		error_log('save_profile: ' . $e->getMessage());
// 		http_response_code(500);
// 		echo json_encode(array('success' => false, 'message' => 'Unable to save profile.'));
// 	}
// 	if (isset($con)) {
// 		mysqli_close($con);
// 	}
// }

// // ===================== DELETE PROFILE: START (new code) =====================

// // DELETE PROFILE: deletes one profile together with all of its contacts (mobiles + emails)
// // order: contacts (child, profile_pert sp mode 3) first, then the profile (profile sp mode 3), all in one transaction
// if (isset($_POST['delete_profile'])) {
// 	header('Content-Type: application/json; charset=utf-8');
// 	if (session_status() === PHP_SESSION_NONE) {
// 		session_start();
// 	}

// 	// DELETE PROFILE: same mode number the contact delete already uses in saveProfileContacts()
// 	$delete_mode = 3;
// 	$is_transaction_started = false;

// 	try {
// 		$con = getDBConnection();
// 		$profile_id = (int)($_POST['profile_id'] ?? 0);

// 		if ($profile_id <= 0) {
// 			echo json_encode(array('success' => false, 'message' => 'Invalid profile.'));
// 			mysqli_close($con);
// 			exit;
// 		}

// 		// DELETE PROFILE: the profile sp needs every parameter, so read the stored values first
// 		$existing_profile_columns = "profile_type_id, profile_name,
// 			coalesce(profile_address,'') as perm_address, coalesce(pin_code,'') as perm_pin, coalesce(city,'') as perm_city,
// 			coalesce(district,'') as perm_district, coalesce(state,'') as perm_state,
// 			coalesce(temp_profile_address,'') as temp_address, coalesce(temp_pin_code,'') as temp_pin, coalesce(temp_city,'') as temp_city,
// 			coalesce(temp_district,'') as temp_district, coalesce(temp_state,'') as temp_state,
// 			coalesce(gstin,'') as gst, coalesce(pan,'') as pan, is_tds_applicable as tds,
// 			opening_balance, closing_balance, is_active";
// 		$existing_profile_result = get_data($existing_profile_columns, "tbl_profile where profile_id=" . $profile_id);

// 		if (!isset($existing_profile_result)) {
// 			echo json_encode(array('success' => false, 'message' => 'Profile not found.'));
// 			mysqli_close($con);
// 			exit;
// 		}

// 		$existing_profile = mysqli_fetch_assoc($existing_profile_result);

// 		$profile_type_id = (int)$existing_profile['profile_type_id'];
// 		$profile_name    = mysqli_real_escape_string($con, $existing_profile['profile_name']);
// 		$perm_address    = mysqli_real_escape_string($con, $existing_profile['perm_address']);
// 		$perm_pin        = mysqli_real_escape_string($con, $existing_profile['perm_pin']);
// 		$perm_city       = mysqli_real_escape_string($con, $existing_profile['perm_city']);
// 		$perm_district   = mysqli_real_escape_string($con, $existing_profile['perm_district']);
// 		$perm_state      = mysqli_real_escape_string($con, $existing_profile['perm_state']);
// 		$temp_address    = mysqli_real_escape_string($con, $existing_profile['temp_address']);
// 		$temp_pin        = mysqli_real_escape_string($con, $existing_profile['temp_pin']);
// 		$temp_city       = mysqli_real_escape_string($con, $existing_profile['temp_city']);
// 		$temp_district   = mysqli_real_escape_string($con, $existing_profile['temp_district']);
// 		$temp_state      = mysqli_real_escape_string($con, $existing_profile['temp_state']);
// 		$gst             = mysqli_real_escape_string($con, $existing_profile['gst']);
// 		$pan             = mysqli_real_escape_string($con, $existing_profile['pan']);
// 		$tds             = ((int)$existing_profile['tds'] === 1) ? 1 : 0;
// 		$opening_balance = (float)$existing_profile['opening_balance'];
// 		$closing_balance = (float)$existing_profile['closing_balance'];
// 		$is_active       = (int)$existing_profile['is_active'];

// 		// financial year and logged in user (same session keys as save_profile)
// 		$yid = (int)($_SESSION['yid'] ?? 0);
// 		$add_user_id = (int)($_SESSION['user_id'] ?? 0);
// 		$add_user_date = date('Y-m-d H:i:s');

// 		// DELETE PROFILE: contacts and profile are removed together or not at all
// 		mysqli_begin_transaction($con);
// 		$is_transaction_started = true;

// 		// DELETE PROFILE: empty contact list => saveProfileContacts() deletes every existing contact (mode 3)
// 		saveProfileContacts($con, $profile_id, 'mobile', array(), $yid, $add_user_id, $add_user_date);
// 		saveProfileContacts($con, $profile_id, 'email', array(), $yid, $add_user_id, $add_user_date);

// 		// DELETE PROFILE: delete the profile row itself through the profile sp (mode 3)
// 		mysqli_query($con, "set @p_profile_id =" . $profile_id);
// 		$delete_profile_result = mysqli_query($con, "call profile(@p_profile_id,$profile_type_id,'$profile_name','$perm_address','$perm_pin','$perm_city','$perm_district','$perm_state','$temp_address','$temp_pin','$temp_city','$temp_district','$temp_state','$gst','$pan',$tds,$opening_balance,$closing_balance,$is_active,$yid,$add_user_id,'$add_user_date',$delete_mode)");
// 		if ($delete_profile_result === false) {
// 			throw new Exception('profile delete failed: ' . mysqli_error($con));
// 		}
// 		clearCallResults($con);

// 		mysqli_commit($con);
// 		$is_transaction_started = false;

// 		echo json_encode(array(
// 			'success'    => true,
// 			'profile_id' => $profile_id,
// 			'message'    => 'Profile deleted.'
// 		));
// 	} catch (Throwable $e) {
// 		if (isset($con) && $is_transaction_started) {
// 			mysqli_rollback($con);
// 		}
// 		error_log('delete_profile: ' . $e->getMessage());
// 		http_response_code(500);
// 		echo json_encode(array('success' => false, 'message' => 'Unable to delete profile.'));
// 	}
// 	if (isset($con)) {
// 		mysqli_close($con);
// 	}
// }

// // ===================== DELETE PROFILE: END =====================

// ===================== PROFILE (INSERT / UPDATE / DELETE): START =====================

// one endpoint for all three operations, mode decides what happens:
// 1 = insert (profile_id is 0), 2 = update (profile_id > 0), 3 = delete (profile_id > 0 and profile_action = delete)
if (isset($_POST['profile'])) {
	header('Content-Type: application/json; charset=utf-8');
	if (session_status() === PHP_SESSION_NONE) {
		session_start();
	}
	$is_transaction_started = false;
	try {
		$con = getDBConnection();
		$profile_id = (int)($_POST['profile_id'] ?? 0);

		// the server decides the mode, the browser never sends a mode number
		$mode = 1;
		if ($profile_id != 0) {
			$mode = 2;
		}
		if ($profile_id > 0 && ($_POST['profile_action'] ?? '') === 'delete') {
			$mode = 3;
		}

		// financial year and logged in user (session keys: confirm with your login code)
		$yid = (int)($_SESSION['yid'] ?? 0);
		$add_user_id = (int)($_SESSION['user_id'] ?? 0);
		$add_user_date = date('Y-m-d H:i:s');

		// defaults: used as blank placeholders for delete, replaced below for insert / update
		$profile_type_id = 0;
		$profile_name = $perm_address = $perm_pin = $perm_city = $perm_district = $perm_state = '';
		$temp_address = $temp_pin = $temp_city = $temp_district = $temp_state = '';
		$pan = $gst = '';
		$tds = 0;
		$opening_balance = 0;
		$closing_balance = 0;
		$is_active = 0;
		$mobile_list = array();
		$email_list = array();

		if ($mode == 3) {
			// DELETE: profile must exist (existing helper from dal_load_data.php)
			$existing_profile_id = execute_query_and_retunvalue("profile_id", "tbl_profile where profile_id=" . $profile_id, "profile_id");
			if ($existing_profile_id === null) {
				echo json_encode(array('success' => false, 'message' => 'Profile not found.'));
				mysqli_close($con);
				exit;
			}
		} else {
			// INSERT / UPDATE: form sends the label (Party / Broker), the profile sp needs p_profile_type_id from PROFILE_TYPES
			$profile_type_id = array_search($_POST['profile_type'] ?? '', PROFILE_TYPES, true);
			if ($profile_type_id === false) {
				echo json_encode(array('success' => false, 'message' => 'Select a valid profile type.'));
				mysqli_close($con);
				exit;
			}

			// values are escaped because they are typed by the user
			$profile_name  = mysqli_real_escape_string($con, $_POST['profile_name']  ?? '');
			$perm_address  = mysqli_real_escape_string($con, $_POST['perm_address']  ?? '');
			$perm_pin      = mysqli_real_escape_string($con, $_POST['perm_pin']      ?? '');
			$perm_city     = mysqli_real_escape_string($con, $_POST['perm_city']     ?? '');
			$perm_district = mysqli_real_escape_string($con, $_POST['perm_district'] ?? '');
			$perm_state    = mysqli_real_escape_string($con, $_POST['perm_state']    ?? '');
			$temp_address  = mysqli_real_escape_string($con, $_POST['temp_address']  ?? '');
			$temp_pin      = mysqli_real_escape_string($con, $_POST['temp_pin']      ?? '');
			$temp_city     = mysqli_real_escape_string($con, $_POST['temp_city']     ?? '');
			$temp_district = mysqli_real_escape_string($con, $_POST['temp_district'] ?? '');
			$temp_state    = mysqli_real_escape_string($con, $_POST['temp_state']    ?? '');
			$pan           = mysqli_real_escape_string($con, $_POST['pan']           ?? '');
			$gst           = mysqli_real_escape_string($con, $_POST['gst']           ?? '');
			$tds           = (isset($_POST['tds']) && ($_POST['tds'] === 'true' || $_POST['tds'] === '1')) ? 1 : 0;

			// not part of the form: new profile starts with 0 / 0 / active, an edit keeps what is already stored
			$is_active = 1;
			if ($mode == 2) {
				$existing_profile_result = get_data("opening_balance,closing_balance,is_active", "tbl_profile where profile_id=" . $profile_id);
				if (isset($existing_profile_result)) {
					$existing_profile = mysqli_fetch_assoc($existing_profile_result);
					$opening_balance = (float)$existing_profile['opening_balance'];
					$closing_balance = (float)$existing_profile['closing_balance'];
					$is_active = (int)$existing_profile['is_active'];
				}
			}

			$mobile_list = (isset($_POST['mobiles']) && is_array($_POST['mobiles'])) ? array_values(array_filter(array_map('trim', $_POST['mobiles']), 'strlen')) : array();
			$email_list  = (isset($_POST['emails'])  && is_array($_POST['emails']))  ? array_values(array_filter(array_map('trim', $_POST['emails']), 'strlen'))  : array();
		}

		// the same call text is used for all three modes
		$profile_call = "call profile(@p_profile_id,$profile_type_id,'$profile_name','$perm_address','$perm_pin','$perm_city','$perm_district','$perm_state','$temp_address','$temp_pin','$temp_city','$temp_district','$temp_state','$gst','$pan',$tds,$opening_balance,$closing_balance,$is_active,$yid,$add_user_id,'$add_user_date',$mode)";

		mysqli_begin_transaction($con);
		$is_transaction_started = true;

		if ($mode == 3) {
			// DELETE: child rows first (empty lists => every contact goes to profile_pert sp with mode 3), then the profile
			saveProfileContacts($con, $profile_id, 'mobile', $mobile_list, $yid, $add_user_id, $add_user_date);
			saveProfileContacts($con, $profile_id, 'email', $email_list, $yid, $add_user_id, $add_user_date);

			mysqli_query($con, "set @p_profile_id =" . $profile_id);
			$save_profile_result = mysqli_query($con, $profile_call);
			if ($save_profile_result === false) {
				throw new Exception('profile failed: ' . mysqli_error($con));
			}
			clearCallResults($con);
			$saved_profile_id = $profile_id;
		} else {
			// INSERT / UPDATE: profile first (gives the profile_id), then its contacts
			mysqli_query($con, "set @p_profile_id =" . $profile_id);
			$save_profile_result = mysqli_query($con, $profile_call);
			if ($save_profile_result === false) {
				throw new Exception('profile failed: ' . mysqli_error($con));
			}
			clearCallResults($con);
			$profile_id_result = mysqli_query($con, "SELECT @p_profile_id");
			$profile_id_row = mysqli_fetch_assoc($profile_id_result);
			$saved_profile_id = (int)$profile_id_row['@p_profile_id'];
			if ($saved_profile_id <= 0) {
				// the profile sp returns -1 (or 0) when it could not save: roll back and report, do not save contacts
				mysqli_rollback($con);
				$is_transaction_started = false;
				error_log('profile sp returned ' . $saved_profile_id . ' for call: ' . $profile_call);
				echo json_encode(array('success' => false, 'message' => 'Profile could not be saved. Check for duplicate name, PAN, GST or contact details.'));
				mysqli_close($con);
				exit;
			}

			saveProfileContacts($con, $saved_profile_id, 'mobile', $mobile_list, $yid, $add_user_id, $add_user_date);
			saveProfileContacts($con, $saved_profile_id, 'email', $email_list, $yid, $add_user_id, $add_user_date);
		}

		mysqli_commit($con);
		$is_transaction_started = false;

		$profile_messages = array(1 => 'Profile created.', 2 => 'Profile updated.', 3 => 'Profile deleted.');
		echo json_encode(array(
			'success'    => true,
			'profile_id' => $saved_profile_id,
			'message'    => $profile_messages[$mode]
		));
	} catch (Throwable $e) {
		if (isset($con) && $is_transaction_started) {
			mysqli_rollback($con);
		}
		error_log('profile: ' . $e->getMessage());
		http_response_code(500);
		echo json_encode(array('success' => false, 'message' => 'Unable to save profile.'));
	}
	if (isset($con)) {
		mysqli_close($con);
	}
}

// ===================== PROFILE (INSERT / UPDATE / DELETE): END =====================