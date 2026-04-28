<?php
session_start();
if(!isset($_SESSION['user_id'])) { header("Location: index.php"); exit; }
include("../func/func2.php");
$userid = (int)$_POST['userid'];
$current = $_POST['current_password']; $new = $_POST['new_password']; $confirm = $_POST['confirm_password'];
if(!$current||!$new||!$confirm){ $_SESSION['error']='Заполните все поля'; header("Location: ../newprlUsersait.php"); exit; }
isPrl($current,'Текущий пароль'); isPrl($new,'Новый пароль'); isPrlMatch($new,$confirm);
include("../php/connect.php");
$stmt=$mysqli->prepare("SELECT password FROM users WHERE id=?");
$stmt->bind_param("i",$userid); $stmt->execute();
$row=$stmt->get_result()->fetch_assoc();
if(!$row||!password_verify($current,$row['password'])){ $_SESSION['error']='Неверный текущий пароль'; header("Location: ../newprlUsersait.php"); exit; }
$hash=password_hash($new,PASSWORD_DEFAULT);
$upd=$mysqli->prepare("UPDATE users SET password=? WHERE id=?");
$upd->bind_param("si",$hash,$userid); $upd->execute();
$_SESSION['success']='Пароль изменён!';
header("Location: ../index.php");
?>