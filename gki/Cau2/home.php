<?php
session_start();
if(!isset($_SESSION['user'])){header('Location: login.php');exit();}
include 'header.php';
echo 'Xin chào '.htmlspecialchars($_SESSION['user']);
?>
<a href="logout.php">Đăng xuất</a>
