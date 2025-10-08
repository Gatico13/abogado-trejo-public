<?php
$servername="localhost";
$username="root";
$password="";
$dbname="abogado penal";

$conn=new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error){
    die("Conexion faliida: ". $conn->connect_error);
}
?>