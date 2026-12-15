<?php
    session_start();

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

    $stmt = $pdo->prepare("INSERT INTO user_text (user_name, text_data, created_time) VALUES ('" . $_SESSION["GitHubUserName"] . "', '" . $_POST["NotepadTextInput"] ."', NOW() );");
    $resultFunc = $stmt->execute();
    if ($resultFunc) {
        echo "データベースに保存することができました。";
        echo "<a href='index.php'>戻る</a>";
    }
    else {
        echo "データベースに保存することができませんでした。";
    }

?>