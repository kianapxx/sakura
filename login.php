<?php
require __DIR__.'/config.php';
if(user())go('cabinet.php');
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_check();
    $email=trim(strtolower($_POST['email']??''));
    $st=db()->prepare('SELECT id,password_hash FROM users WHERE email=?');
    $st->execute([$email]);
    $row=$st->fetch();
    if($row&&password_verify($_POST['password']??'',$row['password_hash'])){
        session_regenerate_id(true);
        $_SESSION['uid']=$row['id'];
        go('cabinet.php');
    }
    $err='Неверный email или пароль.';
}
page_header('Вход');
?>
<main>
    <section class="inner-page">
        <h1>Вход в личный кабинет</h1>
        <div class="demo-panel">
            <form class="demo-form" method="post">
                <input type="hidden" name="csrf" value="<?=e(csrf())?>">
                <label>Email<input type="email" name="email" required autocomplete="email"></label>
                <label>Пароль<input type="password" name="password" required autocomplete="current-password"></label>
                <?php if($err):?><p role="alert"><?=e($err)?></p><?php endif;?>
                <button type="submit">Войти</button>
            </form>
            <p>Нет аккаунта? <a href="register.php">Зарегистрироваться</a></p>
            <p class="demo-small">Тестовый клиент: client@sakura.ru / client123</p>
        </div>
    </section>
</main>
<?php page_footer(); ?>