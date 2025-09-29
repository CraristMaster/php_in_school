<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display_View</title>
    <style>
        table{
            border:1px solid black;
            border-collapse:collapse;
        }
        th{
            border:1px solid black;
        }
        td{
            border:1px solid black;
        }
        th,td{
            padding:15px;
            border:1px solid black;
        }
    </style>
</head>
<body>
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
   # echo "Connected successfully";                                        
}

//collect and sanitaze data
if($_SERVER['REQUEST_METHOD'] == "POST" && isset($_POST['submit'])){
$student = mysqli_real_escape_string($conn,$_POST['studentname']);
$classes  = mysqli_real_escape_string($conn,$_POST['class']);
$clubs = mysqli_real_escape_string($conn,$_POST['club']);
}
 
//Retrive data from databases tables
$sql = "SELECT studentname,class,club from user_club";
 
//execute query
$result = $conn -> query($sql);

//check result
$count = $result -> num_rows;
if ($count > 0){
    echo "<table>
    <tr>
    <th>StudentName</th>
    <th>ClassName</th>
    <th>Club of Interest</th>
    </tr>";
    //use while loop to retrive those records by iterate
    while($row = $result -> fetch_assoc()){
        echo "
        <tr>
        <td>".$row['studentname']."</td>
        <td>".$row['class']."</td>
        <td>".$row['club']."</td>
        </tr>";
    }
  }else {
        echo "No record found.";
     }

//close database connection
$conn -> close();
?>
</body>
</html>