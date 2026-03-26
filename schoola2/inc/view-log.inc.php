<?php
$logFile = 'log/path.log';
if(file_exists($logFile)){
    $lines = file($logFile, FILE_IGNORE_NEW_LINES);
    echo "<h2>Журнал посещений</h2><ul>";
    foreach($lines as $line){
        list($dt, $page, $ref) = explode('|', $line);
        $formattedDate = date('d-m-Y H:i:s', $dt);
        echo "<li>$formattedDate - $page -> $ref</li>";
    }
    echo "</ul>";
} else {
    echo "<p>Файл журнала ещё не создан.</p>";
}
?>