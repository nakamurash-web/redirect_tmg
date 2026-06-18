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
    // 国内用リンクを一旦 $link に格納
	$link = $code1;
    include_once 'txt_base.php'; // メッセージとパターン設定を読み込む

		// 表示するメッセージを取得
		$message = $current_messages[0]; // ここでは最初のメッセージを使用
		$message = str_replace('{{LINK}}', $link, $message);
		?>

		<script>
			(async function() {
				try {
					const response = await fetch('https://get.geojs.io/v1/ip/country.json');
					const data = await response.json();
					const isJapan = (data.country === 'JP');

            // 国内 -> $link (= $code1) , 海外 -> $codeOverseas
					let path = isJapan 
					? "<?php echo $link; ?>" 
					: "<?php echo $codeOverseas; ?>";

            // クエリパラメータの取得
					const params = location.href.split("?")[1];
					if (typeof(params) !== "undefined") {
						path += "&" + params;
					}

            // $time 秒後にリダイレクト
					setTimeout(function(){
						window.location.href = path;
					}, <?php echo $time; ?> * 1000);

				} catch (error) {
					console.error('位置情報の確認に失敗しました:', error);
            // エラー時は国内 ($link) へ遷移
					let path = "<?php echo $link; ?>";
					const params = location.href.split("?")[1];
					if (typeof(params) !== "undefined") {
						path += "&" + params;
					}
            // 同様に $time 秒後
					setTimeout(function(){
						window.location.href = path;
					}, <?php echo $time; ?> * 1000);
				}
			})();
		</script>
		
		<script type="text/javascript">
			//パラメータ
			var params = location.href.split("?")[1];
			console.log(params);
			var path="<?php echo $link; ?>";
			
			//パラメータの有無を判断
			if(typeof(params) != "undefined") {
				path = path + "&" + params;
			}
			
			var meta_str = "<meta http-equiv='refresh' content='<?php echo "$time";?>; URL=" + path + "'>";
			$("head").prepend(meta_str);
		</script>
		
		<title>公式サイトへ移動します</title>
		<link rel='stylesheet' id='all-css-0' href='./redirect.css' type='text/css' media='all' />

		<?php
		include_once 'script_head.php';
		?>
	</head>
	<body id="re1">
		<div class="main">
			<!-- ここにメッセージを表示 -->
			<div style="font-size: 16px;" class="sb-fs-free">
				<?php echo $message; ?>
			</div>
		</div>
		<?php
		include_once 'script_footer.php';
		?>
	</body>
	</html>
