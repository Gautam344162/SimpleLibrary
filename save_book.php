<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // sanitize input
    $title    = mysqli_real_escape_string($db_conn, $_POST['book_title']);
    $author   = mysqli_real_escape_string($db_conn, $_POST['book_author']);
    $category = mysqli_real_escape_string($db_conn, $_POST['book_category']);
    $qty      = (int)$_POST['book_quantity'];

    // insert query
    $insert = "INSERT INTO books (title, author, category, quantity)
               VALUES ('$title', '$author', '$category', $qty)";

    if (mysqli_query($db_conn, $insert)) {
        header("Location: main.php");
        exit;
    } else {
        echo "Error inserting data: " . mysqli_error($db_conn);
    }
} else {
    header("Location: main.php");
    exit;
}
?>
