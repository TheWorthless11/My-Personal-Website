<?php
error_reporting(E_ALL); ini_set('display_errors', 1);

$_SERVER = "localhost";
$username= "root";
$password="";
$database_name="contact_form";

// Create a database connection
$con= mysqli_connect($_SERVER,$username,$password,$database_name);


// Check for successful connection
if(!$con){
    die("Connection to this database failed due to ". mysqli_connect_error());
}

echo "Success connecting to the db";

// Collect post variables
$name = $_POST['name']??'';
$email = $_POST['email']??'';
$service=$_POST['service']??'';
$message =$_POST['message']??'';

$sql= "INSERT INTO `contact_form`(`name`, `email`, `service`, `message`, `time`) 
VALUES ('$name','$email','$service','$message', current_timestamp())";

echo $sql;

//Execute the query
if($con->query($sql)== true){
    echo "successfully inserted";
    //Flag for succesful insertion
// $submit=TRUE;

}
else{
    echo "error: $sql <br> $con->error";
}

// Close the database connection
$con->close();

?>