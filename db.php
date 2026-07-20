<?php
$servername="localhost";
$username="root";
$password="";
$dbname="db_php";
    $conn=new mysqli($servername,$username,$password,$dbname);
    if (!$conn) {
        echo "db not connected.";
    }
?>