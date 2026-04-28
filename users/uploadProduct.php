<?php
session_start();
if (!(isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin')) {
    die("Нет прав");
}
$name = trim($_POST['name'] ?? '');
$author = trim($_POST['author'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = (int)$_POST['price'];
$amount = (int)$_POST['amount'];
$id_catalog = (int)$_POST['id_catalog'];

if (empty($name) || $price <= 0 || $amount <= 0 || $id_catalog <= 0) {
    die('<div style="color:red;">Заполните все поля корректно</div>');
}

$uploadDir = '../images/';
if (!file_exists($uploadDir)) mkdir($uploadDir, 0777, true);
$imgPath = '';

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($_FILES['image']['type'], $allowed)) {
        die('<div style="color:red;">Допустимы только JPG, PNG, GIF</div>');
    }
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $newName = time() . '_' . uniqid() . '.' . $ext;
    if (move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $newName)) {
        $imgPath = $newName;
    } else {
        die('<div style="color:red;">Ошибка загрузки файла</div>');
    }
} else {
    die('<div style="color:red;">Загрузите изображение</div>');
}

include "../php/connect.php";
$stmt = $mysqli->prepare("INSERT INTO books (name, author, description, price, amount, img, id_catalog) VALUES (?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("sssiisi", $name, $author, $description, $price, $amount, $imgPath, $id_catalog);
if ($stmt->execute()) {
    echo '<div class="success" style="color:green;padding:15px;background:#e6ffe6;border-radius:5px;">Книга успешно добавлена!</div>';
} else {
    echo '<div style="color:red;">Ошибка: ' . $mysqli->error . '</div>';
}
$stmt->close();
$mysqli->close();
?>