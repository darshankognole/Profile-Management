<?php 
include __DIR__ . '/dal_db.php';

// states list used by profile-form.php for both state dropdowns
if(!defined('PROFILE_STATES')){
	define('PROFILE_STATES', [
		'Andhra Pradesh', 'Arunachal Pradesh', 'Assam', 'Bihar', 'Chhattisgarh', 'Goa', 'Gujarat',
		'Haryana', 'Himachal Pradesh', 'Jharkhand', 'Karnataka', 'Kerala', 'Madhya Pradesh',
		'Maharashtra', 'Manipur', 'Meghalaya', 'Mizoram', 'Nagaland', 'Odisha', 'Punjab',
		'Rajasthan', 'Sikkim', 'Tamil Nadu', 'Telangana', 'Tripura', 'Uttar Pradesh', 'Uttarakhand',
		'West Bengal', 'Andaman and Nicobar Islands', 'Chandigarh',
		'Dadra and Nagar Haveli and Daman and Diu', 'Delhi', 'Jammu and Kashmir', 'Ladakh',
		'Lakshadweep', 'Puducherry'
	]);
}

// returns one profile (for the edit form) as an array, or null when not found
function getProfileById($profile_id){
	$profile_id=(int)$profile_id;
	//echo "select profile_id,code,profile_type,profile_name,mobiles,emails,perm_address,perm_pin,perm_city,perm_district,perm_state,temp_address,temp_pin,temp_city,temp_district,temp_state,tds,pan,gst from vw_profiles where profile_id=".$profile_id;
	$records = get_data("profile_id,code,profile_type,profile_name,mobiles,emails,perm_address,perm_pin,perm_city,perm_district,perm_state,temp_address,temp_pin,temp_city,temp_district,temp_state,tds,pan,gst","vw_profiles where profile_id=".$profile_id);
	if(!isset($records)){
		return null;
	}
	$row = mysqli_fetch_assoc($records);
	$row['id']      = (int)$row['profile_id'];
	$row['tds']     = (bool)$row['tds'];
	$row['gst']     = (string)$row['gst'];
	// view returns contacts as 'a|b|c' (one call for both tables), page needs arrays
	$row['mobiles'] = ($row['mobiles']!=='' && $row['mobiles']!==null) ? explode('|',$row['mobiles']) : array();
	$row['emails']  = ($row['emails']!=='' && $row['emails']!==null) ? explode('|',$row['emails']) : array();
	return $row;
}

// returns all profiles as an array (used by profile-list.php), newest first
function getProfiles(){
	//echo "select profile_id,code,profile_type,profile_name,mobiles,emails,perm_city,perm_state,tds,pan,gst from vw_profiles order by profile_id desc";
	$profiles = array();
	$records = get_data("profile_id,code,profile_type,profile_name,mobiles,emails,perm_city,perm_state,tds,pan,gst","vw_profiles order by profile_id desc");
	if(!isset($records)){
		return $profiles;
	}
	while ($row = mysqli_fetch_assoc($records)) {
		$row['id']      = (int)$row['profile_id'];
		$row['tds']     = (bool)$row['tds'];
		$row['gst']     = (string)$row['gst'];
		// view returns contacts as 'a|b|c' (one query for both tables), page needs arrays
		$row['mobiles'] = ($row['mobiles']!=='' && $row['mobiles']!==null) ? explode('|',$row['mobiles']) : array();
		$row['emails']  = ($row['emails']!=='' && $row['emails']!==null) ? explode('|',$row['emails']) : array();
		$profiles[]     = $row;
	}
	return $profiles;
}

if(isset($_POST['get_profiles'])){
	//echo "select profile_id,code,profile_type,profile_name,mobiles,emails,perm_address,perm_pin,perm_city,perm_district,perm_state,temp_address,temp_pin,temp_city,temp_district,temp_state,tds,pan,gst from vw_profiles order by profile_id desc";
	$output='<table id="documentTable" class="min-w-full divide-y divide-stone-200 text-sm"><thead><th></th><thead><tbody><tr><td>No records found</td></tr></tbody></table>';
	$records = get_data("profile_id,code,profile_type,profile_name,mobiles,emails,perm_address,perm_pin,perm_city,perm_district,perm_state,temp_address,temp_pin,temp_city,temp_district,temp_state,tds,pan,gst","vw_profiles order by profile_id desc");
	if(isset($records)){
		$output='<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
		<table id="documentTable" class="min-w-full divide-y divide-stone-200 text-sm">
		<thead class="bg-stone-50">
          <tr>
		    <th class="hidden">profile_id</th>
			<th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-stone-500">Code</th>
			<th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-stone-500">Type</th>
			<th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-stone-500">Profile Name</th>
			<th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-stone-500">Mobile</th>
			<th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-stone-500">Email</th>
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
			<th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-stone-500">TDS</th>
			<th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-stone-500">PAN</th>
			<th class="px-4 py-3 text-left text-xs font-medium uppercase tracking-wide text-stone-500">GST</th>
			<th class="px-4 py-3 text-right text-xs font-medium uppercase tracking-wide text-stone-500">Actions</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-stone-100">';
		while ($row = mysqli_fetch_array($records)) {
			$tds_text = ($row['tds']==1) ? 'Yes' : 'No';
			$tds_class = ($row['tds']==1) ? 'bg-green-50 text-green-700' : 'bg-stone-100 text-stone-600';
			$output=$output.'<tr id='.$row['profile_id'].' class="hover:bg-stone-50">
			<td class="hidden" id="profile_id_'.$row['profile_id'].'">'.$row['profile_id'].'</td>
			<td class="whitespace-nowrap px-4 py-3 text-stone-700" id="code_'.$row['profile_id'].'">'.htmlspecialchars($row['code']).'</td>
			<td class="whitespace-nowrap px-4 py-3 text-stone-700" id="profile_type_'.$row['profile_id'].'">'.$row['profile_type'].'</td>
			<td class="px-4 py-3 font-medium text-stone-900" id="profile_name_'.$row['profile_id'].'">'.htmlspecialchars($row['profile_name']).'</td>
			<td class="px-4 py-3 text-stone-700" id="mobiles_'.$row['profile_id'].'">'.htmlspecialchars(str_replace('|',', ',$row['mobiles'])).'</td>
			<td class="px-4 py-3 text-stone-700" id="emails_'.$row['profile_id'].'">'.htmlspecialchars(str_replace('|',', ',$row['emails'])).'</td>
			<td class="hidden" id="perm_address_'.$row['profile_id'].'">'.htmlspecialchars($row['perm_address']).'</td>
			<td class="hidden" id="perm_pin_'.$row['profile_id'].'">'.$row['perm_pin'].'</td>
			<td class="hidden" id="perm_city_'.$row['profile_id'].'">'.htmlspecialchars($row['perm_city']).'</td>
			<td class="hidden" id="perm_district_'.$row['profile_id'].'">'.htmlspecialchars($row['perm_district']).'</td>
			<td class="hidden" id="perm_state_'.$row['profile_id'].'">'.htmlspecialchars($row['perm_state']).'</td>
			<td class="hidden" id="temp_address_'.$row['profile_id'].'">'.htmlspecialchars($row['temp_address']).'</td>
			<td class="hidden" id="temp_pin_'.$row['profile_id'].'">'.$row['temp_pin'].'</td>
			<td class="hidden" id="temp_city_'.$row['profile_id'].'">'.htmlspecialchars($row['temp_city']).'</td>
			<td class="hidden" id="temp_district_'.$row['profile_id'].'">'.htmlspecialchars($row['temp_district']).'</td>
			<td class="hidden" id="temp_state_'.$row['profile_id'].'">'.htmlspecialchars($row['temp_state']).'</td>
			<td class="whitespace-nowrap px-4 py-3" id="tds_'.$row['profile_id'].'"><span class="inline-flex rounded-full px-2 py-0.5 text-xs font-medium '.$tds_class.'">'.$tds_text.'</span></td>
			<td class="whitespace-nowrap px-4 py-3 text-stone-700" id="pan_'.$row['profile_id'].'">'.$row['pan'].'</td>
			<td class="whitespace-nowrap px-4 py-3 text-stone-700" id="gst_'.$row['profile_id'].'">'.$row['gst'].'</td>
			<td class="whitespace-nowrap px-4 py-3 text-right"><button type="button" class="inline-flex items-center rounded-md bg-blue-600 p-1.5 text-white hover:bg-blue-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-blue-600" title="Edit Profile" onclick="edit_profile('.$row['profile_id'].')"><svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z"/></svg></button></td>
			</tr>';
		}
		$output=$output.'</tbody>
      </table>
      </div>';
	}
	echo $output;
}

if(isset($_POST['save_profile'])){
	$profile_id=(int)$_POST['profile_id'];
	$mode=1;
	if($profile_id!=0){
		$mode=2;
	}

	// values are escaped because they are typed by the user
	$profile_type  = $_POST['profile_type']  ?? '';
    $profile_name  = $_POST['profile_name']  ?? '';
    $perm_address  = $_POST['perm_address']  ?? '';
    $perm_pin      = $_POST['perm_pin']      ?? '';
    $perm_city     = $_POST['perm_city']     ?? '';
    $perm_district = $_POST['perm_district'] ?? '';
    $perm_state    = $_POST['perm_state']    ?? '';
    $temp_address  = $_POST['temp_address']  ?? '';
    $temp_pin      = $_POST['temp_pin']      ?? '';
    $temp_city     = $_POST['temp_city']     ?? '';
    $temp_district = $_POST['temp_district'] ?? '';
    $temp_state    = $_POST['temp_state']    ?? '';
    $pan           = $_POST['pan']           ?? '';
    $gst           = $_POST['gst']           ?? '';
    $tds           = (isset($_POST['tds']) && ($_POST['tds'] === 'true' || $_POST['tds'] === '1')) ? 1 : 0;

	// both tables are saved in ONE call: contacts go as '|' separated lists, the sp splits them
	$mobiles = (isset($_POST['mobiles']) && is_array($_POST['mobiles'])) ? mysqli_real_escape_string($con,implode('|',$_POST['mobiles'])) : '';
	$emails  = (isset($_POST['emails'])  && is_array($_POST['emails']))  ? mysqli_real_escape_string($con,implode('|',$_POST['emails']))  : '';

	//echo "set @p_profile_id =".$profile_id."; call save_profile(@p_profile_id,'$profile_type','$profile_name','$perm_address','$perm_pin','$perm_city','$perm_district','$perm_state','$temp_address','$temp_pin','$temp_city','$temp_district','$temp_state',$tds,'$pan','$gst','$mobiles','$emails',$mode); select @p_profile_id;";

	mysqli_query($con,"set @p_profile_id =".$profile_id);
	$result = mysqli_query($con,"call save_profile(@p_profile_id,'$profile_type','$profile_name','$perm_address','$perm_pin','$perm_city','$perm_district','$perm_state','$temp_address','$temp_pin','$temp_city','$temp_district','$temp_state',$tds,'$pan','$gst','$mobiles','$emails',$mode)");
	$rs2 = mysqli_query($con,"SELECT @p_profile_id");
	$row = mysqli_fetch_assoc($rs2);
	echo $row['@p_profile_id'];
	mysqli_close($con);
}
 ?>