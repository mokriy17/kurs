<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
if(!isset($_POST['login'],$_POST['password'])) exit('<script>alert("Ошибка данных");</script>');
$ul = trim($_POST['login']); $up = trim($_POST['password']);
include "../admin/config.php";
if($ul==$login && $up==$password){
    $_SESSION['user_type']='admin'; $_SESSION['user_login']=$ul;
    exit('<script>
        localStorage.setItem("userType","admin");
        localStorage.setItem("userEmail","'.$ul.'");
        localStorage.setItem("userPhone","admin");
        localStorage.setItem("userId","0");
        location.reload();
    </script>');
}
include("../php/connect.php");
$stmt = $mysqli->prepare("SELECT * FROM users WHERE email=? OR phone=?");
$stmt->bind_param("ss",$ul,$ul); $stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
if($user && password_verify($up,$user['password'])){
    $_SESSION['user_type']='user';
    $_SESSION['user_id']=$user['id'];
    $_SESSION['user_email']=$user['email'];
    $_SESSION['user_name']=$user['name'];
    $_SESSION['user_phone']=$user['phone'];
    $_SESSION['user_familia']=$user['familia'];
    exit('<script>
        localStorage.setItem("userType","user");
        localStorage.setItem("userEmail","'.$user['email'].'");
        localStorage.setItem("userName","'.$user['name'].'");
        localStorage.setItem("userPhone","'.$user['phone'].'");
        localStorage.setItem("userId","'.$user['id'].'");
        location.reload();
    </script>');
}
exit('<script>alert("Неверный логин или пароль");</script>');
?>