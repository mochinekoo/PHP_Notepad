<?php
    session_start();

    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(64));
    }
?>

<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>メモ帳</title>
</head>
<body>

    <?php
        $config = require __DIR__ . '/env.php';
        try {
            $pdo = new PDO("mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4",$config['db_user'],$config['db_password']);
        } catch (PDOException $e) {
            echo "データベースの接続に失敗しました。機能を利用することができません。";
        }
    ?>

    <!-- ログイン・ログアウト -->
    <div>
        <?php
            if (!isset($_SESSION["GitHubUserName"])) {
                echo '        
                    <form method="post" action="/login_auth.php">
                        <button type="submit" name="GitHubLoginButton">Githubでログイン</button>
                    </form>
                ';
            }
        ?>
        <form method="post" action="/logout.php">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <button type="submit" name="LogoutButton">ログアウト</button>
        </form>
    </div>
    
    <!-- ログイン情報 -->
    <div>
        ログイン状態：
        <?php
            if (!isset($_SESSION['TYPE'])) {
                echo "未ログイン";
            }
            else {
                if (isset($_SESSION["GitHubUserName"])) {
                    echo $_SESSION['GitHubUserName'];
                }
                else {
                    echo "不明なログイン";
                }
            }
        ?>
    </div>

    <!-- メモ一覧 -->
     <div>
        <form method="post" action="/create_notepad.php">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <label>保存したい内容:<input name="NotepadTextInput" type="text"></label>
            <button name="NotepadTextButton">送信</button>
        </form>
        <div>メモ一覧</div>
        <div>
            <?php
                $stmt = $pdo->prepare("SELECT * FROM `user_text` where user_name = :user_name");
                $stmt->execute([':user_name' => $_SESSION['GitHubUserName']]);
                $user_notepad = $stmt->fetchAll();
                if (count($user_notepad) == 0) {
                    echo "保存しているメモはありません。";
                }
                else {
                    echo '<table>
                            <thead>
                                <tr>
                                    <th scope="col">メモの内容</th>
                                    <th scope="col">作成時間</th>
                                </tr>
                            </thead>
                            <tbody>';                    
                    foreach ($user_notepad as $user) {        
                        $text_data = $user["text_data"];
                        $created_time = $user["created_time"];     
                        echo '<tr>';         
                        echo '<th>'. htmlspecialchars($text_data, ENT_QUOTES, 'UTF-8') .'</th>';
                        echo '<th>'. $created_time .'</th>';
                        echo '</tr>';
                    }
                    echo '  </tbody>';
                    echo '</table>';
                }
            ?>
        </div>
     </div>

</body>
</html>