<?php
include "connectDb.php";
$sql = "SELECT books.*, catalog.name as cat_name FROM books JOIN catalog ON books.id_catalog = catalog.id ORDER BY books.id";
$result = $conn->query($sql);
if(!$result) { echo "Ошибка загрузки каталога"; exit; }
include "pageStore.php";
$conn->close();
?>