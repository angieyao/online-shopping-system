<li class="hassubs" style="color:#444444;">
  <a><i class="fa fa-user-circle-o" style="font-size:24px;"></i>&nbsp;
    Hi, <?php echo $_SESSION['name']; ?></a>
  <ul>
    <li><a href="<?= $siteRoot ?>member.php">會員管理</a></li>
    <li><a href="<?= $siteRoot ?>logout.php">登出</a></li>
  </ul>
</li>