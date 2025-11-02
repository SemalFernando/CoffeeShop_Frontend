<?php
 
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "Coffee_Shop";

$conn = mysqli_connect($servername, $username, $password, $dbname);

if(!$conn){
    die("Connection failed" . mysqli_connect_error());
}
echo "Successfully Connected <br>";

?>