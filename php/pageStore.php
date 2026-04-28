<?php
$catSql = "SELECT * FROM catalog ORDER BY id";
$catResult = $conn->query($catSql);
$categories = [];
while($cat = $catResult->fetch_assoc()) $categories[] = $cat;
$products = [];
while($row = $result->fetch_assoc()) $products[] = $row;
?>
<div class="shop-container">
    <h2>Каталог книг</h2>
    <div class="category-buttons">
        <button class="cat-btn active" data-category="all">Все книги</button>
        <?php foreach($categories as $cat): ?>
            <button class="cat-btn" data-category="<?=$cat['id']?>"><?=htmlspecialchars($cat['name'])?></button>
        <?php endforeach; ?>
    </div>
    <div class="wrap" id="products-grid">
        <?php foreach($products as $book):
            $img = (!empty($book['img'])) ? (strpos($book['img'],'images/')===0 ? $book['img'] : 'images/'.$book['img']) : 'images/no-photo.jpg';
        ?>
        <div class="item" 
             data-category="<?=$book['id_catalog']?>" 
             data-price="<?=$book['price']?>"
             data-id="<?=$book['id']?>"
             data-name="<?=htmlspecialchars($book['name'])?>"
             data-author="<?=htmlspecialchars($book['author'])?>"
             data-img="<?=htmlspecialchars($img)?>">
            <img src="<?=htmlspecialchars($img)?>" alt="<?=htmlspecialchars($book['name'])?>">
            <h3><?=htmlspecialchars($book['name'])?></h3>
            <p><?=htmlspecialchars($book['author'])?></p>
            <p style="font-weight:700;color:#e74c3c;"><?=$book['price']?> ₽</p>
            <div class="item-buttons">
                <button class="btn-secondary" onclick="showProductCard(<?=$book['id']?>)">Подробнее</button>
                <button class="btn-primary" onclick="addToCartDirect(this)">В корзину</button>
            </div>
            <?php if(isset($_SESSION['user_type']) && $_SESSION['user_type']==='admin'): ?>
            <div class="admin-btns">
                <button class="btn-edit" onclick="editProduct(<?=$book['id']?>)">Изменить</button>
                <button class="btn-delete" onclick="deleteProduct(<?=$book['id']?>)">Удалить</button>
            </div>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<script>
// Функции для админки (если админ в сессии)
function editProduct(id){ $('main').load('users/editProduct.php',{id:id}); }
function deleteProduct(id){ if(confirm('Удалить книгу?')) $.post('users/deleteProduct.php',{id:id},function(){ location.reload(); }); }
</script>