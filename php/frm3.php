<?php
header('Content-Type: text/html; charset=utf-8');
if($_SERVER['REQUEST_METHOD']!=='POST') exit;
include("../func/func2.php");
$fio = trim($_POST['fio']??''); $naim = trim($_POST['naim']??'');
$email = trim($_POST['email']??''); $phone = trim($_POST['phone']??'');
$prl = $_POST['prl']??''; $prl2 = $_POST['prl2']??'';
isEmpty($fio,"Фамилия"); isRu($fio,"Фамилия");
isEmpty($naim,"Имя"); isRu($naim,"Имя");
isEmail($email); isEmpty($phone,"Телефон");
isEmpty($prl,"Пароль"); isEmpty($prl2,"Подтверждение пароля");
isPrlMatch($prl,$prl2); isPrl($prl,"Пароль");
include("../php/connect.php");
$stmt = $mysqli->prepare("SELECT id FROM users WHERE email=? OR phone=?");
$stmt->bind_param("ss",$email,$phone); $stmt->execute();
if($stmt->get_result()->num_rows>0){
    echo "<script>alert('Email или телефон уже зарегистрированы');</script>"; exit;
}
$stmt->close();
$hash = password_hash($prl, PASSWORD_DEFAULT);
$stmt = $mysqli->prepare("INSERT INTO users (familia,name,email,phone,password) VALUES (?,?,?,?,?)");
$stmt->bind_param("sssss",$fio,$naim,$email,$phone,$hash);
if($stmt->execute()){
    echo "<script>alert('Регистрация прошла успешно!');</script>";
} else {
    echo "Ошибка: ".$mysqli->error;
}
$stmt->close(); $mysqli->close();
?>