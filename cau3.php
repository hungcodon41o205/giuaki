<?php
require 'connect.php';
require __DIR__ . '/table.php';
include 'header.php';

$sql = 'SELECT s.MaSV, s.MaKhoaVien, k.TenKhoaVien, s.Lop, s.HoTen, s.NgaySinh
        FROM sinhvien s JOIN khoavien k ON s.MaKhoaVien = k.MaKhoaVien';
$cot = ['Mã SV', 'Mã khoa', 'Khoa/viện', 'Lớp', 'Họ tên', 'Ngày sinh'];
$ten = $_GET['hoten'] ?? '';
?>
<h2>Khoa/viện</h2>
<?php hienBang($conn->query('SELECT MaKhoaVien, TenKhoaVien, Phone, Email FROM khoavien'),
              ['Mã khoa', 'Tên khoa/viện', 'Điện thoại', 'Email']); ?>

<h2>Toàn bộ sinh viên</h2>
<?php hienBang($conn->query($sql), $cot); ?>

<h2>Sinh viên ngành CNTT</h2>
<?php hienBang($conn->query($sql . " WHERE s.MaKhoaVien = 'CNT'"), $cot); ?>

<h2>Tìm sinh viên</h2>
<form method="get">
    Họ tên <input name="hoten" value="<?= is_string($ten) ? htmlspecialchars($ten) : '' ?>" required>
    <button>Tìm</button>
</form>
<?php
if (is_string($ten) && trim($ten) !== '') {
    $ten = trim($ten);
    $stmt = $conn->prepare($sql . ' WHERE LOCATE(?, s.HoTen) > 0');
    $stmt->bind_param('s', $ten);
    $stmt->execute();
    hienBang($stmt->get_result(), $cot);
}
include 'footer.php';

