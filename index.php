<?php
require "connect.php";
if ($_SERVER["REQUEST_METHOD"]==='POST'){
	$title = $_POST["title"];
	$page = $_POST["page"];

	$stmt = $pdo->prepare("INSERT INTO exam_books (title,pages) VALUES (?,?)");
	$stmt->execute( [$title, $page] );
	header("Location:index.php");
	exit();
}
$stmt = $pdo->query('SELECT * FROM exam_books ORDER BY bookID');
$books = $stmt->fetchAll();

?>


<!DOCTYPE html>
<html>
<body>

<h1>Books</h1>
<form method="POST">
  <label for="title">Title:</label><br>
  <input type="text" id="title" name="title">
  <br>
  <label for="page">Pages:</label><br>
  <input type="number" id="page" name="page">
  <input type="submit">
</form>

</body>
</html>
