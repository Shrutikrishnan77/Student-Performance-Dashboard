<?php

include "db.php";

$regNo = $_GET['regNo'];

$sql = "SELECT * FROM students WHERE reg_no='$regNo'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){

$row = mysqli_fetch_assoc($result);

echo json_encode($row);

}
else{

echo json_encode([
"error"=>"Student not found"
]);

}

?>