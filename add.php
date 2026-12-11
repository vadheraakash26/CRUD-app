<?PHP
require "db.php";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["submit"])) {
    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $address = $_POST["address"];
    $sql = "INSERT INTO contact(name,phone,email,address) VALUES(:name,:phone,:email,:address)";
    $result = $conn->prepare($sql);
    $result->execute([
        ":name" => $name,
        ":phone" => $phone,
        ":email" => $email,
        ":address" => $address
    ]);
    header("location:index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ADD Page</title>
</head>

<body>
    <form action="add.php" method="POST">
        <label for="name">name</label><br>
        <input type="text" name="name"><br><br>
        <label for="phone">phone</label><br>
        <input type="tel" name="phone"><br><br>
        <label for="email">email</label><br>
        <input type="email" name="email"><br><br>
        <label for="address">address</label><br>
        <input type="text" name="address"><br><br>
        <input type="submit" name="submit">
    </form>
</body>

</html>
