<?php require __DIR__.'/config.php'; track_visit('Мастера'); ?>
<!doctype html>
<html lang="ru">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Мастера — SAKURA</title>
  <meta name="description" content="Салон красоты SAKURA: услуги, мастера и онлайн-запись."><link rel="stylesheet" href="style.css">
</head>

<body class="masters-body">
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
    <section class="inner-page masters-page">
      <h1 class="left-title">Мастера маникюра</h1>
      <div class="master-row">
        <article>
          <img src="assets/master-marina.jpg" alt="Работа мастера Марины">
          <p>Марина</p>
        </article>
        <article>
          <img src="assets/master-kira.jpg" alt="Работа мастера Киры">
          <p>Кира</p>
        </article>
      </div>

      <h1 class="left-title second-title">Мастера парикмахеры</h1>
      <div class="master-row">
        <article>
          <img src="assets/master-leya.jpg" alt="Работа мастера Леи">
          <p>Лея</p>
        </article>
        <article>
          <img src="assets/master-zhenya.jpg" alt="Работа мастера Жени">
          <p>Женя</p>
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