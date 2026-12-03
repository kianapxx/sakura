<?php
require __DIR__.'/config.php';
$u=require_login();
$services=db()->query('SELECT * FROM services ORDER BY category,name')->fetchAll();
$masters=['Марина','Кира','Лея','Женя'];
$msg='';
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_check();
    $sid=(int)($_POST['service_id']??0);
    $master=trim($_POST['master_name']??'');
    $date=$_POST['date']??'';
    $time=$_POST['time']??'';
    $check=db()->prepare('SELECT id FROM services WHERE id=?');
    $check->execute([$sid]);
    if(!$check->fetch()||!in_array($master,$masters,true)||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)||strtotime($date)<strtotime('today')||!preg_match('/^(09|1[0-9]|20):00$/',$time)){
        $err='Проверьте выбранные параметры записи.';
    }else{
        $q=db()->prepare('SELECT id,status FROM appointments WHERE master_name=? AND appointment_date=? AND appointment_time=?');
        $q->execute([$master,$date,$time]);
        $existing=$q->fetch();
        if($existing && $existing['status']!=='Отменена')
            $err='Это время уже занято. Выберите другое.';
        elseif($existing){
            $q=db()->prepare("UPDATE appointments SET user_id=?,service_id=?,status='Ожидает' WHERE id=?");
            $q->execute([$u['id'],$sid,$existing['id']]);
            $msg='Отменённое время снова доступно. Запись успешно создана.';
        }else{
            $q=db()->prepare('INSERT INTO appointments(user_id,service_id,master_name,appointment_date,appointment_time,status) VALUES(?,?,?,?,?,?)');
            $q->execute([$u['id'],$sid,$master,$date,$time,'Ожидает']);
            $msg='Запись успешно создана. Она отображается в личном кабинете.';
        }
    }
}
page_header('Онлайн-запись');
?>
<main>
    <section class="inner-page">
        <h1>Онлайн-запись</h1>
        <div class="demo-panel">
            <h2>Запись к мастеру</h2>
            <form class="demo-form" method="post">
                <input type="hidden" name="csrf" value="<?=e(csrf())?>">
                <label>Услуга<select name="service_id" required><?php foreach($services as $s):?><option value="<?=$s['id']?>"><?=e($s['name'])?> — <?=$s['price']?> ₽</option><?php endforeach;?></select></label>
                <label>Мастер<select name="master_name" required><?php foreach($masters as $m):?><option><?=e($m)?></option><?php endforeach;?></select></label>
                <label>Дата<input type="date" name="date" min="<?=date('Y-m-d')?>" required></label>
                <label>Время<select name="time"><?php for($h=9;$h<=20;$h++):?><option><?=sprintf('%02d:00',$h)?></option><?php endfor;?></select></label>
                <button>Сохранить запись</button>
            </form>
            <?php if($err):?><p role="alert"><?=e($err)?></p><?php endif;?>
            <?php if($msg):?><p class="demo-status"><?=e($msg)?></p><?php endif;?>
        </div>
    </section>
</main>
<?php page_footer();?>