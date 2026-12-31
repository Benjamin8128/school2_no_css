<?php
include('connect.php');

	$name=$_POST['name'];
    $possition=$_POST['possition'];
    $email=$_POST['email'];
	
   
    

if (isset($_POST["create"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $possition = mysqli_real_escape_string($db_con, $_POST["possition"]);
    $email = mysqli_real_escape_string($db_con, $_POST["email"]);

	
    $sqlInsert = "INSERT INTO admin(name , possition , email) VALUES ('$name','$possition','$email')";
    if(mysqli_query($db_con,$sqlInsert)){
        session_start();
        $_SESSION["create"] = "admin Added Successfully!";
        header("Location:viewadmin.php");
    }else{
        die("Something went wrong");
    }
}


    


?>