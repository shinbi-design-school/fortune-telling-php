<?php
declare(strict_types=1);

$dir = __DIR__ . '/messages';

$files = glob($dir . '/*.php');
if (!$files) {
    http_response_code(500);
    echo "占いファイルが見つかりません: {$dir}";
    exit;
}

$selected = $files[array_rand($files)];

require $selected;

// 期待する関数（名前空間込み）
$fn = 'getMessage';
if (!function_exists($fn)) {
    http_response_code(500);
    die("選ばれたファイルに {$fn}() が定義されていません: " . basename($selected));
}

$results = ['大吉', '吉', '中吉', '小吉', '凶', '大凶'];
$result = $results[array_rand($results)];
$message = $fn($result);

// 表示
header('Content-Type: text/html; charset=UTF-8');
?>
<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <title>占い</title>
</head>
<body>
  <h1>今日の占い</h1>
  <p>選ばれたファイル: <?= htmlspecialchars(basename($selected), ENT_QUOTES, 'UTF-8') ?></p>
  <p>結果: <?= $result ?>
  <p><?= htmlspecialchars((string)$message, ENT_QUOTES, 'UTF-8') ?></p>
  <p><a href="">もう一回引く</a></p>
</body>
</html>
