<?php
require "include/header.php";
require "include/procedure.php";

// CREATE
$Name = filter_input(INPUT_POST, 'reviewername', FILTER_SANITIZE_SPECIAL_CHARS);
$Book = filter_input(INPUT_POST, 'book', FILTER_SANITIZE_SPECIAL_CHARS);
$Authorlname = filter_input(INPUT_POST, 'authorlname', FILTER_SANITIZE_SPECIAL_CHARS);
$Authorfname = filter_input(INPUT_POST, 'authorfname', FILTER_SANITIZE_SPECIAL_CHARS);
$Date = filter_input(INPUT_POST, 'datepublished', FILTER_SANITIZE_SPECIAL_CHARS);

if ($Name === null || $Name === '') {
    $errors[] = "Name Required.";
}

if ($Book === null || $Book === '') {
    $errors[] = "Book Name Required.";
}

if ($Authorlname === null || $Authorlame === '') {
    $errors[] = "Author's Last Name Required.";
}

if ($Authorfname === null || $Authorfname === '') {
    $errors[] = "Author's First Name Required.";
}

if ($Date === null || $Date === '') {
    $errors[] = "Year published Required.";
}

$stmt = $conn->prepare(“INSERT INTO bookreviews (reviewername, book, authorlname, authorfname, datepublished) VALUES (:reviewername, :book, :authorlname, :authorfname, :datepublished)”);
$stmt->bindParam(‘:reviewername’, $name);
$stmt->bindParam(‘:age’, $age);
$stmt->bindParam(‘:email’, $email);
$stmt->execute();

// READ

$stmt = $conn->prepare(“SELECT * FROM bookreviews”);
$stmt->execute();
?>