<?php
$host="localhost";
$username="root";
$password="";
$dbname="todo_db";

// connection
$conn=mysqli_connect($host,$username,$password,$dbname);

if(!$conn){
    die("Connection failed:  ".mysqli_connect_errno());
}
else{
    echo "Connected successfully.";
}
?>