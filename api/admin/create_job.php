<?php

$method = "POST";
$cache  = "no-cache";
include "../head.php";

if (
    isset(
        $_POST['title'],
        $_POST['company']
    )
) {

    $title       = cleanme(trim($_POST['title']));
    $company     = cleanme(trim($_POST['company']));
    $location    = isset($_POST['location']) ? cleanme(trim($_POST['location'])) : null;
    $description = isset($_POST['description']) ? cleanme(trim($_POST['description'])) : null;
    $salary      = isset($_POST['salary']) ? cleanme(trim($_POST['salary'])) : null;
    $job_type    = isset($_POST['job_type']) ? cleanme(trim($_POST['job_type'])) : null;

    // ======================
    // VALIDATION SECTION
    // ======================

    if (
        input_is_invalid($title) ||
        input_is_invalid($company)
    ) {

        respondBadRequest("Job title and company are required.");

    } else {

        // ======================
        // CHECK DUPLICATE JOB
        // ======================

        $checkJob = $connect->prepare("
            SELECT id FROM jobs 
            WHERE title = ? 
            AND company = ?
        ");

        if (!$checkJob) {
            respondBadRequest("Prepare failed: " . $connect->error);
        }

        $checkJob->bind_param("ss", $title, $company);
        $checkJob->execute();
        $jobResult = $checkJob->get_result();

        if ($jobResult->num_rows > 0) {

            respondBadRequest("This job already exists for this company.");

        } else {

            // ======================
            // INSERT JOB
            // ======================

            $insertJob = $connect->prepare("
                INSERT INTO jobs
                (title, company, location, description, salary, job_type)
                VALUES (?, ?, ?, ?, ?, ?)
            ");

            if (!$insertJob) {
                respondBadRequest("Prepare failed: " . $connect->error);
            }

            $insertJob->bind_param(
                "ssssss",
                $title,
                $company,
                $location,
                $description,
                $salary,
                $job_type
            );

            $insertJob->execute();

            if ($insertJob->affected_rows > 0) {

                $job_id = $connect->insert_id;

                $getJob = $connect->prepare("
                    SELECT * FROM jobs WHERE id = ?
                ");

                $getJob->bind_param("i", $job_id);
                $getJob->execute();
                $jobDetails = $getJob->get_result()->fetch_assoc();

                respondOK($jobDetails, "Job created successfully");

            } else {

                respondBadRequest("Job creation failed.");

            }
        }
    }

} else {

    respondBadRequest("Invalid request. Required fields missing.");

}

?>