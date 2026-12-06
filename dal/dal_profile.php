
<?php

require_once __DIR__ . '/dal_db.php';


function insertProfile(mysqli $connection, array $data): int
{
    try {

        // Start database transaction
        $connection->begin_transaction();

        // Convert TDS yes/no into database 1/0
        $tdsApplicable = ($data['tdsApplicable'] === 'yes') ? 1 : 0;

        // 1. Insert main profile
        $sql = "INSERT INTO profiles (
            profile_type,
            profile_name,

            permanent_address,
            permanent_pincode,
            permanent_city,
            permanent_district,
            permanent_state,

            temporary_address,
            temporary_pincode,
            temporary_city,
            temporary_district,
            temporary_state,

            tds_applicable,
            gst_number,
            pan_number
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $connection->prepare($sql);

        $stmt->bind_param(
            "ssssssssssssiss",

            $data['profileType'],
            $data['profileName'],

            $data['permanentAddress'],
            $data['permanentPin'],
            $data['permanentCity'],
            $data['permanentDistrict'],
            $data['permanentState'],

            $data['temporaryAddress'],
            $data['temporaryPin'],
            $data['temporaryCity'],
            $data['temporaryDistrict'],
            $data['temporaryState'],

            $tdsApplicable,
            $data['gstNumber'],
            $data['panNumber']
        );

        $stmt->execute();

        // Get newly created profile ID
        $profileId = $connection->insert_id;

        $stmt->close();


        // 2. Insert multiple mobile numbers
        $mobileSql = "INSERT INTO profile_mobiles
                      (profile_id, mobile_number)
                      VALUES (?, ?)";

        $mobileStmt = $connection->prepare($mobileSql);

        foreach ($data['mobileNumbers'] as $mobile) {

            $mobileStmt->bind_param(
                "is",
                $profileId,
                $mobile
            );

            $mobileStmt->execute();
        }

        $mobileStmt->close();


        // 3. Insert multiple email addresses
        $emailSql = "INSERT INTO profile_emails
                     (profile_id, email)
                     VALUES (?, ?)";

        $emailStmt = $connection->prepare($emailSql);

        foreach ($data['emailAddresses'] as $email) {

            $emailStmt->bind_param(
                "is",
                $profileId,
                $email
            );

            $emailStmt->execute();
        }

        $emailStmt->close();


        // All operations successful
        $connection->commit();

        return $profileId;

    } catch (Throwable $e) {

        // Undo all database changes
        $connection->rollback();

        throw $e;
    }
}
