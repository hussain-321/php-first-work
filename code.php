<?php
// echo 'form handling';

if(isset($_POST['Register'])){
$name = $_POST['uname'];
$email = $_POST['uemail'];
$pass = $_POST['upassword'];
$address = $_POST['uaddress'];

echo $name . '<br>' . $email . '<br>' . $pass . '<br>' . $address ;


} 


?>