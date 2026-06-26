<?php

include "db.php";

$reg=$_POST['reg'];
$pass=$_POST['pass'];

$sql="
UPDATE students
SET password='$pass'
WHERE reg_no='$reg'
";

if(mysqli_query($conn,$sql))
{
    echo "Password Updated";
}
else
{
    echo mysqli_error($conn);
}

?>