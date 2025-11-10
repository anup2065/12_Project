<!DOCTYPE html>
<html>
<head>
    <title>Create User</title>
    <link rel="stylesheet" href="style.css">
    <script>
        function validateForm() {
            let name = document.userForm.name.value.trim();
            let email = document.userForm.email.value.trim();

            if (name === "") {
                alert("Name is required!");
                return false;
            }

            let emailPattern = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,3}$/;
            if (!emailPattern.test(email)) {
                alert("Enter a valid email!");
                return false;
            }

            return true;
        }
    </script>
</head>
<body>
    <h1>Add User</h1>
    <a href="index.php">Home</a> | <a href="read.php">View Users</a>
    <br><br>
    <form name="userForm" method="POST" onsubmit="return validateForm()">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        <button type="submit">Save</button>
    </form>
</body>
</html>

<?php
require_once "db.php";

function create_record($name, $email) {
    global $conn;
    $sql = "INSERT INTO users (name, email) VALUES ('$name', '$email')";
    return mysqli_query($conn, $sql);
}

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];

    if (create_record($name, $email)) {
        echo "<p>User added successfully!</p>";
    } else {
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
}
?>
