<?php
require __DIR__.'/config.php';
page_header('Расписание');
?>
<main>
    <section class="inner-page">
        <h1>Расписание записей</h1>
        <div class="demo-panel">
            <p class="demo-note">Полный список записей и фильтрация по мастеру и времени (AJAX + jQuery).</p>
            <div class="demo-form" style="grid-template-columns:repeat(auto-fit,minmax(180px,1fr));">
                <label>Мастер<select id="filterMaster"><option value="">Все мастера</option><?php foreach(['Марина','Кира','Лея','Женя'] as $m):?><option><?=e($m)?></option><?php endforeach;?></select></label>
                <label>Время<select id="filterTime"><option value="">Любое время</option><?php for($h=9;$h<=20;$h++):?><option value="<?=sprintf('%02d:00',$h)?>"><?=sprintf('%02d:00',$h)?></option><?php endfor;?></select></label>
            </div>
            <p id="filterState" class="demo-small" aria-live="polite">Загрузка расписания…</p>
            <div class="demo-table-wrap">
                <table class="demo-table">
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Время</th>
                            <th>Клиент</th>
                            <th>Мастер</th>
                            <th>Услуга</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody id="scheduleRows"></tbody>
                </table>
            </div>
            <p><a href="schedule-xml.php">Посмотреть XML/XSLT-представление расписания →</a></p>
        </div>
    </section>
</main>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(function(){
        function load(){
            $('#filterState').text('Обновление…');
            $.getJSON('api.php',{master:$('#filterMaster').val(),time:$('#filterTime').val()}).done(function(rows){
                let html='';
                if(!rows.length)html='<tr><td colspan="6">Нет записей по выбранным параметрам</td></tr>';
                rows.forEach(function(r){
                    const esc=s=>$('<div>').text(s??'').html();
                    html+='<tr><td>'+esc(r.appointment_date)+'</td><td>'+esc(r.appointment_time).slice(0,5)+'</td><td>'+esc(r.client_name)+'</td><td>'+esc(r.master_name)+'</td><td>'+esc(r.service_name)+'</td>
                    <td>'+esc(r.status)+'</td></tr>';
                });
                $('#scheduleRows').html(html);Ы
                $('#filterState').text('Найдено записей: '+rows.length);
            }).fail(function(){
                $('#filterState').text('Не удалось загрузить расписание.');
            });
        }
        $('#filterMaster,#filterTime').on('change',load);
        load();
    });
</script>
<?php page_footer();?>