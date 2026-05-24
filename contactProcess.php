<?php

include "connection.php";

$name = $_POST["name"];
$mobile = $_POST["mobile"];
$email = $_POST["email"];
$msg = $_POST["msg"];

// echo($name);
// echo($mobile);
// echo($email);
// echo($msg);

if (empty($name)) {
    echo ("Please Enter Your Name");
} else if (strlen($name) > 50) {
    echo ("Name Must Contain LOWER THAN 50 Characters.");
} else if (empty($mobile)) {
    echo ("Please Enter Your Mobile Number");
} else if (strlen($mobile) > 10) {
    echo ("Mobile Number Must Contain LOWER THAN 10 Characters.");
} else if (!preg_match("/07[0,1,2,4,5,6,7,8]{1}[0-9]{7}/", $mobile)) {
    echo ("Invalid Mobile Number.");
} else if (empty($email)) {
    echo ("Please Enter Your Email");
} else if (strlen($email) > 100) {
    echo ("Email Address Must Contain LOWER THAN 100 characters.");
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalid Email Address.");
} else if (empty($msg)) {
    echo ("Please Enter Your Message");
} else {

    $d = new DateTime();
    $tz = new DateTimeZone("Asia/Colombo");
    $d->setTimezone($tz);
    $date = $d->format("Y-m-d H:i:s");

    Database::iud("INSERT INTO `if0_38063619_me`.`message`
        (`name`,`mobile`,`email`,`msg`,`date`) VALUES 
        ('" . $name . "','" . $mobile . "','" . $email . "','" . $msg . "','" . $date . "')");


    echo ("success");
}

