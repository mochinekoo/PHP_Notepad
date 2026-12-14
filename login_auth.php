<?php

session_start();

if (isset($_POST['GitHubLoginButton'])) {
    $config = require __DIR__ . '/env.php';
    $client_id = $config['github_client_id'];
    $redirect_url = 'http://localhost:3000/login_callback.php';
        $params = [
        'client_id' => $client_id,
        'redirect_uri' => $redirect_url,
        'scope' => 'read:user user:email',
        'state' => bin2hex(random_bytes(64))
    ];
    $_SESSION['state'] = $params['state'];
    $url = 'http://github.com/login/oauth/authorize?' . http_build_query($params);
    $_SESSION['TYPE'] = "Github";
    header('Location: ' . $url);
    exit;
}
else {
    echo "未対応のログイン方法です。";
}

?>