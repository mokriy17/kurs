<?php
session_start();
if (!(isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin')) {
    die("Нет прав");
}
include "../php/connectDb.php";
$id = (int)$_GET['id'];
$product = $conn->query("SELECT * FROM books WHERE id = $id")->fetch_assoc();
if (!$product) die("Книга не найдена");
?>
<h2>Редактирование книги</h2>
<form id="formEditBook" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?=$id?>">
    <label>Название:</label>
    <input type="text" name="name" value="<?=htmlspecialchars($product['name'])?>" required>
    <label>Автор:</label>
    <input type="text" name="author" value="<?=htmlspecialchars($product['author'] ?? '')?>">
    <label>Описание:</label>
    <textarea name="description" rows="5"><?=htmlspecialchars($product['description'] ?? '')?></textarea>
    <label>Цена:</label>
    <input type="number" name="price" value="<?=$product['price']?>" required>
    <label>Количество:</label>
    <input type="number" name="amount" value="<?=$product['amount']?>" required>
    <label>Категория:</label>
    <select name="id_catalog" required>
        <?php
        $cats = $conn->query("SELECT * FROM catalog");
        while ($cat = $cats->fetch_assoc()) {
            $sel = ($cat['id'] == $product['id_catalog']) ? ' selected' : '';
            echo '<option value="'.$cat['id'].'"'.$sel.'>'.htmlspecialchars($cat['name']).'</option>';
        }
        ?>
    </select>
    <label>Новая обложка (оставьте пустым, чтобы не менять):</label>
    <input type="file" name="image" accept="image/*">
    <button type="submit">Сохранить изменения</button>
</form>
<div id="editResult"></div>
<script>
$('#formEditBook').submit(function(e){
    e.preventDefault();
    var fd = new FormData(this);
    $.ajax({
        url: 'users/updateProduct.php',
        type: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        success: function(d){
            $('#editResult').html(d);
            if(d.indexOf('успешно')>-1) setTimeout(function(){ location.reload(); }, 1500);
        }
    });
});
</script>