<?php
include "db.php";

$user=$_POST['username'];
$pass=$_POST['password'];

$sql="SELECT * FROM students 
WHERE reg_no='$user' 
AND password='$pass'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0){
echo "success";
}
else{
echo "invalid";
}
?>