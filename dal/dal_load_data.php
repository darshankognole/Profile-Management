<?php

require_once __DIR__ . '/dal_db.php';

/**
 * Fetch records using the existing company helper pattern.
 *
 * Example:
 * get_data("profile_id, profile_name", "tbl_profile WHERE profile_id=1");
 */
function get_data($Cols, $Table)
{
    static $con = null;

    if ($con === null) {
        $con = getDBConnection();
    }

    $query = "SELECT " . $Cols . " FROM " . $Table;

    $result = mysqli_query($con, $query);

    if ($result === false) {
        error_log('get_data error: ' . mysqli_error($con));
        throw new RuntimeException('Unable to retrieve data.');
    }

    return mysqli_num_rows($result) > 0 ? $result : null;
}

/**
 * Return one value using the existing helper pattern.
 */
function execute_query_and_retunvalue($column, $table_name_where_condition, $return_val)
{
    $records = get_data($column, $table_name_where_condition);

    if (!$records) {
        return null;
    }

    $record = mysqli_fetch_assoc($records);

    return $record[$return_val] ?? null;
}