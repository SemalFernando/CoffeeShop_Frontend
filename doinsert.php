<?php
include 'conf.php';

$txtfname = $_POST['fname'];
$txtlname = $_POST['lname'];
$txtemail = $_POST['email'];
$txtmobile = $_POST['mobile'];
$txtmsg = $_POST['message'];

$sql = "INSERT INTO info(firstname, lastname, email, mobile, message)
        VALUES ('$txtfname', '$txtlname', '$txtemail', '$txtmobile', '$txtmsg')";

echo "<br>";
echo "<br>";
var_dump($sql);
echo "<br>";

if(mysqli_query($conn, $sql)){
    echo "<br> New Record Created";
} else {
    echo "Error: " . mysqli_error($conn);
}
mysqli_close($conn);

?>