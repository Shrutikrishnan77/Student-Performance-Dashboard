<?php

include "db.php";

$reg=$_POST['reg'];
$old=$_POST['oldPass'];
$new=$_POST['newPass'];

$check=mysqli_query(
$conn,
"SELECT * FROM students
WHERE reg_no='$reg'
AND password='$old'"
);

if(mysqli_num_rows($check)==0)
{
    echo "Old Password Incorrect";
    exit();
}

mysqli_query(
$conn,
"UPDATE students
SET password='$new'
WHERE reg_no='$reg'"
);

echo "Password Changed Successfully";

?>