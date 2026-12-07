<?php
declare(strict_types=1);
session_start();
$config=require __DIR__.'/../config/config.php';
date_default_timezone_set($config['app']['timezone']);
try{$dsn="mysql:host={$config['db']['host']};dbname={$config['db']['name']};charset={$config['db']['charset']}";$pdo=new PDO($dsn,$config['db']['user'],$config['db']['pass'],[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC,PDO::ATTR_EMULATE_PREPARES=>false]);}
catch(Throwable $e){http_response_code(500);exit('Database connection failed. Verify config/config.php and import database.sql');}
function e(?string $s):string{return htmlspecialchars($s??'',ENT_QUOTES,'UTF-8');}
function csrf():string{if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));return $_SESSION['csrf'];}
function verify_csrf():void{if(!hash_equals($_SESSION['csrf']??'',$_POST['csrf']??'')){http_response_code(419);exit('Invalid CSRF token');}}
function user():array{return $_SESSION['user']??[];}
function logged_in():bool{return !empty($_SESSION['user']['id']);}
function require_login():void{if(!logged_in()){header('Location: login.php');exit;}}
function require_role(array $roles):void{require_login();if(!in_array(user()['role'],$roles,true)){http_response_code(403);exit('Access denied');}}
function flash(string $m):void{$_SESSION['flash']=$m;}
function take_flash():string{$m=$_SESSION['flash']??'';unset($_SESSION['flash']);return $m;}
function setting(PDO $pdo,string $key,string $fallback=''):string{$q=$pdo->prepare('SELECT setting_value FROM settings WHERE setting_key=?');$q->execute([$key]);$v=$q->fetchColumn();return $v===false?$fallback:(string)$v;}
function url(string $p=''):string{return rtrim((require __DIR__.'/../config/config.php')['app']['base_url'],'/').'/'.ltrim($p,'/');}
function upload_dir(string $sub=''):string{$c=require __DIR__.'/../config/config.php';$p=$c['media']['root'].'/'.$sub;if(!is_dir($p))mkdir($p,0755,true);return $p;}
