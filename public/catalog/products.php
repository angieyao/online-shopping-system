<?php
session_start();
require_once __DIR__ . '/../../app/config/site.php';
?>

<!DOCTYPE html>
<!--
Template Name: Skaxis
Author: <a href="https://www.os-templates.com/">OS Templates</a>
Author URI: https://www.os-templates.com/
Licence: Free to use under our free template licence terms
Licence URI: https://www.os-templates.com/template-terms
-->
<html lang="">
<!-- To declare your language - read more here: https://www.w3.org/International/questions/qa-html-language-declarations -->
<head>
<title>Store</title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
<base href="<?= htmlspecialchars(siteUrl(), ENT_QUOTES, 'UTF-8') ?>">
<link href="assets/css/layout.css" rel="stylesheet" type="text/css" media="all">
</head>
<body id="top">
<!-- ################################################################################################ -->
<!-- ################################################################################################ -->
<!-- ################################################################################################ -->
<!-- Top Background Image Wrapper -->
<div class="bgded overlay light" style="background-image:url('assets/images/site/demo/backgrounds/1.jpg');">
  <!-- ################################################################################################ -->
  <div class="wrapper row1">
    <header id="header" class="hoc clear"> 
      <!-- ################################################################################################ -->
			<?php include __DIR__ . '/../../app/views/partials/site-brand.php'; echo "\n"; ?>
      <nav id="mainav" class="fl_right">
        <ul class="clear">
		  <li><a href="index.php">Home</a></li>
        
			  <li class="active"><a href="catalog/products.php">Products</a></li>
            
          </li>
		  <li><a href="list/index.php">List</a></li>
		  <li>
			<?php 
				if(@!$_SESSION['login']){ ?>
				<li class="hassubs" ><a href="auth/login.php">&nbsp;Login</a></li>
				<?php 
				}
				else{
					include __DIR__ . '/../../app/views/partials/site-account-menu.php';
				} ?>
		</li>
        </ul>
      </nav>
      <!-- ################################################################################################ -->
    </header>
  </div>
  <!-- ################################################################################################ -->
  <!-- ################################################################################################ -->
  <!-- ################################################################################################ -->
  <div id="breadcrumb" class="hoc clear"> 
    <!-- ################################################################################################ -->
    <ul>
	<li><a href="index.php">Home</a></li>
      <li><a href="#">Products</a></li>

    </ul>
    <!-- ################################################################################################ -->
  </div>
  <!-- ################################################################################################ -->
</div>
<!-- End Top Background Image Wrapper -->
<!-- ################################################################################################ -->
<!-- ################################################################################################ -->
<!-- ################################################################################################ -->
<div class="wrapper row3">
  <main class="hoc container clear"> 
    <!-- main body -->
    <!-- ################################################################################################ -->
    <div class="content"> 
      <!-- ################################################################################################ -->
      <h1><b>什麼是香氛蠟燭</b></h1>
      
      <p>香氛蠟燭能讓滿室芬芳，香味宜人，更是營造氣氛和幫助放鬆心情的療癒小物。</p>
	  <p>忙碌奔波了一整天，能讓喜愛的香味洗去疲憊，是有益身心靈的放鬆活動。</p>
	  <p>在家中或是工作場所擺放香氛蠟燭，藉由淡雅的香味提升空間質感之外，也是很不錯的一種居家擺飾。</p>
      
	  <h1><b>Our Products</b></h1>

    
<?php
			require_once __DIR__ . '/../../app/config/database.php';
		$result = false;
		try {
			$con = createDatabaseConnection();
			$result = $con->query("SELECT pName,pPrice,pImage FROM product");
		} catch (Throwable $exception) {
			$result = false;
		}
		if ($result instanceof mysqli_result) {
		echo "<table class='table table table-hover' border='1'  > 
		<tr>
		<th>商品名稱</th>
		<th>商品價格</th>
		<th>圖片</th>";
		if (@$_SESSION['login'] === true)
		{
			echo "<th width='30' bgcolor='#FFDAB9'>新增至list</th> </tr>";
		}
		else
			echo "</tr>";
				

		while($row = mysqli_fetch_array($result))
		{
		$imageFileName = basename(str_replace('\\', '/', $row[2]));
		?>
		<?php
		echo"<tr>";
		echo "<td width='200'>" . $row[0] . "</td>";
		echo "<td width='200'>" . $row[1] . "</td>";
		$imageUrl = siteUrl('/assets/images/pages/' . rawurlencode($imageFileName));
		echo "<td width='150'> <img src=\"" . htmlspecialchars($imageUrl, ENT_QUOTES, 'UTF-8') . "\" width=\"200\"></td>";
		if (@$_SESSION['login'] === true)
		{
			?>
			<td style="vertical-align:middle;" ><button class="btn" type="submit" formmethod="get" onclick="location.href='<?= htmlspecialchars(siteUrl('/list/add.php') . '?' . http_build_query(['pName' => $row['pName'], 'pPrice' => $row['pPrice'], 'pNum' => 1]), ENT_QUOTES, 'UTF-8') ?>'" >+</button></td></tr>
		<?php
		}
		else
			echo "</tr>";
		}
		echo "</table>";
			 
		$con->close();
		} else {
			echo "<p role='status'>商品資料暫時無法載入，請確認本機資料庫設定後再試。</p>";
		}
	?>
	   
      <div id="comments">
        <h2><b>Comments</b></h2>
        <ul>
          
      <li> 
		<article>
		 <figure class="avatar"><img src="assets/images/site/demo/avatar.png" alt=""></figure>
	<?php
		$result = false;
		try {
			$con = createDatabaseConnection();
			$result = $con->query("SELECT * FROM message");
		} catch (Throwable $exception) {
			$result = false;
		}
		if ($result instanceof mysqli_result) {
			while ($row = mysqli_fetch_array($result)) {
				echo "<tr>";
				echo "<header>" . "By" . " " . $row[1] . "</header>";
				echo "<td>" . $row[4] . "</td>";
				echo "<header>" . $row[3] . "</header>";
				echo "</tr>";
			}
			$con->close();
		} else {
			echo "<p role='status'>留言暫時無法載入，請確認本機資料庫設定後再試。</p>";
		}
	?>
	  </article>
        </ul>
      </div>
    </div>


    <!-- ################################################################################################ -->
    <!-- / main body -->
    <div class="clear"></div>
  </main>
</div>
<!-- ################################################################################################ -->
<!-- ################################################################################################ -->
<!-- ################################################################################################ -->

<!-- ################################################################################################ -->
<!-- ################################################################################################ -->
<!-- ################################################################################################ -->

<!-- ################################################################################################ -->
<!-- ################################################################################################ -->
<!-- ################################################################################################ -->
<div class="wrapper row5">
	<?php include __DIR__ . '/../../app/views/partials/site-copyright.php'; echo "\n"; ?>
</div>
<!-- ################################################################################################ -->
<!-- ################################################################################################ -->
<!-- ################################################################################################ -->
<a id="backtotop" href="#top"><i class="fa fa-chevron-up"></i></a>
<!-- JAVASCRIPTS -->
<script src="assets/vendor/jquery-3.2.1.min.js"></script>
<script src="assets/js/back-to-top.js"></script>
<script src="assets/js/mobile-menu.js"></script>
</body>
</html>