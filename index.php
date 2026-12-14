<?php
    session_start();
?>

<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>メモ帳</title>
</head>
<body>

    <!-- ボタン -->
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

</body>
</html>