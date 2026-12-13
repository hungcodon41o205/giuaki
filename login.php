<?php
require 'session.php';

if (isset($_SESSION['username'])) {
    header('Location: welcome.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (($_POST['username'] ?? '') === 'admin' && ($_POST['password'] ?? '') === '123456') {
        session_regenerate_id(true);
        $_SESSION['username'] = 'admin';
        if (isset($_POST['remember'])) {
            setcookie('giua_ky_username', 'admin', time() + 7 * 86400, '/GiuaKyPHP/');
        } else {
            setcookie('giua_ky_username', '', time() - 3600, '/GiuaKyPHP/');
        }
        header('Location: welcome.php');
        exit;
    }
    $loi = 'Sai tên đăng nhập hoặc mật khẩu.';
}
include 'header.php';
?>
<h2>Đăng nhập</h2>
<p><?= $loi ?? '' ?></p>
<form method="post">
    Tên đăng nhập <input name="username" value="<?= htmlspecialchars($_COOKIE['giua_ky_username'] ?? '') ?>" required><br>
    Mật khẩu <input type="password" name="password" required><br>
    <label><input type="checkbox" name="remember"> Ghi nhớ tên đăng nhập</label><br>
    <button>Đăng nhập</button>
</form>
<?php include 'footer.php'; ?>

