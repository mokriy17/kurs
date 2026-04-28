<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Книжный магазин Bookstore</title>
<link rel="stylesheet" href="css/css.css">
<script src="js/jquery-4.0.0.js"></script>
<script src="js/jquery.maskedinput.min.js"></script>
<script>
// Глобальные переменные и функции
$(function(){
    checkAuth();
    $(document).on('keypress','#searchInput',function(e){ if(e.which==13){ e.preventDefault(); performSearch(); } });
});

function checkAuth(){
    let type = localStorage.getItem("userType");
    let email = localStorage.getItem("userEmail") || '';
    let name = localStorage.getItem("userName") || '';
    let phone = localStorage.getItem("userPhone") || '';
    let uid = localStorage.getItem("userId") || '0';
    if(type === 'admin'){
        showAdminHeader(email);
    } else if(type === 'user'){
        showUserHeader(email, name, phone, uid);
    } else {
        showGuestHeader();
    }
}

function headerControls(){
    return `<input type="text" id="searchInput" placeholder="Поиск по названию...">
            <button onclick="performSearch()" style="background:#f39c12;color:#fff;padding:6px 14px;border-radius:20px;">🔍</button>
            <div class="sort-controls">
                <button onclick="sortProducts('asc')">↑</button>
                <button onclick="sortProducts('desc')">↓</button>
            </div>`;
}

function showGuestHeader(){
    $('header').html(`<nav class="flex">
        <span class="ty" style="font-weight:700;font-size:1.2rem;">📚 Bookstore</span>
        <a class="ty" href="#" onclick="showMainPage();return false;">Главная</a>
        <a class="ty" href="#" onclick="showBasket();return false;">Корзина</a>
        ${headerControls()}
        <a class="ty" href="#" onclick="$('main').html($('#registr').html());return false;">Регистрация</a>
        <a class="ty" href="#" onclick="$('main').html($('#avtor').html());return false;">Вход</a>
    </nav>`);
    showMainPage();
}

function showUserHeader(email, name, phone, uid){
    $('header').html(`<nav class="flex">
        <span class="ty" style="font-weight:700;font-size:1.2rem;">📚 Bookstore</span>
        <a class="ty" href="#" onclick="showMainPage();return false;">Главная</a>
        <a class="ty" href="#" onclick="showBasket();return false;">Корзина</a>
        ${headerControls()}
        <a class="ty" href="#" onclick="$('main').load('php/dataUser.php');return false;">Мой кабинет</a>
        <span class="ty" style="color:#f1c40f;">${email}</span>
        <a class="ty" href="#" onclick="logout();return false;">Выход</a>
    </nav>`);
    // Сохраняем телефон и ID в localStorage для быстрого доступа
    localStorage.setItem("userPhone", phone);
    localStorage.setItem("userId", uid);
    showMainPage();
}

function showAdminHeader(email){
    $('header').html(`<nav class="flex">
        <span class="ty" style="font-weight:700;font-size:1.2rem;">⚙️ Bookstore (админ)</span>
        <a class="ty" href="#" onclick="showMainPage();return false;">Главная</a>
        <a class="ty" href="#" onclick="showBasket();return false;">Корзина</a>
        ${headerControls()}
        <a class="ty" href="#" onclick="showUsers();return false;">Пользователи</a>
        <a class="ty" href="#" onclick="showAddBook();return false;">Добавить книгу</a>
        <span class="ty" style="color:#f1c40f;">${email}</span>
        <a class="ty" href="#" onclick="logout();return false;">Выход</a>
    </nav>`);
    localStorage.setItem("userPhone", "admin");
    localStorage.setItem("userId", "0");
    showMainPage();
}

function showMainPage(){
    $('main').load('php/selStore.php', function(){
        initFilters();
        window.scrollTo(0,0);
    });
}

function showBasket(){
    $('main').load('php/basket.php', function(){
        window.scrollTo(0,0);
    });
}

function showUsers(){
    $('main').load('./php/vivod.php');
}

function showAddBook(){
    $('main').load('./users/frmFile.php');
}

function logout(){
    localStorage.clear();
    $.get('./php/logout.php', function(){
        location.reload();
    });
}

function performSearch(){
    let val = $('#searchInput').val().trim();
    if(!val){
        showMainPage();
        return;
    }
    $('main').load('php/selSeek.php', {naim:val}, function(){
        initFilters();
    });
}

function initFilters(){
    $(document).off('click','.cat-btn').on('click','.cat-btn',function(){
        $('.cat-btn').removeClass('active');
        $(this).addClass('active');
        let cat = $(this).data('category');
        $('.item').each(function(){
            $(this).toggle(cat==='all' || $(this).data('category')==cat);
        });
    });
}

function sortProducts(order){
    let items = $('#products-grid .item').get();
    items.sort(function(a,b){
        let pa = parseFloat($(a).data('price'))||0,
            pb = parseFloat($(b).data('price'))||0;
        return order==='asc' ? pa-pb : pb-pa;
    });
    // Удаляем старые элементы перед вставкой, чтобы избежать дублирования
    $('#products-grid').empty().append(items);
}

// Глобальная функция показа карточки книги
function showProductCard(id){
    $('main').load('php/card.php', {id:id}, function(){
        window.scrollTo(0,0);
    });
}

// Глобальная функция добавления в корзину (вызывается из каталога)
function addToCartDirect(btn){
    let item = $(btn).closest('.item');
    let id = item.data('id');
    let name = item.data('name');
    let price = item.data('price');
    let img = item.data('img');
    let author = item.data('author') || '';
    let tel = localStorage.getItem('userPhone') || 'guest';
    $.post('php/addbask.php', {
        id: id,
        name: name,
        price: price,
        img: img,
        author: author,
        tel: tel
    }, function(resp){
        try { resp = JSON.parse(resp); } catch(e){
            alert('Ошибка сервера');
            return;
        }
        if(resp.status === 'success'){
            alert('Книга добавлена в корзину');
        } else {
            alert('Ошибка: ' + (resp.message || 'неизвестная ошибка'));
        }
    });
}
</script>
</head>
<body>
<header></header>
<main></main>

<!-- Скрытые формы (используются для регистрации/входа) -->
<div id="registr" class="hid">
    <form method="post" id="form_user" style="max-width:500px; margin:20px auto;">
        <h2>Регистрация</h2>
        <script>$(function(){$('.mask-phone').mask('+7 (999) 999-99-99');});</script>
        <label>Фамилия</label>
        <input type="text" class="rus" name="fio" required>
        <label>Имя</label>
        <input type="text" class="rus" name="naim" required>
        <label>Email</label>
        <input type="text" class="email" name="email" required>
        <label>Телефон</label>
        <input type="text" class="mask-phone" name="phone" required>
        <label>Пароль</label>
        <input type="password" class="prl" name="prl" required>
        <label>Подтверждение пароля</label>
        <input type="password" name="prl2" required>
        <div>
            <button type="submit">Зарегистрироваться</button>
            <button type="reset">Очистить</button>
        </div>
    </form>
    <div id="result_form_reg"></div>
    <script>
    $('#form_user').on('submit', function(e){
        e.preventDefault();
        $.post('./php/frm3.php', $(this).serialize(), function(d){
            $('#result_form_reg').html(d);
            if(d.indexOf('успешно')>0) setTimeout(function(){ location.reload(); }, 1500);
        });
    });
    </script>
</div>

<div id="avtor" class="hid">
    <form method="post" id="form_login" style="max-width:500px; margin:20px auto;">
        <h2>Вход</h2>
        <label>Логин (email или телефон)</label>
        <input type="text" name="login" required>
        <label>Пароль</label>
        <input type="password" name="password" required>
        <button type="submit">Войти</button>
    </form>
    <div id="result_form_auth"></div>
    <script>
    $('#form_login').on('submit', function(e){
        e.preventDefault();
        $.post('./php/avtr.php', $(this).serialize(), function(d){
            $('#result_form_auth').html(d);
        });
    });
    </script>
</div>

<footer>
    <p>© 2026 Книжный магазин Bookstore</p>
</footer>
</body>
</html>