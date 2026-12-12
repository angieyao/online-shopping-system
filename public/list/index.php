<?php
session_start();
require_once __DIR__ . '/../../app/config/site.php';
?>

<!DOCTYPE html>

<?php
if(@!$_SESSION['login']){ ?>
	<script language="javascript">alert('請先登入會員!');</script>
	<script language="javascript">location.href="<?= htmlspecialchars(siteUrl('/auth/login.php'), ENT_QUOTES, 'UTF-8') ?>"</script>
<?php
}
/*if(@count($row['pName'])<=1){ ?>
	<script language="javascript">alert('購物車內無商品!');</script>
	<script language="javascript">location.href="<?= htmlspecialchars(siteUrl('/catalog/products.php'), ENT_QUOTES, 'UTF-8') ?>"</script>*/
?>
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
        
			  <li ><a href="catalog/products.php">Products</a></li>
            
          </li>
         <li class="active"><a href="#">List</a></li>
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
      <li><a href="#">List</a></li>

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

      
	  <h1><b>List</b></h1>

<div style="text-align:center;width:700px;margin:0px auto; top:150px; margin-bottom:200px; overflow:auto; font-family:Microsoft JhengHei; ">
   			<?php
				require_once __DIR__ . '/../../app/config/database.php';
				$con = createDatabaseConnection();

					if ($con->connect_error) {
						die("Connection failed: " . $conn->connect_error);
					}

				$cID = $_SESSION['cID'];
				
				if (@$_POST['action'] == 'Delete') {
					$delete_array = @$_POST["delete"];
					for($i = 0; $i < count($delete_array) ; $i++){
						$sql = "DELETE FROM list WHERE pName = '$delete_array[$i]' and cID = '$cID'";
						$con->query($sql);
					}
				}
			?>
	<form action="list/index.php" method="post">
	<?php
		$con = createDatabaseConnection();
		if($con->connect_error){
			die("Connection failed: ".$conn->connect_error);
		}
		 
		$result = $con->query("SELECT pName, pPrice, pNum FROM list WHERE cID=$cID");
		echo "<table class='table' style='color:#444444' border='1'> 
		<tr>
		<th>商品名稱</th>
		<th>商品價格</th>
		<th>數量</th>
		<th>整筆刪除</th>
		</tr>";

		while($row = mysqli_fetch_array($result))
		{
		?>
		<?php
		echo"<tr>";
		echo "<td width='200'>" . $row[0] . "</td>";
		echo "<td width='200'>" . $row[1]* $row['pNum']. "</td>";
		echo "<td>" . $row['pNum'] . "</td>";
		
		  ?>
			<td><input type="checkbox" name="delete[]" value="<?=$row['pName']?>"></td>
				  
		<?php
		echo "</tr>";
		}
		?>
				<td></td><td></td><td></td>
				<td><button class="btn "  type="submit" name ="action" formmethod="post" value="Delete" >Delete</td>
				<?php
		echo "</table>";
			 
		$con->close();
	?>
	   
	   </form> 
	</div>
	   
	<!-- comments -->
      <div id="comments">
        

		
        <!-- Get in touch -->
		<h2><b>Write A Comment</b></h2>
				
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>"
		method = "post" id="contact_form" class="contact_form">
          <div class="one_third first">
            <label for="contact_name">Name*</label>
			<input type="text" id="contact_name"  class="contact_input" required="required" value=<?=@$_SESSION['name'];?> name = "name"> 
          </div>

          <div class="one_third">
            <label for="contact_company">Subject</label>
			<input type="text" id="contact_company" class="contact_input" name = "subject">
          </div>
          <div class="block clear">
            <label for="contact_textarea">Message*</label>
			<textarea id="contact_textarea" class="contact_input contact_textarea" required="required" name="message"cols="25" rows="10"></textarea>
          </div>
          <div>
            <input type="submit" name="send" value="Submit Form">
            &nbsp;
            <input type="reset" name="reset" value="Reset Form">
        </div>
		</form>
      </div>
    </div>

	    <?php
				$con = createDatabaseConnection();
				if ($con->connect_error) {
						die("Connection failed: " . $conn->connect_error);
					}
				if (isset($_POST['send']) && !empty($_POST['name']) 
		         && !empty($_POST['message']))
				{
					$name = $_POST['name'];
					$subect = $_POST['subject'];
					$message = $_POST['message'];	
					$sql = "INSERT INTO message (cName, subject, message)
						VALUES ('$name','$subect','$message')";
					if($con->query($sql) === true)
					{
						?>
						<script language="javascript">
						alert('我們已收到您的留言，謝謝！');
						</script>
						<?php 
					}
				}
			    $con->close();
		?>
		 
</main>

    <!-- ################################################################################################ -->
    <!-- / main body -->
    <div class="clear"></div>
  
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