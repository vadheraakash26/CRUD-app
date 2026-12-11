<?PHP
require "db.php";
$id = (int)$_GET['id'];
$sql = "DELETE FROM contact WHERE id=:id";
$result = $conn->prepare($sql);
$result->execute([":id" => $id]);
header("location:index.php");
exit();
