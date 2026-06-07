<?php
// Create connection
$conn = new mysqli('scp8-7d10', 'fundsglo_root', 'Begood141$$','fundsglo_bankio');

// Check connection
if ($conn->connect_error) {
    return "Connection failed: " . $conn->connect_error;
}
?>