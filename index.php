<?PHP
require "db.php";
$sql = "SELECT * FROM contact ";
$result = $conn->query($sql);

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contacts</title>
</head>

<body>
    <h1>my Comtacts</h1>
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
                <td><?= htmlspecialchars($row["name"]) ?> </td>
                <td><?= htmlspecialchars($row["phone"]) ?></td>
                <td><?= htmlspecialchars($row["email"]) ?></td>
                <td><?= htmlspecialchars($row["address"]) ?></td>
                <td>
                    <a href="edit.php?id=<?php echo $row['id']; ?>">Edit</a>
                    <a href="delete.php?id=<?php echo $row['id']; ?>">delete</a>
                </td>
            </tr>
        <?PHP } ?>



    </table>
</body>

</html>