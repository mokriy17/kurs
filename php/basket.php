<?php
session_start();
$rawPhone = $_SESSION['user_phone'] ?? $_SESSION['guest_phone'] ?? '';
$clean = preg_replace('/\D/', '', $rawPhone);
if (empty($clean) && isset($_SESSION['user_id'])) {
    $clean = 'user_' . $_SESSION['user_id'];
}
if (empty($clean)) {
    $clean = 'guest';
}

$cart = [];
$totalSum = 0;
$file = "../json/" . $clean . ".json";   // ← путь исправлен
if (file_exists($file)) {
    $cart = json_decode(file_get_contents($file), true) ?? [];
}
?>
<div class="cart-container">
<h2>Корзина</h2>
<?php if (empty($cart)): ?>
    <p>Корзина пуста. <a href="#" onclick="showMainPage();return false;">Перейти к выбору книг</a></p>
<?php else: ?>
    <table class="cart-table">
        <tr><th>Обложка</th><th>Книга</th><th>Цена</th><th>Кол-во</th><th>Сумма</th><th></th></tr>
        <?php foreach ($cart as $id => $item):
            $sub = (int)$item['price'] * (int)$item['count'];
            $totalSum += $sub;
        ?>
        <tr>
            <td><img src="<?=htmlspecialchars($item['img'])?>" class="cart-image" onerror="this.src='images/no-photo.jpg'"></td>
            <td>
                <b><?=htmlspecialchars($item['name'])?></b>
                <?php if (!empty($item['author'])): ?>
                    <br><small><?=htmlspecialchars($item['author'])?></small>
                <?php endif; ?>
            </td>
            <td><?=$item['price']?> ₽</td>
            <td>
                <input type="number" value="<?=$item['count']?>" min="1" style="width:60px"
                       onchange="updateQuantity(<?=$id?>, this.value)">
            </td>
            <td><strong><?=$sub?> ₽</strong></td>
            <td><button onclick="removeItem(<?=$id?>)">✕</button></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <div class="total-summary">Итого: <span><?=$totalSum?> ₽</span></div>
    <div class="cart-actions">
        <button class="btn-clear" onclick="clearCart()">Очистить всё</button>
        <div>
            <button class="btn-secondary" onclick="showMainPage()">Продолжить покупки</button>
            <button class="btn-order" onclick="checkout()">Оформить заказ</button>
        </div>
    </div>
<?php endif; ?>
</div>

<script>
var CART_USER = "<?=$clean?>";

function updateQuantity(id, cnt) {
    if (cnt < 1) cnt = 1;
    $.post('php/cartActions.php', {
        action: 'update',
        id: id,
        count: cnt,
        tel: CART_USER
    }, function () {
        showBasket();   // глобальная функция перезагрузки корзины
    });
}

function removeItem(id) {
    $.post('php/cartActions.php', {
        action: 'remove',
        id: id,
        tel: CART_USER
    }, function () {
        showBasket();
    });
}

function clearCart() {
    if (!confirm('Очистить корзину?')) return;
    $.post('php/cartActions.php', {
        action: 'clear',
        tel: CART_USER
    }, function () {
        showBasket();
    });
}

function checkout() {
    if (!confirm('Подтвердите заказ')) return;
    $.post('users/order.php', {
        id_user: <?=(int)($_SESSION['user_id']??0)?>,
        filename: CART_USER
    }, function (resp) {
        try { resp = JSON.parse(resp); } catch (e) {}
        if (resp.status === 'success') {
            alert(resp.message);
            showMainPage();
        } else {
            alert('Ошибка: ' + (resp.message || 'Неизвестная ошибка'));
        }
    });
}
</script>