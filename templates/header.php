<?php
if(session_status()===PHP_SESSION_NONE){session_start();}
$pageTitle=$pageTitle??'Лабораторна робота №7';
?>
<!DOCTYPE html>
<html lang="uk"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
<title><?=htmlspecialchars($pageTitle,ENT_QUOTES,'UTF-8')?></title>
<link rel="stylesheet" href="css/style.css"></head><body>
<header class="site-header"><nav class="nav">
<a href="index.php">Анкета (AJAX)</a><a href="jokes.php">Жарти (XHR)</a><a href="characters.php">Таблиця (jQuery)</a><a href="admin.php">Адмінка</a>
</nav></header><main class="container">