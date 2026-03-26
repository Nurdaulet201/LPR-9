<?php
include 'inc/cookie.inc.php';
$title = "Мой сайт";
$header = "Добро пожаловать!";
define('PATH_LOG', 'log/path.log');
include 'inc/log.inc.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title><?=$title?></title>
  <meta charset="utf-8" />
  <link rel="stylesheet" type="text/css" href="inc/style.css" />
</head>
<body>
  <div id="header">
    <img src="logo.gif" width="187" height="29" alt="Наш логотип" class="logo" />
    <span class="slogan">обо всём сразу</span>
  </div>

  <div id="content">
    <h1><?= $header?></h1>

    <p>
      <?php
        if($visitCounter == 1){
            echo "Спасибо, что зашли на огонек";
        } else {
            echo "Вы зашли к нам $visitCounter раз<br>";
            echo "Последнее посещение: $lastVisit";
        }
      ?>
    </p>

    <?php
    // Роутинг страниц
    $pageId = isset($_GET['id']) ? $_GET['id'] : 'home';
    switch($pageId){
        case 'contact':
            echo "<h2>Контакты</h2><p>Наши контакты: email@example.com</p>";
            break;
        case 'about':
            echo "<h2>О нас</h2><p>Информация о компании.</p>";
            break;
        case 'info':
            echo "<h2>Информация</h2><p>Дополнительная информация.</p>";
            break;
        case 'gbook':
            echo "<h2>Гостевая книга</h2><p>Оставьте сообщение.</p>";
            break;
        case 'log':
            include 'inc/view-log.inc.php';
            break;
        default:
            echo "<h2>Главная</h2><p>Добро пожаловать на главную страницу.</p>";
    }
    ?>
  </div>

  <div id="nav">
    <h2>Навигация по сайту</h2>
    <ul>
      <li><a href='index.php'>Домой</a></li>
      <li><a href='index.php?id=contact'>Контакты</a></li>
      <li><a href='index.php?id=about'>О нас</a></li>
      <li><a href='index.php?id=info'>Информация</a></li>
      <li><a href='index.php?id=gbook'>Гостевая книга</a></li>
      <li><a href='index.php?id=log'>Журнал посещений</a></li>
    </ul>
  </div>

  <div id="footer">
    &copy; Супер-мега сайт, 2000 &ndash; <?= date('Y')?>
  </div>
</body>
</html>