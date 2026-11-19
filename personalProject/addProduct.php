<?php

include("header.php");
include_once('config.php');

if(isset($_POST['submit']))
    {
        $id = $_POST['id'];
        $image = $_POST['image'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $size = $_POST['size'];
        $category = $_POST['category'];
        $condition = $_POST['condition'];


        $sql = "insert into users (id, image, name, price, size, category, condition) values (:id, :image, :price, :size, :category, :condition)";

        $sqlQuery = $conn->prepare($sql);

        $sqlQuery->bindParam(':id', $id);
        $sqlQuery->bindParam(':image', $image);
        $sqlQuery->bindParam(':name', $name);
        $sqlQuery->bindParam(':price', $price);
        $sqlQuery->bindParam(':size', $size);
        $sqlQuery->bindParam(':category', $category);
        $sqlQuery->bindParam(':condition', $condition);

        $sqlQuery->execute();

        echo "data saved succesfully... <br>";
    }
?>

<!-- needs to be edited for how the html code for the product should look like on the site -->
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
<?php include("footer.php");?>