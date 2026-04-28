<?php
session_start();
$id_user = (int)($_POST['id_user']??0);
$filename = $_POST['filename']??'';
if(empty($filename)){ echo json_encode(['status'=>'error','message'=>'Нет файла корзины']); exit; }
$file = "../json/".$filename.".json";
if(!file_exists($file)){ echo json_encode(['status'=>'error','message'=>'Файл не найден']); exit; }
$cart = json_decode(file_get_contents($file),true);
if(empty($cart)){ echo json_encode(['status'=>'error','message'=>'Корзина пуста']); exit; }
include("../php/connect.php");
$mysqli->begin_transaction();
try {
    foreach($cart as $item){
        $idb = (int)$item['id']; $amt = (int)$item['count']; $price = (int)$item['price'];
        $check = $mysqli->query("SELECT amount FROM books WHERE id=$idb");
        if($check->num_rows==0 || $check->fetch_assoc()['amount']<$amt) throw new Exception("Недостаточно книг «{$item['name']}»");
        $mysqli->query("INSERT INTO orders (id_user, data, status, id_book, amount, price) VALUES ($id_user, NOW(), 0, $idb, $amt, $price)");
        $mysqli->query("UPDATE books SET amount=amount-$amt WHERE id=$idb");
    }
    $mysqli->commit();
    unlink($file);
    echo json_encode(['status'=>'success','message'=>'Заказ оформлен!']);
} catch(Exception $e){
    $mysqli->rollback();
    echo json_encode(['status'=>'error','message'=>$e->getMessage()]);
}
$mysqli->close();
?>