<?php
include 'connection.php';

if (isset($_GET['id'])) {
    $bookId = (int)$_GET['id'];

    $delete = "DELETE FROM books WHERE book_id = $bookId";
    mysqli_query($db_conn, $delete);
}

header("Location: main.php");
exit;
?>
