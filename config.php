<?php

$host = "localhost";
$dbname = "employee_db";
$username = "root";
$password = "";





try{
    $conn = new PDO("mysql:host=$host;dbname=$dbname", "root", "");

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

}catch(PDOException $e){
    die("Connection Failed");
}

?>