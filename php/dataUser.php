<?php
session_start();
header('Content-Type: text/html; charset=utf-8');

if (!isset($_SESSION['user_id'])) {
    die('<p style="color:red;">Доступ запрещён. Пожалуйста, <a href="#" onclick="location.reload()">авторизуйтесь</a>.</p>');
}

include "connect.php";
$userId = (int)$_SESSION['user_id'];

// Получаем данные пользователя
$stmt = $mysqli->prepare("SELECT familia, name, email, phone FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Получаем заказы пользователя (группируем по дате, выводим каждую позицию)
$ordersSql = "
    SELECT o.data, o.status, b.name AS book_name, b.author, o.amount, o.price
    FROM orders o
    JOIN books b ON o.id_book = b.id
    WHERE o.id_user = ?
    ORDER BY o.data DESC, o.id DESC
";
$stmt = $mysqli->prepare($ordersSql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$orderItems = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Группируем позиции по дате (можно выводить как отдельные группы)
$groupedOrders = [];
foreach ($orderItems as $item) {
    $date = $item['data'];
    if (!isset($groupedOrders[$date])) {
        $groupedOrders[$date] = [
            'date' => $date,
            'status' => $item['status'],
            'items' => []
        ];
    }
    $groupedOrders[$date]['items'][] = $item;
}

$mysqli->close();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/css.css">
</head>
<body>
<h2>Личный кабинет</h2>

<div class="dataUs-container">
    <h3>Мои данные</h3>
    <p><strong>Фамилия:</strong> <?=htmlspecialchars($user['familia'] ?? '')?></p>
    <p><strong>Имя:</strong> <?=htmlspecialchars($user['name'] ?? '')?></p>
    <p><strong>Email:</strong> <?=htmlspecialchars($user['email'] ?? '')?></p>
    <p><strong>Телефон:</strong> <?=htmlspecialchars($user['phone'] ?? '')?></p>
    <p><a href="#" onclick="$('main').load('php/newprlUsersait.php'); return false;">Сменить пароль</a></p>
</div>

<div class="orders-container" style="margin-top: 30px;">
    <h3>Мои заказы</h3>
    <?php if (empty($groupedOrders)): ?>
        <p>У вас пока нет оформленных заказов.</p>
    <?php else: ?>
        <?php foreach ($groupedOrders as $order): ?>
            <div class="order-block" style="background:#fff; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.06); margin-bottom:20px; overflow:hidden;">
                <div class="order-header" style="background:#1e3c72; color:#fff; padding:12px 20px; display:flex; justify-content:space-between; align-items:center;">
                    <span><strong>Заказ от <?=date('d.m.Y H:i', strtotime($order['date']))?></strong></span>
                    <span style="font-weight:600; color:#f1c40f;">
                        <?= $order['status'] == 0 ? 'В обработке' : ($order['status'] == 1 ? 'Выполнен' : 'Отменён') ?>
                    </span>
                </div>
                <table class="cart-table" style="margin:0;">
                    <thead>
                        <tr>
                            <th>Книга</th>
                            <th>Автор</th>
                            <th>Цена</th>
                            <th>Кол-во</th>
                            <th>Сумма</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $orderTotal = 0; ?>
                        <?php foreach ($order['items'] as $item): 
                            $sum = $item['price'] * $item['amount'];
                            $orderTotal += $sum;
                        ?>
                        <tr>
                            <td><?=htmlspecialchars($item['book_name'])?></td>
                            <td><?=htmlspecialchars($item['author'])?></td>
                            <td><?=$item['price']?> ₽</td>
                            <td><?=$item['amount']?></td>
                            <td><strong><?=$sum?> ₽</strong></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div style="text-align:right; padding:15px 20px; font-weight:700; font-size:1.2rem; color:#e74c3c;">
                    Итого: <?=$orderTotal?> ₽
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>