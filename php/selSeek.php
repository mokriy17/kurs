<?php
include "connectDb.php";
if(!isset($_POST['naim'])) exit('<script>alert("Ошибка передачи данных");</script>');
$naim = '%' . $conn->real_escape_string($_POST['naim']) . '%';
$sql = "SELECT books.*, catalog.name as cat_name FROM books JOIN catalog ON books.id_catalog=catalog.id WHERE books.name LIKE '$naim' ORDER BY books.id";
if($result = $conn->query($sql)) include "pageStore.php";
else echo "Ошибка: ".$conn->error;
$conn->close();
?>