<?php 
$method="POST"; 
$cache="no-cache"; 
include "../head.php";  

if(isset($_POST['job_id'],$_POST['title'],$_POST['company'])){



$job_id = cleanme(trim($_POST['job_id']));
$title = cleanme(trim($_POST['title']));
$company = cleanme(trim($_POST['company']));

$location = isset($_POST['location']) ? cleanme(trim($_POST['location'])) : "";
$description = isset($_POST['description']) ? cleanme(trim($_POST['description'])) : "";
$salary = isset($_POST['salary']) ? cleanme(trim($_POST['salary'])) : "";
$job_type = isset($_POST['job_type']) ? cleanme(trim($_POST['job_type'])) : "";

if(input_is_invalid($job_id) || input_is_invalid($title) || input_is_invalid($company)){
respondBadRequest("All required fields must be filled.");
exit;
}

$update=$connect->prepare("UPDATE jobs SET title=?,company=?,location=?,description=?,salary=?,job_type=? WHERE id=?");

$update->bind_param("ssssssi",$title,$company,$location,$description,$salary,$job_type,$job_id);
$update->execute();

if($update->affected_rows>=0){

$get=$connect->prepare("SELECT * FROM jobs WHERE id=?");
$get->bind_param("i",$job_id);
$get->execute();
$data=$get->get_result()->fetch_assoc();

respondOK($data,"Job updated successfully");

}else{
respondBadRequest("Job update failed.");
}

}else{
respondBadRequest("Invalid request.");
}
?>