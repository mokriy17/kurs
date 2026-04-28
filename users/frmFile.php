<?php
session_start();
if (!(isset($_SESSION['user_type']) && $_SESSION['user_type'] === 'admin')) {
    die("Доступ запрещён");
}
?>
<div class="add-product-container">
    <h2>Добавить книгу</h2>
    <form id="formAddBook" enctype="multipart/form-data">
        <label>Название:</label>
        <input type="text" name="name" required>
        <label>Автор:</label>
        <input type="text" name="author">
        <label>Описание:</label>
        <textarea name="description" rows="5" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:8px;"></textarea>
        <label>Цена (руб.):</label>
        <input type="number" name="price" required min="1">
        <label>Количество:</label>
        <input type="number" name="amount" required min="1">
        <label>Категория:</label>
        <select name="id_catalog" required>
            <option value="">Выберите жанр</option>
            <?php
            include "../php/connect.php";
            $res = $mysqli->query("SELECT * FROM catalog");
            while ($cat = $res->fetch_assoc()) {
                echo '<option value="' . $cat['id'] . '">' . htmlspecialchars($cat['name']) . '</option>';
            }
            $mysqli->close();
            ?>
        </select>
        <label>Обложка (изображение):</label>
        <input type="file" name="image" accept="image/*" required>
        <button type="submit">Добавить книгу</button>
    </form>
    <div id="uploadResult"></div>
</div>

<script>
$('#formAddBook').submit(function (e) {
    e.preventDefault();
    var fd = new FormData(this);
    $.ajax({
        url: 'users/uploadProduct.php',
        type: 'POST',
        data: fd,
        processData: false,
        contentType: false,
        success: function (data) {
            $('#uploadResult').html(data);
            if (data.indexOf('успешно') > -1) setTimeout(function () { location.reload(); }, 1500);
        }
    });
});
</script>