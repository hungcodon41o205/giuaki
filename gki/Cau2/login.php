<?php
session_start();
require __DIR__.'/config.php';
$error='';
if(isset($_POST['login'])){
    $user=$_POST['user']; $pass=$_POST['pass'];
    if($user===$username && $pass===$password){
        session_regenerate_id(true);
        $_SESSION['user']=$user;
        setcookie('user',$user,time()+3600);
        header('Location: home.php'); exit();
    } else $error='Sai tài khoản hoặc mật khẩu';
}
include 'header.php';
?>
<form method="post">
Tài khoản: <input name="user" value="<?= htmlspecialchars($_COOKIE['user'] ?? '') ?>" required><br>
Mật khẩu: <input type="password" name="pass" required><br>
<button name="login">Đăng nhập</button>
</form>
<?= $error ?>
