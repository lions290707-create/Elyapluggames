<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты | ElyaPlugGames</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="container">
        <div class="logo">
			<img src="images/logo.png" alt="ElyaPlugGames">
			<h1>ElyaPlugGames<h1>
		</div>

        <nav>
            <ul>
                <li><a href="index.html">Главная</a></li>
                <li><a href="about.html">О клубе</a></li>
                <li><a href="prices.html">Цены</a></li>
                <li><a href="gallery.html">Галерея</a></li>
                <li><a href="contacts.html">Контакты</a></li>
            </ul>
        </nav>
    </div>
</header>

<section class="page">
    <div class="container">

        <h2>Контакты</h2>

        <p><strong>Адрес:</strong> г. Лос-Анджелес, ул. ГроуСтрит, 322</p>
        <p><strong>Телефон:</strong> +7 (964) 787-23-74</p>
        <p><strong>Email:</strong> lexal290707@gmail.com</p>
        <p><strong>Режим работы:</strong> Круглосуточно</p>

    </div>
</section>

<footer>
    <div class="container">
        <p>© 2026 ElyaPlugGames</p>
    </div>
</footer>

</body>
</html>
<!DOCTYPE html>
<html lang="ru">
<head>
<meta charset="UTF-8">
<title>Контакты</title>
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
<h1>ElyaPlugGames</h1>
</header>
<section class="page">
<h2>Обратная связь</h2>
<form action="php/save.php" method="POST">
<input type="text" name="name" placeholder="Ваше имя" required>
<input type="text" name="phone" placeholder="Телефон" required>
<input type="email" name="email" placeholder="Email" required>
<textarea name="message" placeholder="Сообщение"></textarea>
<button type="submit">
Отправить
</button>
</form>
</section>
</body>
</html>
