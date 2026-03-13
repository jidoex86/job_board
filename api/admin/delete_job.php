<?php 
$method="POST"; 
$cache="no-cache"; 
include "../head.php";  

if(isset($_POST['job_id'])){



$job_id = cleanme(trim($_POST['job_id']));

if(input_is_invalid($job_id)){
respondBadRequest("Job ID required.");
exit;
}

$delete=$connect->prepare("DELETE FROM jobs WHERE id=?");
$delete->bind_param("i",$job_id);
$delete->execute();

if($delete->affected_rows>0){

respondOK([],"Job deleted successfully");

}else{

respondBadRequest("Job deletion failed.");

}

}else{
respondBadRequest("Invalid request.");
}
?>