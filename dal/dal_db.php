
<?php

function getDbConnection(): mysqli
{
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "profile_management";

    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

    $connection = new mysqli(
        $host,
        $username,
        $password,
        $database
    );

    $connection->set_charset("utf8mb4");

    return $connection;
}

