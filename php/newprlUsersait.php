<?php
session_start();
if(!isset($_SESSION['user_id'])) {
    echo '<script>alert("Войдите в аккаунт"); location.href="index.php";</script>';
    exit;
}
?>
<!DOCTYPE html><html><head><meta charset="UTF-8"><link rel="stylesheet" href="../css/css.css"></head><body>
<div id="form_user">
<form method="POST" action="php/newprlUser.php">
    <h2>Сменить пароль</h2>
    <input type="hidden" name="userid" value="<?=(int)$_SESSION['user_id']?>">
    <label>Текущий пароль</label><input type="password" name="current_password" required><br>
    <label>Новый пароль (мин. 8 символов)</label><input type="password" name="new_password" required><br>
    <label>Подтвердите новый пароль</label><input type="password" name="confirm_password" required><br>
    <button type="submit">Сменить</button>
</form>
</div>
</body></html>