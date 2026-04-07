<?php 

$server="localhost";
$username="root";
$password="";
$con=mysqli_connect($server,$username,$password);
if(!$con)
    {
        die("Connection to this database failed  due to".mysqli_connect_error());
    }
    //echo "Successfully connected to the database";
    if(isset($_POST['name']))
        {
    $name=$_POST['name'];
    $email=$_POST['email'];
    $address=$_POST['address'];
    $course=$_POST['course'];
        $sql="INSERT INTO `registration`.`form` (`fullname`, `email`, `address`, `course`, `Date`) 
         VALUES ( '$name', '$email', '$address', '$course', '2026-04-06 18:04:52.000000')";
        echo $sql;
        if($con->query($sql)==true)
            {
                echo "Successfully inserted";
            }
            else
                {
                    echo "ERROR: $sql <br> $con->error";
                }
                $con->close();
        }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="bg">
    <div class="container">
        <h1>Course Registration Form</h1>
        <h2>Welcome to JSS college of BCA</h2>
        <h3>Fill the required details to apply for the course.</h3>
        <br><br>
        <form method="POST" action="index.php">
           <b> Name:</b><input type="text" name="name" id="name" placeholder="Enter your Full Name"><br><br>
           <b> Email:</b><input type="text" name="email" id="email" placeholder="Enter your Email-id"><br><br>
           <b>Address:</b><textarea name="address" id="textarea" placeholder="Enter your residency here(Street, city, state, zip code)"></textarea><br><br>
           <b> Course:</b><input type="text" name="course" id="course" placeholder="Enter your desired course"><br><br>
           <input type="submit" name="submit" id="submit" value="submit" onclick="alert('Thank you for applying')">
           
        </form>
    </div>
    <script src="script.js"></script>
</div>
</body>
</html>