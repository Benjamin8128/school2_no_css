<?php
include('connect.php');

	$name=$_POST['name'];
    $qlf=$_POST['qlf'];
    $class=$_POST['class'];
	
   
    

if (isset($_POST["create"])) {
    $name = mysqli_real_escape_string($db_con, $_POST["name"]);
    $qlf = mysqli_real_escape_string($db_con, $_POST["qlf"]);
    $class = mysqli_real_escape_string($db_con, $_POST["class"]);

	
    $sqlInsert = "INSERT INTO teacher(name , qlf , class) VALUES ('$name','$qlf','$class')";
    if(mysqli_query($db_con,$sqlInsert)){
        session_start();
        $_SESSION["create"] = "teacher Added Successfully!";
        header("Location:viewteacher.php");
    }else{
        die("Something went wrong");
    }
}


    


?>