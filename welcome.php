<?php
require 'session.php';
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
include 'header.php';
?>
<p>Xin chào, <?= htmlspecialchars($_SESSION['username']) ?>!</p>
<form action="logout.php" method="post"><button>Đăng xuất</button></form>
<?php include 'footer.php'; ?>

