
<?php

include __DIR__ . '/dal_load_data.php';

// Default financial year ID.
// dal_profile.php requires $_SESSION['yid'] while saving profiles.
if (!defined('LOGIN_DEFAULT_YID')) {
    define('LOGIN_DEFAULT_YID', 1);
}

// ===================== LOGIN: START =====================

if (isset($_POST['login'])) {

    header('Content-Type: application/json; charset=utf-8');

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    try {

        $con = getDBConnection();

        // Get username and password from login.js
        $username = trim($_POST['username'] ?? '');
        $password = (string)($_POST['password'] ?? '');

        // Basic server-side validation
        if ($username === '' || $password === '') {
            echo json_encode([
                'success' => false,
                'message' => 'Please enter username and password.'
            ]);
            exit;
        }

        // Escape username before using it in the SQL query
        $username = mysqli_real_escape_string($con, $username);

        // Retrieve user from tbl_user using existing get_data()
        $user_result = get_data(
            "user_id, username, password, role",
            "tbl_user WHERE username='" . $username . "' LIMIT 1"
        );

        // Check whether username exists
        if ($user_result === null) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid username or password.'
            ]);
            exit;
        }

        // Fetch user details
        $user = mysqli_fetch_assoc($user_result);

        // Compare plain-text password (temporary implementation)
        if ($user['password'] !== $password) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid username or password.'
            ]);
            exit;
        }

        // Login successful: create session
        session_regenerate_id(true);

        $_SESSION['user_id'] = (int)$user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Required by existing profile DAL
        $_SESSION['yid'] = LOGIN_DEFAULT_YID;

        // Send success response
        echo json_encode([
            'success' => true,
            'message' => 'Login successful.',
            'redirect' => 'profile-list.php'
        ]);

    } catch (Throwable $e) {

        error_log('dal_login: ' . $e->getMessage());

        http_response_code(500);

        echo json_encode([
            'success' => false,
            'message' => 'Unable to login. Please try again.'
        ]);
    }
}

// ===================== LOGIN: END =====================
