<?php
// メッセージパターンの設定
$messages = [
'A' => ['
<div class="logo">
	<p><img src="./logo.gif" draggable="false" width="100%" height="auto" class="lazyload"></p>
</div>
<div class="loading">
	<div class="loading-dot"></div>
	<div class="loading-dot"></div>
	<div class="loading-dot"></div>
	<div class="loading-dot"></div>
</div>
<p><span style="font-size: 21px;" class="sb-fs-free">【先着順】大手企業の求人枠は残りわずか！！</span><br><br><span style="font-size: 21px;" class="sb-fs-free">応募できなくなる前に今すぐご登録ください！</span></p>
</div>'],

'B' => [
"<p><em>少々お待ちください</em></p>
<p>ロード中です。お待ちください</p>"
],
'C' => [
"<p>お待ちください、もうすぐリダイレクトされます</p>
<span style='color: red;'>接続中です。少々お待ちください</span>"
]
];

// デフォルトメッセージの設定
$default_message = <<<EOD
<div class="logo">
	<img src="./logo.png" draggable="false" width="100%" height="auto" class="lazyload">
</div>
<div class="visual">
	<img src="./img_surface.jpg" draggable="false" width="100%" height="auto" class="lazyload">
</div>
<p class="lead">次のページで簡単な登録をすると<br>非公開の求人を受け取れます</p>
<div class="loading">
	<div class="triangle"></div>
</div>
<p class="cta">
	<a href='{{LINK}}'>求人探しから給与アップの交渉まで<br>転職はプロにおまかせ！</a>
</p>
EOD;

// パターンとページの対応付け
$page_patterns = [
're1.php' => '',
're2.php' => '',
're3.php' => '',
're4.php' => '',
're5.php' => '',
're6.php' => '',
're7.php' => '',
're8.php' => '',
're9.php' => '',
're10.php' => ''
];

// 現在のページ名を取得
$current_page = basename($_SERVER['PHP_SELF']);

// 現在のページに対応するメッセージパターンを取得
$current_pattern = isset($page_patterns[$current_page]) ? $page_patterns[$current_page] : null;

// 現在のパターンに対応するメッセージを取得
$current_messages = isset($messages[$current_pattern]) ? $messages[$current_pattern] : [$default_message];
?>
