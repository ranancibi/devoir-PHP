<?php
include "config.php";
requireLogin();

$id = (int)$_GET['id'];

// Only delete own trips
$req = $conn->prepare("DELETE FROM trips WHERE id=? AND user_id=?");
$req->execute([$id, $_SESSION['user']['id']]);

// Also delete related bookings
$req2 = $conn->prepare("DELETE FROM bookings WHERE trip_id=?");
$req2->execute([$id]);

header("Location: my_trips.php");
exit;
