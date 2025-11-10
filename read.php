<!DOCTYPE html>
<html>
<head>
    <title>Read Users</title>
</head>

<body>
    <h1>User List</h1>
    <a href="index.php">Home</a> | <a href="create.php">Add User</a>
    <br><br>

    <form method="GET" action="read.php" id="searchForm">
        <input type="text" name="keyword" placeholder="Search by name or email..." 
        value="">
        <button type="submit">Search</button>
    </form>
    <br>

<?php
require_once "db.php";

function read_records($keyword = "") {
    global $conn;
    if ($keyword != "") {
        $sql = "SELECT * FROM users
                WHERE name LIKE '%$keyword%'
                OR email LIKE '%$keyword%'";
    } else {
        $sql = "SELECT * FROM users";
    }
    return mysqli_query($conn, $sql);
}

$keyword = isset($_GET['keyword']) ? $_GET['keyword'] : "";
$result = read_records($keyword);

if (mysqli_num_rows($result) > 0) {
    echo "<table border='1' cellpadding='10'>
            <tr><th>ID</th><th>Name</th><th>Email</th></tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['email']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    echo "<p>No users found.</p>";
}
?>
</body>
</html>
