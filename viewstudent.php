<!DOCTYPE html>
<html>
<head>
<title>View student Information </title>
 <link rel="icon" href="pic.jpg" type="image/icon type">
</head>
<center>
<body>
<?php include __DIR__ . '/includes/header.php'; ?>

<center><h1>STUDENT DETAILS</h1></center>
   
 <div class="panel-body">
 <div class="table-responsive table-bordered">
   <table class="table">
      <thead>
	  
     <tr>
 <th>#</th>
 <th>Name </th>
 <th>Address </th>
 <th>Date of Birth</th>
 <th>Action</th>
 </tr>
 </thead>
 
<tbody>

<?php
include 'connect.php';
$sql=mysqli_query($db_con,"select * from student");
$cnt=1;
while($row=mysqli_fetch_array($sql))
{
?>


                                        <tr>
                                            <td><?php echo $cnt;?></td>
                                            <td><?php echo htmlentities($row['name']);?></td>
                                            <td><?php echo htmlentities($row['address']);?></td>
                                            <td><?php echo htmlentities($row['dob']);?></td>
											
                                         
                                            <td>
                    
                    <a href="editstudent.php?id=<?php echo $row['id']; ?>" class="btn btn-warning">Edit</a>
                    <a href="deletestudent.php?id=<?php echo $row['id']; ?>" class="btn btn-danger">Delete</a>
                </td>
                                            <td>
                                            
                                        </tr>
<?php 
$cnt++;
} ?>

                                        
                                    </tbody>
                                </table>
								
								
                            </div>
                        </div>
                    </div>
                     <!--  End  Bordered Table  -->
                </div>
            </div>



<?php include __DIR__ . '/includes/footer.php'; ?>

        </div>
    </div>
   
   
</body>
</html>

