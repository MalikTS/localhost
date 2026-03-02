<?php
    
    if (preg_match('/\.(?:png|jpg|jpeg|gif)$/', $_SERVER["REQUEST_URI"])) {
        return false; // сервер возвращает файлы напрямую.
    } else {
        echo"<p>Добро пожаловать в PHP</p>";
    }

    $today = getdate();
    print_r($today)


    // if (php_sapi_name() == 'cli-server') {
    //     /* Маршрутизация с обычными операциями */
    // }

?>
