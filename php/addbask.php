<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Некорректный запрос']);
    exit;
}

$id = (int)$_POST['id'];
$name = $_POST['name'] ?? '';
$author = $_POST['author'] ?? '';
$price = (int)$_POST['price'];
$img = $_POST['img'] ?? '';
$tel = preg_replace('/\D/', '', $_POST['tel'] ?? '');

// Если телефон не передан, использовать ID авторизованного пользователя
if (empty($tel) && isset($_SESSION['user_id'])) {
    $tel = 'user_' . $_SESSION['user_id'];
}
// Если всё ещё пусто, создаём временную корзину для гостя
if (empty($tel)) {
    $tel = 'guest';
}

$file = "../json/" . $tel . ".json";
$cart = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
if (!is_array($cart)) {
    $cart = [];
}

$cart[$id] = [
    'id'     => $id,
    'name'   => $name,
    'author' => $author,
    'price'  => $price,
    'img'    => $img,
    'count'  => 1
];

file_put_contents($file, json_encode($cart, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo json_encode(['status' => 'success']);