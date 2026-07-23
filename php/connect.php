<?php

$host="localhost";
$user="root";
$password="";
$dbname="ElyaPlugGames";

$conn=new mysqli($host,$user,$password,$dbname);

if($conn->connect_error){
    die("Ошибка подключения");
}

?>