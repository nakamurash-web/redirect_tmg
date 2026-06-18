<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width">
	<meta name="robots" content="noindex, nofollow">
	<meta name="referrer" content="no-referrer-when-downgrade"/>
	<script src="//ajax.googleapis.com/ajax/libs/jquery/1.11.0/jquery.min.js"></script>
	<?php
	include_once 'code.php';
	// 国内用のリンク (デフォルト) は $code1
	$link = $code1;
	?>
	<script type="text/javascript">
	$(document).ready(function(){
		// 位置情報を取得して、国内 or 海外を判定
		fetch('https://get.geojs.io/v1/ip/country.json')
			.then(response => response.json())
			.then(data => {
				const isJapan = (data.country === 'JP');
				// 国内 → $link($code1), 海外 → $codeOverseas
				let path = isJapan 
					? "<?php echo $link; ?>" 
					: "<?php echo $codeOverseas; ?>";

				const params = location.href.split("?")[1];
				if (typeof(params) !== "undefined") {
					path += "&" + params;
				}

				// <a>タグを全部書き換えるなら: $("a").attr('href', path);
				// もし特定のaタグだけを書き換えるならセレクタで指定してください
				$("a").attr('href', path);
			})
			.catch(error => {
				console.error('位置情報の確認に失敗しました:', error);
				// エラー時は国内 ($link) にする
				let path = "<?php echo $link; ?>";
				const params = location.href.split("?")[1];
				if (typeof(params) !== "undefined") {
					path += "&" + params;
				}
				$("a").attr('href', path);
			});
	});
	</script>
	
	<title>公式サイトへ移動します</title>
	<link rel="stylesheet" id="all-css-0" href="./cushion.css" type="text/css" media="all" />
	<?php include_once 'script_head.php'; ?>
</head>
<body>
	<div class="main">
		<div class="surface">
			<!-- href はJavaScriptで書き換え -->
			<a href="" draggable="false">
				<img src="./img_surface.jpg" draggable="false" width="100%" height="auto">
			</a>
		</div>
	</div>
	<?php include_once 'script_footer.php'; ?>
</body>
</html>
