<?php
$conn = new mysqli("localhost","root","","bookstore");
$conn->set_charset('utf8');
if($conn->connect_errno) {
    printf("Ошибка соединения: %s\n", $conn->connect_error);
    $conn->close();
    exit;
}
?>