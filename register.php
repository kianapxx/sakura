<?php
require __DIR__.'/config.php';
if(user())go('cabinet.php');
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_check();
    $name=trim($_POST['name']??'');
    $email=strtolower(trim($_POST['email']??''));
    $phone=trim($_POST['phone']??'');
    $pass=$_POST['password']??'';
    if(strlen($name)<2||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pass)<8){
        $err='Проверьте имя, email и пароль (не менее 8 символов).';
    }else{
        try{
            $s=db()->prepare('INSERT INTO users(name,email,phone,password_hash,role) VALUES(?,?,?,?,?)');
            $s->execute([$name,$email,$phone,password_hash($pass,PASSWORD_DEFAULT),'client']);
            $_SESSION['uid']=(int)db()->lastInsertId();
            session_regenerate_id(true);
            go('cabinet.php');
        }catch(PDOException $e){
            $err='Этот email уже зарегистрирован.';
        }
    }
}
page_header('Регистрация');
?>
<main>
    <section class="inner-page">
        <h1>Регистрация</h1>
        <div class="demo-panel">
            <form class="demo-form" method="post">
                <input type="hidden" name="csrf" value="<?=e(csrf())?>">
                <label>Имя<input name="name" required minlength="2" value="<?=e($_POST['name']??'')?>"></label>
                <label>Email<input type="email" name="email" required value="<?=e($_POST['email']??'')?>"></label>
                <label>Телефон<input type="tel" name="phone" required value="<?=e($_POST['phone']??'')?>"></label>
                <label>Пароль<input type="password" name="password" required minlength="8"></label>
                <?php if($err):?><p role="alert"><?=e($err)?></p><?php endif;?>
                <button>Создать аккаунт</button>
            </form>
            <p>Уже зарегистрированы? <a href="login.php">Войти</a></p>
        </div>
    </section>
</main>
<?php page_footer();?>