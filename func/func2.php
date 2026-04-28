<?php
function isEmpty($po, $pop) {
    if (empty($po)){
        echo '<script>alert("Поле '.$pop.' не может быть пустым!");</script>';
        exit;
    }
}
function isRu($rur,$pop){
    if(!preg_match('/[а-яА-Я]/', $rur)) {
        echo '<script>alert("Поле '.$pop.' должно содержать русские буквы!");</script>';
        exit;
    }
}
function isEmail($em){
    if(!filter_var($em, FILTER_VALIDATE_EMAIL)){
        echo '<script>alert("Некорректный Email!");</script>';
        exit;
    }
}
function isPrl($ff, $fi){
    $length = strlen($ff);
    if($length < 8 || $length > 32) {
        echo '<script>alert("Пароль в поле '.$fi.' должен быть от 8 до 32 символов. Сейчас '.$length.' символов.");</script>';
        exit;
    }
    if(!preg_match('/(?=.*\d)/', $ff)) {
        echo '<script>alert("Пароль в поле '.$fi.' должен содержать хотя бы одну цифру");</script>';
        exit;
    }
    if(!preg_match('/[a-zа-яё]/u', $ff)) {
        echo '<script>alert("Пароль в поле '.$fi.' должен содержать хотя бы одну строчную букву");</script>';
        exit;
    }
    if(!preg_match('/[A-Z]/', $ff)) {
        echo '<script>alert("Пароль в поле '.$fi.' должен содержать хотя бы одну заглавную английскую букву");</script>';
        exit;
    }
    $specialChars = '!@#$%^&*()-_=+[{]};:\'",<.>/?\\|';
    if(!strpbrk($ff, $specialChars)) {
        echo '<script>alert("Пароль в поле '.$fi.' должен содержать хотя бы один специальный символ: '.addslashes($specialChars).'");</script>';
        exit;
    }
}
function isPrlMatch($prl1, $prl2) {
    if($prl1 !== $prl2) {
        echo '<script>alert("Пароли не совпадают!");</script>';
        exit;
    }
}
?>