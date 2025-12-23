<?php
include 'connection.php';

// handle category search
$category = "";
if (!empty($_GET['cat'])) {
    $category = $_GET['cat'];

    $sql  = "SELECT * FROM books WHERE category LIKE ?";
    $stmt = mysqli_prepare($db_conn, $sql);
    $likeCat = "%".$category."%";
    mysqli_stmt_bind_param($stmt, "s", $likeCat);
    mysqli_stmt_execute($stmt);
    $books = mysqli_stmt_get_result($stmt);
} else {
    $books = mysqli_query($db_conn, "SELECT * FROM books");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Simple Library</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }

        .wrapper {
            max-width: 960px;
            margin: 0 auto;
            background-color: #ffffff;
            border: 1px solid #dddddd;
            border-radius: 6px;
            padding: 18px 20px 22px;
        }

        h1 {
            margin: 0 0 14px;
            font-size: 24px;
            color: #222222;
        }

        h2 {
            margin: 16px 0 8px;
            font-size: 18px;
            color: #333333;
        }

        .layout {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .panel {
            flex: 1 1 320px;
            background-color: #fafafa;
            border: 1px solid #e0e0e0;
            border-radius: 4px;
            padding: 12px 14px 14px;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        label {
            font-size: 13px;
            color: #444444;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 6px 8px;
            font-size: 14px;
            border: 1px solid #cccccc;
            border-radius: 3px;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            border-color: #0077cc;
            outline: none;
        }

        .btn-row {
            display: flex;
            gap: 8px;
            margin-top: 4px;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 3px;
            border: 1px solid transparent;
            font-size: 13px;
            cursor: pointer;
        }

        .btn-primary {
            background-color: #0077cc;
            border-color: #0062a5;
            color: #ffffff;
        }

        .btn-primary:hover {
            background-color: #005fa3;
        }

        .btn-secondary {
            background-color: #e5e5e5;
            border-color: #cccccc;
            color: #333333;
        }

        .btn-secondary:hover {
            background-color: #d4d4d4;
        }

        .search-form {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .search-form input[type="text"] {
            flex: 1;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 14px;
        }

        th, td {
            border: 1px solid #dddddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f0f0f0;
            font-size: 13px;
        }

        tr:nth-child(even) {
            background-color: #fafafa;
        }

        .delete-link {
            color: #cc0000;
            text-decoration: none;
            font-size: 13px;
        }

        .delete-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 700px) {
            .layout {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div class="wrapper">
    <h1>Library Management</h1>

    <div class="layout">
        <!-- Add Book -->
        <div class="panel">
            <h2>Add Book</h2>
            <form action="save_book.php" method="post">
                <div>
                    <label>Title</label>
                    <input type="text" name="book_title" required>
                </div>

                <div>
                    <label>Author</label>
                    <input type="text" name="book_author" required>
                </div>

                <div>
                    <label>Category</label>
                    <input type="text" name="book_category" required>
                </div>

                <div>
                    <label>Quantity</label>
                    <input type="number" name="book_quantity" min="1" value="1" required>
                </div>

                <div class="btn-row">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>

        <!-- Search by Category -->
        <div class="panel">
            <h2>Search by Category</h2>
            <form method="get" class="search-form">
                <input type="text" name="cat" placeholder="Enter category"
                       value="<?php echo htmlspecialchars($category); ?>">
                <button type="submit" class="btn btn-primary">Search</button>
                <a href="main.php">
                    <button type="button" class="btn btn-secondary">Reset</button>
                </a>
            </form>
        </div>
    </div>

    <!-- List of books -->
    <h2>All Books</h2>
    <table>
        <tr>
            <th>#ID</th>
            <th>Title</th>
            <th>Author</th>
            <th>Category</th>
            <th>Qty</th>
            <th>Action</th>
        </tr>
        <?php if ($books && mysqli_num_rows($books) > 0): ?>
            <?php while ($row = mysqli_fetch_assoc($books)): ?>
                <tr>
                    <td><?php echo $row['book_id']; ?></td>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['author']); ?></td>
                    <td><?php echo htmlspecialchars($row['category']); ?></td>
                    <td><?php echo $row['quantity']; ?></td>
                    <td>
                        <a class="delete-link"
                           href="delete_book.php?id=<?php echo $row['book_id']; ?>"
                           onclick="return confirm('Are you sure you want to delete this record?');">
                            delete
                        </a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="6">No records found.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>
</body>
</html>
