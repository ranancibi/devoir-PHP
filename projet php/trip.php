<?php
include "config.php";

if(isset($_POST['add'])){

    $departure = $_POST['departure'];
    $destination = $_POST['destination'];
    $date = $_POST['date'];
    $seats = $_POST['seats'];
    $price = $_POST['price'];

    $req = $conn->prepare("INSERT INTO trips(user_id,departure,destination,date,seats,price)
    VALUES(?,?,?,?,?,?)");

    $req->execute([
        $_SESSION['user']['id'],
        $departure,
        $destination,
        $date,
        $seats,
        $price
    ]);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Trip</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h2>Ajouter trajet</h2>

<form method="POST">

<input type="text" name="departure" placeholder="Départ">

<input type="text" name="destination" placeholder="Destination">

<input type="date" name="date">

<input type="number" name="seats" placeholder="Places">

<input type="number" name="price" placeholder="Prix">

<button name="add">Ajouter</button>

</form>

</div>

</body>
</html>