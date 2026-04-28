<?php
session_start();
include "connectDb.php";
if (!isset($_POST['id'])) exit('Книга не найдена');
$id = (int)$_POST['id'];
$stmt = $conn->prepare("SELECT b.*, c.name as cat_name FROM books b JOIN catalog c ON b.id_catalog=c.id WHERE b.id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
if (!$product) { echo "Книга не найдена"; exit; }
$img = (!empty($product['img'])) ? (strpos($product['img'], 'images/') === 0 ? $product['img'] : 'images/' . $product['img']) : 'images/no-photo.jpg';
$description = nl2br(htmlspecialchars($product['description'] ?? 'Описание отсутствует.'));
?>
<div class="product-card-container">
    <h2><?=htmlspecialchars($product['name'])?></h2>
    <div style="display:flex; gap:30px; flex-wrap:wrap; margin-bottom: 25px;">
        <div style="flex:0 0 260px;">
            <img src="<?=htmlspecialchars($img)?>" style="width:100%; border-radius:12px; box-shadow:0 6px 16px rgba(0,0,0,0.1);">
        </div>
        <div style="flex:1; min-width:280px;">
            <p><strong>Автор:</strong> <?=htmlspecialchars($product['author'])?></p>
            <p><strong>Жанр:</strong> <?=htmlspecialchars($product['cat_name'])?></p>
            <p><strong>Цена:</strong> <span style="font-size:1.8rem; color:#e74c3c;"><?=$product['price']?> ₽</span></p>
            <p><strong>В наличии:</strong> <?=$product['amount']?> экз.</p>
            <div style="margin-top:20px; display:flex; gap:12px;">
                <button class="btn-primary" onclick="addToCartFromCard()">🛒 В корзину</button>
                <button class="btn-secondary" onclick="showMainPage()">← Назад в каталог</button>
            </div>
        </div>
    </div>

    <!-- Блок с описанием -->
    <div class="book-description" style="background: #f9f9f9; padding: 20px; border-radius: 10px; margin-top: 20px;">
        <h3 style="color: #1e3c72; margin-bottom: 10px;">Описание</h3>
        <div style="line-height: 1.8; color: #34495e; font-size: 1rem;">
            <?=$description?>
        </div>
    </div>
</div>

<script>
function addToCartFromCard() {
    var tel = localStorage.getItem('userPhone') || 'guest';
    $.post('php/addbask.php', {
        id: <?=$product['id']?>,
        name: '<?=addslashes($product['name'])?>',
        author: '<?=addslashes($product['author'])?>',
        price: <?=$product['price']?>,
        img: '<?=addslashes($img)?>',
        tel: tel
    }, function (resp) {
        try { resp = JSON.parse(resp); } catch (e) {}
        if (resp.status === 'success') alert('Добавлено в корзину');
        else alert('Ошибка: ' + (resp.message || 'Попробуйте позже'));
    });
}
</script>