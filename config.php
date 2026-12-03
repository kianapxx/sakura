<?php
declare(strict_types=1);
session_name('SAKURA_SESS');
session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax']);
session_start();
date_default_timezone_set('Europe/Moscow');
const DB_FILE = __DIR__ . '/data/sakura.sqlite';
function db(): PDO {
 static $pdo=null; if($pdo) return $pdo;
 if(!extension_loaded('pdo_sqlite')) { http_response_code(500); exit('Для запуска нужен PHP 8.1+ с расширением PDO_SQLite. XAMPP не требуется.'); }
 $pdo=new PDO('sqlite:'.DB_FILE,null,null,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
 $pdo->exec('PRAGMA foreign_keys=ON'); return $pdo;
}
function e($v): string { return htmlspecialchars((string)$v,ENT_QUOTES|ENT_SUBSTITUTE,'UTF-8'); }
function user(): ?array { if(empty($_SESSION['uid'])) return null; $s=db()->prepare('SELECT id,name,email,phone,role FROM users WHERE id=?');$s->execute([$_SESSION['uid']]);$u=$s->fetch();if(!$u)unset($_SESSION['uid']);return $u?:null; }
function require_login(): array { $u=user(); if(!$u){header('Location: login.php');exit;}return $u; }
function require_admin(): array { $u=require_login();if($u['role']!=='admin'){http_response_code(403);exit('Доступ запрещён. Эта страница доступна только администратору.');}return $u; }
function csrf(): string { if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf']; }
function csrf_check(): void { if(!hash_equals(csrf(),(string)($_POST['csrf']??''))){http_response_code(400);exit('Ошибка проверки формы. Обновите страницу.');} }
function go(string $url): never { header('Location: '.$url);exit; }
function track_visit(string $title): void {
 $pdo=db();
 $pdo->exec("CREATE TABLE IF NOT EXISTS site_visits (
   id INTEGER PRIMARY KEY AUTOINCREMENT,
   page TEXT NOT NULL,
   visitor_hash TEXT NOT NULL,
   visited_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
 )");
 $visitor=hash('sha256', session_id());
 $st=$pdo->prepare('INSERT INTO site_visits(page,visitor_hash,visited_at) VALUES(?,?,datetime("now","localtime"))');
 $st->execute([$title,$visitor]);
}
function page_header(string $title): void { $u=user(); track_visit($title); ?>
<!doctype html><html lang="ru"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?=e($title)?> — SAKURA</title><meta name="description" content="Салон красоты SAKURA: услуги, мастера, расписание и онлайн-запись."><link rel="stylesheet" href="style.css"></head><body>
<header class="topbar"><a class="brand" href="index.php">SAKURA</a><div class="address">Салон красоты<br><small>ежедневно, с 9:00 до 22:00</small></div><nav><a href="services.php">услуги</a><a href="masters.php">мастера</a><a href="schedule.php">расписание</a><?php if($u):?><a href="cabinet.php">личный кабинет</a><?php if($u['role']==='admin'):?><a href="admin.php">админ-панель</a><?php endif;?><a href="logout.php">выйти</a><?php else:?><a href="login.php">войти</a><?php endif;?></nav></header>
<?php }
function page_footer(): void { ?><footer class="footer"><div><a class="brand" href="index.php">SAKURA</a><small>Салон красоты<br>Ежедневно, 9:00–22:00</small></div><nav><a href="services.php">услуги</a><a href="masters.php">мастера</a><a href="schedule.php">расписание</a><a href="booking.php">записаться</a></nav></footer></body></html><?php }
