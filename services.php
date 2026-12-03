<?php require __DIR__.'/config.php'; track_visit('Услуги'); ?>
<!doctype html>
<html lang="ru">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Услуги — SAKURA</title>
  <meta name="description" content="Салон красоты SAKURA: услуги, мастера и онлайн-запись."><link rel="stylesheet" href="style.css">
</head>

<body class="services-body">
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
    <section class="inner-page services-page">
      <h1>Услуги</h1>
      <div class="service-columns">
        <article class="service-card">
          <h2>Стрижки/<br>окрашивания</h2>
          <img src="assets/service-hair-anime.jpg" alt="Окрашивание волос">
          <div class="price"><span>Однотон</span><b>2000</b></div>
          <div class="price tall"><span>Необычное<br>окрашивание</span><b>от 3000</b></div>
          <div class="price"><span>Стрижка</span><b>1500</b></div>
          <a class="button small-button" href="booking.php">Записаться</a>
        </article>
        <article class="service-card">
          <h2>Маникюр</h2>
          <img src="assets/service-manicure-anime.jpg" alt="Маникюр">
          <div class="price"><span>Комби</span><b>1500</b></div>
          <div class="price"><span>С покрытием</span><b>1500</b></div>
          <div class="price"><span>Hard дизайн</span><b>от 2000</b></div>
          <div class="price"><span>Снятие</span><b>300</b></div>
          <a class="button small-button" href="booking.php">Записаться</a>
        </article>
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