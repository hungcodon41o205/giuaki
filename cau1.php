<?php include 'header.php'; ?>
<h2>Vẽ tam giác và hình chữ nhật</h2>
<form method="post">
    Cao tam giác <input type="number" name="tg" min="1" max="50" required><br>
    Cao chữ nhật <input type="number" name="cao" min="1" max="50" required><br>
    Rộng chữ nhật <input type="number" name="rong" min="1" max="50" required><br>
    <button>Vẽ</button>
</form>
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $options = ['options' => ['min_range' => 1, 'max_range' => 50]];
    $tg = filter_input(INPUT_POST, 'tg', FILTER_VALIDATE_INT, $options);
    $cao = filter_input(INPUT_POST, 'cao', FILTER_VALIDATE_INT, $options);
    $rong = filter_input(INPUT_POST, 'rong', FILTER_VALIDATE_INT, $options);
    if ($tg && $cao && $rong) {
        echo '<h3>Tam giác</h3><pre>';
        for ($i = 1; $i <= $tg; $i++) {
            echo str_repeat('*', $i) . "\n";
        }
        echo '</pre><h3>Hình chữ nhật</h3><pre>';
        for ($i = 1; $i <= $cao; $i++) {
            echo str_repeat('*', $rong) . "\n";
        }
        echo '</pre>';
    } else {
        echo 'Nhập kích thước từ 1 đến 50.';
    }
}
include 'footer.php';

