<?php
require __DIR__.'/config.php';
$u=require_login();
$s=db()->prepare('SELECT a.*,s.name service_name,s.price FROM appointments a JOIN services s ON s.id=a.service_id WHERE a.user_id=? ORDER BY a.appointment_date DESC,a.appointment_time DESC');
$s->execute([$u['id']]);
$rows=$s->fetchAll();
page_header('Личный кабинет');
?>
<main>
    <section class="inner-page">
        <h1>Личный кабинет</h1>
        <div class="demo-panel">
            <h2>Здравствуйте, <?=e($u['name'])?>!</h2>
            <p>Email: <?=e($u['email'])?> · Телефон: <?=e($u['phone'])?></p>
            <h3>Мои записи</h3>
            <?php if($rows):?>
                <div class="demo-table-wrap">
                    <table class="demo-table">
                        <thead>
                            <tr>
                                <th>Дата</th>
                                <th>Время</th>
                                <th>Услуга</th>
                                <th>Мастер</th>
                                <th>Стоимость</th>
                                <th>Статус</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($rows as $r):?>
                                <tr>
                                    <td><?=e($r['appointment_date'])?></td>
                                    <td><?=e(substr($r['appointment_time'],0,5))?></td>
                                    <td><?=e($r['service_name'])?></td>
                                    <td><?=e($r['master_name'])?></td>
                                    <td><?=e($r['price'])?> ₽</td>
                                    <td><?=e($r['status'])?></td>
                                </tr>
                            <?php endforeach;?>
                        </tbody>
                    </table>
                </div>
            <?php else:?>
                <p>У вас пока нет записей.</p>
            <?php endif;?>
            <p><a class="demo-btn" href="booking.php">Записаться онлайн</a></p>
            <?php if($u['role']==='admin'):?>
                <p><a href="admin.php">Перейти в админ-панель →</a></p>
            <?php endif;?>
        </div>
    </section>
</main>
<?php page_footer();?>