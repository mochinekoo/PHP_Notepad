<?php
    session_start();

    if (!isset($_POST['csrf_token'], $_SESSION['csrf_token']) 
        ||!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo '不正なリクエストです。';
        echo '<a href="/index.php">戻る</a>';
        exit;
    }

    session_destroy();
    header('Location: index.php');
    exit;
?>