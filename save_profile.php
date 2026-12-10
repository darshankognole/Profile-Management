<?php
/**
 * save_profile.php — endpoint for js/profile-form.js (fetch POST, JSON body).
 * Replies JSON: { success, message, id, profileId } or { success:false, message, errors }.
 * Client validation is only a convenience; this file re-validates everything.
 * TODO before going live: CSRF token, login check, HTTPS.
 */
// header('Content-Type: application/json; charset=utf-8');
// header('Cache-Control: no-store');
// require_once __DIR__ . '/dal/dal_profile.php';

// function respond(int $status, array $body): void
// {
//     http_response_code($status);
//     echo json_encode($body, JSON_UNESCAPED_UNICODE);
//     exit;
// }

// if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//     header('Allow: POST');
//     respond(405, ['success' => false, 'message' => 'Method not allowed.']);
// }

// $input = json_decode((string)file_get_contents('php://input'), true);
// if (!is_array($input)) respond(400, ['success' => false, 'message' => 'Invalid request.']);

// [$data, $errors] = validateProfileInput($input);
// if ($errors) {
//     respond(422, ['success' => false, 'message' => 'Please correct: ' . reset($errors), 'errors' => $errors]);
// }

// try {
//     $saved = saveProfile($data);
//     respond($data['id'] > 0 ? 200 : 201, [
//         'success'   => true,
//         'message'   => $data['id'] > 0 ? 'Profile updated successfully.' : 'Profile saved successfully.',
//         'id'        => $saved['id'],
//         'profileId' => $saved['code'],
//     ]);
// } catch (ProfileException $e) {
//     respond(409, ['success' => false, 'message' => $e->getMessage()]);
// } catch (Throwable $e) {
//     error_log('save_profile: ' . $e->getMessage());   // never send DB details to the browser
//     respond(500, ['success' => false, 'message' => 'Could not save the profile. Please try again.']);
// }

// 1. Tell the browser: "I am sending JSON back"
header('Content-Type: application/json');

// 2. Read the data that JavaScript sent
$raw  = file_get_contents('php://input');   // raw text, like '{"profile_name":"Amit"}'
$data = json_decode($raw, true);            // turn that text into a PHP array

// 3. If nothing valid came, send an error and stop
if (!is_array($data)) {
    http_response_code(400);                // 400 = bad request
    echo json_encode(['success' => false, 'message' => 'Invalid data received.']);
    exit;                                   // stop here, run nothing below
}

// 4. If data is fine, send it back
echo json_encode([
    'success'   => true,
    'message'   => 'Data received (not saved to DB).',
    'id'        => 0,
    'profileId' => 'TEST',
    'data'      => $data                    // your form values go back here
]);