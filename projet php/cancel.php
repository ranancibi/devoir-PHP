<?php
include "config.php";
requireLogin();

$id = (int)$_GET['id'];

$req = $conn->prepare("DELETE FROM bookings WHERE trip_id=? AND user_id=?");
$req->execute([$id, $_SESSION['user']['id']]);

header("Location: my_bookings.php");
exit;
