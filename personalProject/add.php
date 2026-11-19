<?php

include_once('config.php');

if(isset($_POST['submit']))
    {
        $id = $_POST['id'];
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = $_POST['password'];
        $role = $_POST['role'];

        $sql = "insert into users (id, username, email, password, role) values (:id, :username, :email, :password, :role)";

        $sqlQuery = $conn->prepare($sql);

        $sqlQuery->bindParam(':id', $id);
        $sqlQuery->bindParam(':username', $username);
        $sqlQuery->bindParam(':email', $email);
        $sqlQuery->bindParam(':password', $password);
        $sqlQuery->bindParam(':role', $role);

        $sqlQuery->execute();

        echo "data saved succesfully... <br>";
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>add user</title>
</head>
<body>
    <a href="index.php">dashboard</a>
    <form action="add.php" method="POST">
        <input type="number" name="id" placeholder="id"><br>
        <input type="text" name="username" placeholder="username"><br>
        <input type="text" name="email" placeholder="email"><br>
        <input type="text" name="password" placeholder="password"><br>
        <input type="text" name="role" placeholder="role"><br>
        <button type="submit" name="submit">ADD</button>
    </form>
</body>
</html>