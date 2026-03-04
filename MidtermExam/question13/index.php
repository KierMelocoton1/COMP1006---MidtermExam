<?php
require "include/header.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entering Book Reviews</title>
</head>
    <main>
        <h2>Enter Your Book Review:</h2>
        <form>
            <label for="reviewername" class="form-label">Reviewer Name</label>
            <input type="text" id="reviewername" name="reviewername" class="form-control">
            <label for="book" class="form-label">Book</label>
            <input type="text" id="book" name="book" placeholder="Enter Book Name" class="form-control">
            <label for="authorlname" class="form-label">Author's Last Name</label>
            <input type="text" id="authorlname" name="authorlname" class="form-control">
            <label for="authorfname" class="form-label">Author's First Name</label>
            <input type="text" id="authorfname" name="authorfname" class="form-control">
            <label for="datepublished" class="form-label">Year of Publishment</label>
            <input type="text" id="datepublished" name="datepublished">
        </form>
    </main>
</html>

<?php require "includes/footer.php"; ?>