<?php
include 'conf.php';
$sql = "SELECT * FROM info";
$result = mysqli_query($conn, $sql);

echo '<table border = "1" cellspacing = "2" cellpadding = "2">
        <tr>
            <th> ID </th>
            <th> First Name </th>
            <th> Last Name </th>
            <th> Email </th>
            <th> Mobile </th>
            <th> Message </th>
        </tr>';

if(mysqli_num_rows($result) > 0){
    while($row = mysqli_fetch_assoc($result)){
        $id = $row["id"];
        $fname = $row["firstname"];
        $lname = $row["lastname"];
        $email = $row["email"];
        $mobile = $row["mobile"];
        $msg = $row["message"];
    
        echo '<tr>
                <td> '.$id.' </td>
                <td> '.$fname.' </td>
                <td> '.$lname.' </td>
                <td> '.$email.' </td>
                <td> '.$mobile.' </td>
                <td> '.$msg.' </td>
            </tr>';
    }
}
?>