<?php
session_start();
if (!(isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin')) {
    die("Нет прав");
}
include "../php/connectDb.php";
$id = (int)$_POST['id'];
$name = trim($_POST['name']);
$author = trim($_POST['author'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = (int)$_POST['price'];
$amount = (int)$_POST['amount'];
$id_catalog = (int)$_POST['id_catalog'];

if ($id <= 0 || empty($name) || $price <= 0 || $amount <= 0 || $id_catalog <= 0) {
    die('<div style="color:red;">Заполните все поля корректно</div>');
}

// Получаем текущую картинку
$stmt = $conn->prepare("SELECT img FROM books WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$old = $stmt->get_result()->fetch_assoc();
$imgPath = $old['img'] ?? '';
$stmt->close();

if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK && $_FILES['image']['size'] > 0) {
    $allowed = ['image/jpeg', 'image/png', 'image/gif'];
    if (!in_array($_FILES['image']['type'], $allowed)) {
        die('<div style="color:red;">Недопустимый формат</div>');
    }
    $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
    $newName = time() . '_' . uniqid() . '.' . $ext;
    if (move_uploaded_file($_FILES['image']['tmp_name'], '../images/' . $newName)) {
        // Удаляем старую
        if (!empty($imgPath) && file_exists('../images/' . $imgPath)) {
            unlink('../images/' . $imgPath);
        }
        $imgPath = $newName;
    }
}

$stmt = $conn->prepare("UPDATE books SET name=?, author=?, description=?, price=?, amount=?, img=?, id_catalog=? WHERE id=?");
$stmt->bind_param("sssiisii", $name, $author, $description, $price, $amount, $imgPath, $id_catalog, $id);
if ($stmt->execute()) {
    echo '<div class="success" style="color:green;padding:15px;background:#e6ffe6;border-radius:5px;">Книга успешно обновлена!</div>';
} else {
    echo '<div style="color:red;">Ошибка: ' . $conn->error . '</div>';
}
$stmt->close();
$conn->close();
?>