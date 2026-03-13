<?php

$method = "POST";
$cache  = "no-cache";
include "../head.php";

if (
    isset(
        $_POST['job_id'],
        $_POST['applicant_name'],
        $_POST['applicant_email'],
        $_POST['applicant_phone'],
        
    )
) {

    $job_id          = cleanme(trim($_POST['job_id']));
    $applicant_name  = cleanme(trim($_POST['applicant_name']));
    $applicant_email = cleanme(trim($_POST['applicant_email']));
    $applicant_phone = cleanme(trim($_POST['applicant_phone'])) ; 
    
    // ======================
    // VALIDATION SECTION
    // ======================

    if (
        input_is_invalid($job_id) ||
        input_is_invalid($applicant_name) ||
        input_is_invalid($applicant_email)
    ) {

        respondBadRequest("Required fields must be filled.");

    } else if (!is_numeric($job_id)) {

        respondBadRequest("Invalid Job ID.");

    } else if (!filter_var($applicant_email, FILTER_VALIDATE_EMAIL)) {

        respondBadRequest("Invalid email address.");

    } else {

        $job_id = (int)$job_id;

        // ======================
        // CHECK IF JOB EXISTS
        // ======================

        $checkJob = $connect->prepare("
            SELECT id FROM jobs WHERE id = ?
        ");

        if (!$checkJob) {
            respondBadRequest("Prepare failed: " . $connect->error);
        }

        $checkJob->bind_param("i", $job_id);
        $checkJob->execute();
        $jobResult = $checkJob->get_result();

        if ($jobResult->num_rows == 0) {

            respondBadRequest("Job not found.");

        } else {

            // ======================
            // CHECK DUPLICATE APPLICATION
            // ======================

            $checkApplication = $connect->prepare("
                SELECT id FROM job_applications 
                WHERE job_id = ? 
                AND applicant_email = ?
            ");

            if (!$checkApplication) {
                respondBadRequest("Prepare failed: " . $connect->error);
            }

            $checkApplication->bind_param("is", $job_id, $applicant_email);
            $checkApplication->execute();
            $appResult = $checkApplication->get_result();

            if ($appResult->num_rows > 0) {

                respondBadRequest("You have already applied for this job.");

            } else {

                // ======================
                // INSERT APPLICATION
                // ======================

                $insertApplication = $connect->prepare("
                    INSERT INTO job_applications
                    (job_id, applicant_name, applicant_email, applicant_phone)
                    VALUES (?, ?,  ?, ?)
                ");

                if (!$insertApplication) {
                    respondBadRequest("Prepare failed: " . $connect->error);
                }

                $insertApplication->bind_param(
                    "isss",
                    $job_id,
                    $applicant_name,
                    $applicant_email,
                    $applicant_phone
                    
                );

                $insertApplication->execute();

                if ($insertApplication->affected_rows > 0) {

                    $application_id = $connect->insert_id;

                    $getApplication = $connect->prepare("
                        SELECT * FROM job_applications WHERE id = ?
                    ");

                    $getApplication->bind_param("i", $application_id);
                    $getApplication->execute();
                    $applicationDetails = $getApplication->get_result()->fetch_assoc();

                    respondOK($applicationDetails, "Job application submitted successfully");

                } else {

                    respondBadRequest("Application failed.");

                }
            }
        }
    }

} else {

    respondBadRequest("Invalid request. Required fields missing.");

}

?>