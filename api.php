<?php
require __DIR__.'/config.php';
header('Content-Type: application/json; charset=utf-8');
$master=trim($_GET['master']??'');
$time=trim($_GET['time']??'');
$sql='SELECT a.appointment_date,a.appointment_time,a.master_name,a.status,u.name client_name,s.name service_name FROM appointments a JOIN users u ON u.id=a.user_id JOIN services s ON s.id=a.service_id WHERE 1=1';
$p=[];
if($master!==''){
    $sql.=' AND a.master_name=?';
    $p[]=$master;
}
if($time!==''){
    $sql.=' AND substr(a.appointment_time,1,5)=?';
    $p[]=$time;
}
$sql.=' ORDER BY a.appointment_date,a.appointment_time';
$st=db()->prepare($sql);
$st->execute($p);
echo json_encode($st->fetchAll(),JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);