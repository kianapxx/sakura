<?php require __DIR__.'/config.php'; track_visit('Главная'); ?>
<!doctype html>
<html lang="ru">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Главная — SAKURA</title>
  <meta name="description" content="Салон красоты SAKURA: услуги, мастера и онлайн-запись."><link rel="stylesheet" href="style.css">
</head>

<body>
  <header class="topbar">
    <a class="brand" href="index.php">SAKURA</a>
    <div class="address">Салон красоты<br><small>пн-вс, с 9:00 до 22:00</small></div>
    <nav>
      <a href="services.php">услуги</a>
      <a href="masters.php">мастера</a>
      <a href="schedule.php">расписание</a>
      <a href="login.php">личный кабинет</a>
    </nav>
  </header>

  <main>
    <section class="home-hero">
      <div class="intro">
        <div class="hero-logo">SAKURA</div>
        <div class="tagline">Салон красоты</div>
        <p>Время для вашего<br>цветения</p>
      </div>
      <img class="hero-bg" src="assets/изображение 1.png" alt="Цветущая сакура">
      <img class="branch" src="assets/изображение-Photoroom 1.png" alt="">
      <a class="button hero-button" href="booking.php">Записаться</a>
      <div class="kanji">桜</div>
    </section>

    <section class="works">
      <h1>Наши работы</h1>
      <div class="work-grid">
        <img class="hair-pink" src="assets/изображение 2.png" alt="Розовое окрашивание">
        <img class="hair-blonde" src="assets/изображение 3.png" alt="Светлое окрашивание">
        <a class="button category hair-category" href="booking.php">Окрашивания</a>
        <img class="nail-one" src="assets/изображение 5.png" alt="Маникюр">
        <img class="nail-two" src="assets/изображение 6.png" alt="Дизайн ногтей">
        <a class="button category nail-category" href="booking.php">Маникюр</a>
      </div>
    </section>

    <section class="promo">
      <h1>Акции</h1>
      <div class="promo-row">
        <img src="assets/изображение 7.png" alt="Иллюстрация">
        <p>Первое посещение скидка 15%</p>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div>
      <a class="brand" href="index.php">SAKURA</a>
      <small>Салон красоты<br>пн-вс, с 9:00 до 22:00</small>
    </div>
    <nav>
      <a href="services.php">услуги</a>
      <a href="masters.php">мастера</a>
      <a href="schedule.php">расписание</a>
      <a href="cabinet.php">личный кабинет</a>
    </nav>
  </footer>
  

</body>

</html>