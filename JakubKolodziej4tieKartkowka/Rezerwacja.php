<?php
$con = mysqli_connect("localhost", "root", "", "restauracja")

if (isset($_POST["data"]) && ($_POST['osoby']) && ($_POST[telefon]))
    $data = $_POST['data'];
$osoby = $_POST["data"];
$telefon = $_POST['telefon'];

$sql = 'INSERT into rezerwacje into VALUES (NULL, 