<?php
header('Content-Type: text/html; charset=utf-8');
$mysqli = new mysqli("localhost","root","","bookstore");
if($mysqli->connect_errno) {
    echo "<script>alert('Ошибка соединения: ".addslashes($mysqli->connect_error)."');</script>";
    exit;
}
$mysqli->set_charset('utf8');
?>