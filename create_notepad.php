<?php
    session_start();

    if (!isset($_POST['csrf_token'], $_SESSION['csrf_token']) 
        ||!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        echo '不正なリクエストです。';
        echo '<a href="/index.php">戻る</a>';
        exit;
    }

    if (!isset($_SESSION['GitHubUserName'])) {
        header('Location: index.php');
        exit;
    }
    if (!isset($_POST['NotepadTextButton']) || !isset($_POST['NotepadTextInput'])) {
        header('Location: index.php');
        exit;
    }

    $config = require __DIR__ . '/env.php';
    try {
        $pdo = new PDO("mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",$config['db_user'],$config['db_password']);
    } catch (PDOException $e) {
        echo "データベースの接続に失敗しました。機能を利用することができません。";
    }

    $stmt = $pdo->prepare("INSERT INTO user_text (user_name, text_data, created_time) VALUES (':user_name', ':text_data', NOW() );");
    $resultFunc = $stmt->execute([':user_name' => $_SESSION["GitHubUserName"], ':text_data', $_POST["NotepadTextInput"]]);
    if ($resultFunc) {
        echo "データベースに保存することができました。";
        echo "<a href='index.php'>戻る</a>";
    }
    else {
        echo "データベースに保存することができませんでした。";
    }

?>