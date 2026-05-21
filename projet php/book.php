<?php

include "config.php";
requireLogin();

$id = (int)$_GET['id'];


$check = $conn->prepare("SELECT id FROM bookings WHERE user_id=? AND trip_id=?");
$check->execute([$_SESSION['user']['id'], $id]);
if (!$check->fetch()) {
    // Check trip exists and isn't own trip
    $trip = $conn->prepare("SELECT id FROM trips WHERE id=? AND user_id!=?");
    $trip->execute([$id, $_SESSION['user']['id']]);
    if ($trip->fetch()) {
        $req = $conn->prepare("INSERT INTO bookings(user_id, trip_id) VALUES(?,?)");
        $req->execute([$_SESSION['user']['id'], $id]);
    }
}

header("Location: my_bookings.php?booked=1");
exit;
