<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "school";

//create connection
$conn =new mysqli($servername,$username,$password,$dbname);

//check connection
if (!$conn == TRUE) {
    die("Connection failed.".$conn->connect_error);
}else{
    echo "Connected successfully";                                              
}

//collect and sanitaze data
if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit'])){
$student = mysqli_real_escape_string($conn,$_POST['studentname']);
$classes  = mysqli_real_escape_string($conn,$_POST['class']);
$message = mysqli_real_escape_string($conn,$_POST['message']);
}

//Inserting data into database
$sql = "INSERT INTO feedback(studentname,class,message) VALUES('$student','$classes','$message')";

//check database instertion
if($conn -> query($sql) == TRUE){
    echo "<h2>New record created successfully.</h2>";
     //redirect user into original view
     header("Location:Feedback-Form.html");
     exit(); //prevent further execution of code
}else {
    echo '<p style="color:red; font-weight:600; font-family;gerevonda;">Error:'.$sql."<br>".$conn -> error;
}

//close connection
$conn-> close();

?>