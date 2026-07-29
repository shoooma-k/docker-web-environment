<?php

$users = [];

// データベースに接続
$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s',
    getenv('DB_HOST'),
    getenv('DB_PORT'),
    getenv('DB_NAME')
);

$username = getenv('DB_USER');
$password = getenv('DB_PASSWORD');

try {
    $pdo = new PDO($dsn, $username, $password);

    // user テーブルの中身を取得
    $statement = $pdo->query('select * from user');
    $statement->execute();

    while ($row = $statement->fetch()) {
        // 1行ずつ配列に追加
        $users[] = $row;
    }

    // 切断
    $pdo = null;
} catch (PDOException $e) {
    echo 'データベースに接続できませんでした';
}

// ユーザー情報を出力
foreach ($users as $user) {
    echo '<p>id: ' . $user['id'] . ', name: ' . $user['name'] . '</p>';
}

// メールを送信
$subject = 'テストメールです';
$message = 'Docker Hubはこちら → https://hub.docker.com/';

foreach ($users as $user) {
    $success = mb_send_mail($user['email'], $subject, $message);

    if ($success) {
        echo '<p>' . $user['name'] . 'にメールを送信しました</p>';
    } else {
        echo '<p>メール送信に失敗しました</p>';
    }
}