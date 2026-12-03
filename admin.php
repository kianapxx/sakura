<?php
require __DIR__.'/config.php';
require_admin();
if($_SERVER['REQUEST_METHOD']==='POST'){
    csrf_check();
    $id=(int)($_POST['id']??0);
    $status=$_POST['status']??'';
    if(in_array($status,['Ожидает','Подтверждена','Выполнена','Отменена'],true)){
        $s=db()->prepare('UPDATE appointments SET status=? WHERE id=?');
        $s->execute([$status,$id]);
    }
    go('admin.php');
}
$rows=db()->query('SELECT a.*,u.name client_name,u.phone,s.name service_name FROM appointments a JOIN users u ON u.id=a.user_id JOIN services s ON s.id=a.service_id ORDER BY a.appointment_date DESC,a.appointment_time DESC')->fetchAll();
page_header('Админ-панель');
?>
<main>
    <section class="inner-page">
        <h1>Админ-панель</h1>
        <div class="demo-panel">
            <h2>Статистика посещаемости</h2>
            <?php
            $stats=db()->query("SELECT COUNT(*) views, COUNT(DISTINCT visitor_hash) visitors FROM site_visits")->fetch();
            $today=db()->query("SELECT COUNT(*) FROM site_visits WHERE date(visited_at)=date('now','localtime')")->fetchColumn();
            ?>
            <p>Просмотры страниц: <?= (int)$stats['views'] ?> · Посетители: <?= (int)$stats['visitors'] ?> · Просмотры сегодня: <?= (int)$today ?></p>
            <p class="demo-small">Встроенный счётчик фиксирует открытия страниц сайта; данные хранятся в таблице site_visits.</p>
            <h2>Управление записями</h2>
            <div class="demo-table-wrap">
                <table class="demo-table">
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Время</th>
                            <th>Клиент</th>
                            <th>Телефон</th>
                            <th>Мастер</th>
                            <th>Услуга</th>
                            <th>Статус</th>
                            <th>Изменить</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($rows as $r):?>
                            <tr>
                                <td><?=e($r['appointment_date'])?></td>
                                <td><?=e(substr($r['appointment_time'],0,5))?></td>
                                <td><?=e($r['client_name'])?></td>
                                <td><?=e($r['phone'])?></td>
                                <td><?=e($r['master_name'])?></td>
                                <td><?=e($r['service_name'])?></td>
                                <td><?=e($r['status'])?></td>
                                <td>
                                    <form method="post">
                                        <input type="hidden" name="csrf" value="<?=e(csrf())?>">
                                        <input type="hidden" name="id" value="<?=$r['id']?>">
                                        <select name="status">
                                            <option>Ожидает</option>
                                            <option>Подтверждена</option>
                                            <option>Выполнена</option>
                                            <option>Отменена</option>
                                        </select>
                                        <button>Сохранить</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach;?>
                    </tbody>
                </table>
            </div>
            <p>Всего записей: <?=count($rows)?></p>
            <p><a href="schedule.php">Открыть расписание</a> · <a href="schedule-xml.php">XML / XSLT</a></p>
        </div>
    </section>
</main>
<?php page_footer();?>