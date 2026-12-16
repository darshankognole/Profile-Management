
<?php

// Project root directory
$projectRoot = dirname(__DIR__);

// Load .env file
$envFile = $projectRoot . '/.env';

if (!file_exists($envFile)) {
    throw new RuntimeException('.env file not found');
}

$envValues = parse_ini_file($envFile);

if ($envValues === false) {
    throw new RuntimeException('Unable to read .env file');
}

// Load environment variables
foreach ($envValues as $key => $value) {
    if (getenv($key) === false) {
        putenv("$key=$value");
        $_ENV[$key] = $value;
    }
}

// Database configuration
define('DB_HOST', getenv('DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: '');
define('DB_USER', getenv('DB_USER') ?: '');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');

function getDBConnection(): mysqli
{
    $con = mysqli_connect(
        DB_HOST,
        DB_USER,
        DB_PASS,
        DB_NAME,
        (int) DB_PORT
    );

    if (!$con) {
        throw new RuntimeException(
            'Database connection failed: ' . mysqli_connect_error()
        );
    }

    mysqli_set_charset($con, 'utf8mb4');

    return $con;
}
