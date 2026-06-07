<?php
session_start();
// Create connection
$connect = mysqli_connect('scp8-7d10','fundsglo_root','Begood141$$','fundsglo_bankio');

// Check connection
if (!$connect) {
 //  die("Connection failed: " . mysqli_connect_error());
}
 //echo "Connected successfully";
?>