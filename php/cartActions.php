<?php
session_start();
$action = $_POST['action'] ?? '';
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$count = isset($_POST['count']) ? max(1, (int)$_POST['count']) : 1;
$tel = preg_replace('/\D/', '', $_POST['tel'] ?? '');

if (empty($tel) && isset($_SESSION['user_id'])) {
    $tel = 'user_' . $_SESSION['user_id'];
}
if (empty($tel)) {
    $tel = 'guest';
}

$file = "../json/" . $tel . ".json";   // ← путь исправлен
$cart = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
if (!is_array($cart)) $cart = [];

switch ($action) {
    case 'remove':
        unset($cart[$id]);
        break;
    case 'update':
        if (isset($cart[$id])) {
            $cart[$id]['count'] = $count;
        }
        break;
    case 'clear':
        $cart = [];
        break;
}

file_put_contents($file, json_encode($cart, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
echo json_encode(['status' => 'success']);