<?php
include('connect.php');

	$name=$_POST['name'];
    $address=$_POST['address'];
    $dob=$_POST['dob'];
	
   
    

if (isset($_POST["create"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $address = mysqli_real_escape_string($db_con, $_POST["address"]);
    $dob = mysqli_real_escape_string($db_con, $_POST["dob"]);

	
    $sqlInsert = "INSERT INTO student(name , address , dob) VALUES ('$name','$address','$dob')";
    if(mysqli_query($db_con,$sqlInsert)){
        session_start();
        $_SESSION["create"] = "student Added Successfully!";
        header("Location:viewstudent.php");
    }else{
        die("Something went wrong");
    }
}


    


?>