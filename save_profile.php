
<?php

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/dal/dal_profile.php';


function sendResponse(int $status, array $response): void
{
    http_response_code($status);

    echo json_encode($response);

    exit;
}


// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    sendResponse(405, [
        'success' => false,
        'message' => 'Method not allowed.'
    ]);
}


// Read JSON sent by JavaScript
$rawData = file_get_contents('php://input');

$data = json_decode($rawData, true);


if (!is_array($data)) {

    sendResponse(400, [
        'success' => false,
        'message' => 'Invalid request data.'
    ]);
}


// Required fields
$requiredFields = [
    'profileType',
    'profileName',

    'permanentAddress',
    'permanentPin',
    'permanentCity',
    'permanentDistrict',
    'permanentState',

    'temporaryAddress',
    'temporaryPin',
    'temporaryCity',
    'temporaryDistrict',
    'temporaryState',

    'tdsApplicable',
    'panNumber'
];

foreach ($requiredFields as $field) {

    if (!isset($data[$field]) ||
        !is_string($data[$field]) ||
        trim($data[$field]) === '') {

        sendResponse(422, [
            'success' => false,
            'message' => 'Required field missing: ' . $field
        ]);
    }
}


// Validate profile type
if (!in_array($data['profileType'], ['party', 'broker'], true)) {

    sendResponse(422, [
        'success' => false,
        'message' => 'Invalid profile type.'
    ]);
}


// Validate TDS
if (!in_array($data['tdsApplicable'], ['yes', 'no'], true)) {

    sendResponse(422, [
        'success' => false,
        'message' => 'Invalid TDS value.'
    ]);
}


// Validate mobile and email arrays
if (
    !isset($data['mobileNumbers'], $data['emailAddresses']) ||
    !is_array($data['mobileNumbers']) ||
    !is_array($data['emailAddresses']) ||
    count($data['mobileNumbers']) < 1 ||
    count($data['emailAddresses']) < 1 ||
    count($data['mobileNumbers']) > 5 ||
    count($data['emailAddresses']) > 5
) {

    sendResponse(422, [
        'success' => false,
        'message' => 'Enter between 1 and 5 mobile numbers and email addresses.'
    ]);
}


// Validate PIN codes
foreach (['permanentPin', 'temporaryPin'] as $field) {

    if (!preg_match('/^[1-9][0-9]{5}$/', $data[$field])) {

        sendResponse(422, [
            'success' => false,
            'message' => 'Invalid PIN code.'
        ]);
    }
}


// Validate PAN
if (!preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]$/', $data['panNumber'])) {

    sendResponse(422, [
        'success' => false,
        'message' => 'Invalid PAN number.'
    ]);
}


// Validate GST and PAN relationship
if (
    !isset($data['gstNumber']) ||
    !is_string($data['gstNumber'])
) {
    sendResponse(422, [
        'success' => false,
        'message' => 'Invalid GST value.'
    ]);
}

$data['gstNumber'] = strtoupper(trim($data['gstNumber']));
$data['panNumber'] = strtoupper(trim($data['panNumber']));

if ($data['gstNumber'] !== '') {

    if (
        !preg_match(
            '/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z][1-9A-Z]Z[0-9A-Z]$/',
            $data['gstNumber']
        ) ||
        substr($data['gstNumber'], 2, 10) !== $data['panNumber']
    ) {
        sendResponse(422, [
            'success' => false,
            'message' => 'Invalid GST number or PAN mismatch.'
        ]);
    }
}


// Validate mobile numbers
$mobiles = [];

foreach ($data['mobileNumbers'] as $mobile) {

    if (
        !is_string($mobile) ||
        !preg_match('/^[6-9][0-9]{9}$/', $mobile)
    ) {
        sendResponse(422, [
            'success' => false,
            'message' => 'Invalid mobile number.'
        ]);
    }

    $mobiles[] = $mobile;
}

if (count(array_unique($mobiles)) !== count($mobiles)) {

    sendResponse(422, [
        'success' => false,
        'message' => 'Duplicate mobile numbers are not allowed.'
    ]);
}


// Validate emails
$emails = [];

foreach ($data['emailAddresses'] as $email) {

    if (
        !is_string($email) ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        strlen($email) > 150
    ) {
        sendResponse(422, [
            'success' => false,
            'message' => 'Invalid email address.'
        ]);
    }

    $emails[] = strtolower($email);
}

if (count(array_unique($emails)) !== count($emails)) {

    sendResponse(422, [
        'success' => false,
        'message' => 'Duplicate email addresses are not allowed.'
    ]);
}


// Normalize values
$data['profileName'] = trim($data['profileName']);

$data['mobileNumbers'] = $mobiles;
$data['emailAddresses'] = $emails;


// Save using DAL
$connection = null;

try {

    $connection = getDbConnection();

    $profileId = insertProfile($connection, $data);

    sendResponse(201, [
        'success' => true,
        'message' => 'Profile saved successfully.',
        'profileId' => $profileId
    ]);

} catch (Throwable $e) {

    error_log('Profile save failed: ' . $e->getMessage());

    sendResponse(500, [
        'success' => false,
        'message' => 'Unable to save profile. Please try again.'
    ]);

} finally {

    if ($connection instanceof mysqli) {
        $connection->close();
    }
}
