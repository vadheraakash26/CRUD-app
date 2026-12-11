<?PHP
require "db.php";
$id = (int) $_GET['id'];
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $phone = $_POST["phone"];
    $email = $_POST["email"];
    $address = $_POST["address"];
    $sql = "UPDATE contact SET name=:name,phone=:phone,email=:email,address=:address WHERE id=:id";
    $result = $conn->prepare($sql);
    $result->execute([
        ":name" => $name,
        ":phone" => $phone,
        ":email" => $email,
        ":address" => $address,
        ":id" => $id
    ]);
    header("location:index.php");
    exit();
}
$sql = "SELECT * FROM contact WHERE id=:id";
$result = $conn->prepare($sql);
$result->execute([":id" => $id]);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit page</title>
</head>

<body>
    <h1>edit contact</h1>
    <form method="POST">
        <a href="add.php"> ADD CONTACT</a>
        <br><br>
        <table border="1" cellpadding="8">
            <tr>
                <th>name</th>
                <th>phone</th>
                <th>email</th>
                <th>adddress</th>
                <th>actions</th>
            </tr>
            <?PHP foreach ($result as $row) { ?>
                <tr>
                    <td><input type="text" name="name" value="<?= htmlspecialchars($row['name']) ?>"></td>
                    <td><input type="text" name="phone" value="<?= htmlspecialchars($row['phone']) ?>"></td>
                    <td><input type="text" name="email" value="<?= htmlspecialchars($row['email']) ?>"></td>
                    <td><input type="text" name="address" value="<?= htmlspecialchars($row['address']) ?>"></td>
                    <td>
                        <input type="submit" name="update" value="UPDATE">
                    </td>
                </tr>
            <?PHP } ?>
    </form>
</body>

</html>