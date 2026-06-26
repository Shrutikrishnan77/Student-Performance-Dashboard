<?php

include "db.php";

$reg  = $_POST['reg'];
$name = $_POST['name'];
$pass = $_POST['pass'];

$o1 = $_POST['o1'];
$e1 = $_POST['e1'];
$m1 = $_POST['m1'];
$f1 = $_POST['f1'];
$d1 = $_POST['d1'];

$o2 = $_POST['o2'];
$e2 = $_POST['e2'];
$m2 = $_POST['m2'];
$f2 = $_POST['f2'];
$d2 = $_POST['d2'];

$check = mysqli_query(
    $conn,
    "SELECT * FROM students WHERE reg_no='$reg'"
);

if(mysqli_num_rows($check) > 0)
{
    echo "Student already exists";
    exit();
}

$sql = "
INSERT INTO students
(
reg_no,
name,
password,

oops1,
eng1,
maths1,
fwt1,
dsa1,

oops2,
eng2,
maths2,
fwt2,
dsa2,

att_oops,
att_eng,
att_maths,
att_fwt,
att_dsa
)

VALUES
(
'$reg',
'$name',
'$pass',

'$o1',
'$e1',
'$m1',
'$f1',
'$d1',

'$o2',
'$e2',
'$m2',
'$f2',
'$d2',

0,
0,
0,
0,
0
)
";

if(mysqli_query($conn,$sql))
{
    echo "Student Added Successfully";
}
else
{
    echo mysqli_error($conn);
}

?>