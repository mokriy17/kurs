<?php
include "connect.php";
echo '<style>.users-container{max-width:1200px;margin:20px auto;padding:20px;background:rgba(255,255,255,0.95);border-radius:10px;box-shadow:0 4px 15px rgba(0,0,0,0.2);}.users-table{width:100%;border-collapse:collapse;}.users-table th,.users-table td{padding:12px;border-bottom:1px solid #ddd;}.users-table th{background:#520f0f;color:#fff;}</style>';
$sql = "SELECT * FROM users ORDER BY id";
if($result = $mysqli->query($sql)){
    echo '<div class="users-container"><h2>Пользователи</h2><table class="users-table"><tr><th>ID</th><th>Фамилия</th><th>Имя</th><th>Email</th><th>Телефон</th><th>Хэш пароля</th></tr>';
    while($row = $result->fetch_assoc()){
        echo '<tr><td>'.$row['id'].'</td><td>'.htmlspecialchars($row['familia']).'</td><td>'.htmlspecialchars($row['name']).'</td><td>'.htmlspecialchars($row['email']).'</td><td>'.htmlspecialchars($row['phone']).'</td><td><span class="password-hash">'.htmlspecialchars(substr($row['password'],0,50)).'...</span></td></tr>';
    }
    echo '</table></div>';
    $result->free();
}
$mysqli->close();
?>