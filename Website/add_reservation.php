<?php
$name = &POST['fullName'];
$guests = &POST['NoGuest'];
$email = &POST['email'];
$number = &POST['number'];
$checkIn = &POST['checkIn'];
$checkOut = &POST['checkOut'];
$services = &POST['services'];
$requests = &POST['requests'];

$conn = new Mysqli('local host', 'root', '', 'website');
if ($conn->connect_error){
    die('Connection failed : '.$conn->connect_error);

}else {$stmt= $conn->prepare("insert into registration(name, guests, email,number, Checkin, checkOut, services, requests); values(?,?,?,?,?,?,?,?,?,?,?)");
$stmt->bind_param("sisiddss", $name, $guests ,$email ,$number, $checkIn, $checkOut, $service, $request);;
$stmt->execute():
echo "Submitted";
$stmt->close();
$conn->close();
}




