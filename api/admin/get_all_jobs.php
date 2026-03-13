<?php 
$method="GET"; 
$cache="no-cache"; 
include "../head.php";  



$get=$connect->prepare("SELECT * FROM jobs ORDER BY created_at DESC");
$get->execute();

$result=$get->get_result();

$jobs=[];

while($row=$result->fetch_assoc()){
$jobs[]=$row;
}

respondOK($jobs,"Jobs fetched successfully");

?>