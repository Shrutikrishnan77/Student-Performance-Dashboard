<?php

include "db.php";

$reg=$_POST['reg'];

$att_oops=$_POST['oops'];
$att_eng=$_POST['eng'];
$att_maths=$_POST['maths'];
$att_fwt=$_POST['fwt'];
$att_dsa=$_POST['dsa'];

$sql="
UPDATE students
SET
att_oops='$att_oops',
att_eng='$att_eng',
att_maths='$att_maths',
att_fwt='$att_fwt',
att_dsa='$att_dsa'
WHERE reg_no='$reg'
";

if(mysqli_query($conn,$sql))
{
    echo "Attendance Updated";
}
else
{
    echo "Error";
}

?>