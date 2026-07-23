<?php

include "connect.php";

$name=$_POST['name'];
$phone=$_POST['phone'];
$email=$_POST['email'];
$message=$_POST['message'];

$sql="INSERT INTO feedback(name,phone,email,message)
VALUES('$name','$phone','$email','$message')";

if($conn->query($sql)){

echo "<h2>Спасибо! Сообщение отправлено.</h2>";

}else{

echo "Ошибка";

}

$conn->close();

?>