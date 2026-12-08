<?php
    if (empty($_POST['d1']) || empty($_POST['d2'])) {
        echo 'Пустое поле';
        exit;
    }

    if (strtotime($_POST['d1']) === false || strtotime($_POST['d2']) === false) {
        echo 'Не дата';
        exit;
    }
    
    $days = (new DateTime($_POST['d1'])) -> diff(new DateTime($_POST['d2'])) -> days;
    echo $days;