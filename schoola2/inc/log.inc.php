<?php
$dt = time();
$page = $_SERVER['REQUEST_URI'];
$ref = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'Прямой заход';
$path = $dt . '|' . $page . '|' . $ref . "\n";
$logFile = 'log/path.log';
if(!file_exists('log')){
    mkdir('log', 0777, true);
}
file_put_contents($logFile, $path, FILE_APPEND);
?>