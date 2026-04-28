<?php
session_start();
if(!($_SESSION['user_type']??'')=='admin') die("Нет прав");
$id=(int)$_POST['id'];
include "../php/connectDb.php";
$img=$conn->query("SELECT img FROM books WHERE id=$id")->fetch_assoc()['img'];
if($img && file_exists('../images/'.$img)) unlink('../images/'.$img);
$conn->query("DELETE FROM books WHERE id=$id");
$conn->close();
echo '<div class="success">Книга удалена</div>';
?>