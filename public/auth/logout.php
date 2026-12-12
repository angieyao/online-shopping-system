<?php
   require_once __DIR__ . '/../../app/config/site.php';
   session_start();
   unset($_SESSION['login']);
   unset($_SESSION['cID']);
   unset($_SESSION['name']);
   unset($_SESSION['account']);
   unset($_SESSION['password']);
   unset($_SESSION['phone']);
   unset($_SESSION['address']);
   header('Location: ' . siteUrl('/index.php'));
   
?>