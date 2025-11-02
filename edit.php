<?php 
include 'conf.php';

    $id = $_GET['id'];

    $sql = "SELECT * FROM info WHERE id = '$id'";
    $result = mysqli_query($conn, $sql);

    if(mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $fname = $row["firstname"];
        $lname = $row["lastname"];
        $email = $row["email"];
        $mobile = $row["mobile"];
        $msg = $row["message"];
	}

    if(isset($_POST['submit'])) {

        $new_fname = $_POST['fname'];
        $new_lname = $_POST['lname'];
        $new_email = $_POST['email'];
        $new_mobile = $_POST['mobile'];
        $new_msg = $_POST['message'];

        $update_sql = "UPDATE info SET firstname = '$new_fname', lastname = '$new_lname', email = '$new_email', mobile = '$new_mobile', message = '$new_msg' WHERE id = $id";
        
        if(mysqli_query($conn, $update_sql)) {
            header("Location: read.php");

        } else {
            echo "Error updating record: " .mysqli_error($conn);
        }
    }
?>

<html lang="en">
<head></head>
<body>
    <h2>Edit Record</h2>

    <form method="post" action="">
        <div class="input-box">
            <div class="input-field">
                <label> First Name: </label> <input type="text" placeholder="First Name" id="fname" name="fname" value="<?php echo $fname; ?>"> <br><br>
                <span class="focus"></span>
            </div>
            <div class="input-field">
                <label> Last Name: </label> <input type="text" placeholder="Last Name" id="lname" name="lname" value="<?php echo $lname; ?>"> <br><br>
                <span class="focus"></span>
            </div>

            <span class="animate scroll" style="--i:3;"></span>
        </div>

        <div class="input-box">
            <div class="input-field">
                <label> Email: </label> <input type="text" placeholder="Email Address" id="email" name="email" value="<?php echo $email; ?>"> <br><br>
                <span class="focus"></span>
            </div>
            <div class="input-field">
                <label> Mobile Number: </label> <input type="number" placeholder="Mobile Number" id="mobile" name="mobile" value="<?php echo $mobile; ?>"> <br><br>
                <span class="focus"></span>
            </div>

            <span class="animate scroll" style="--i:5;"></span>
        </div>

        <div class="textarea-field">
            <label> Message: </label> <textarea name="message" id="message" rows="10" cols="30" placeholder="Your Message" value="<?php echo $msg; ?>"></textarea> <br><br>
            <span class="focus"></span>

            <span class="animate scroll" style="--i:7;"></span>
        </div>

        <div class="btn-box btns">
            <button type="submit" name="submit" value="Update" class="btn">Submit</button>

            <span class="animate scroll" style="--i:9;"></span>
        </div>
    </form>
    
</body>
</html>
