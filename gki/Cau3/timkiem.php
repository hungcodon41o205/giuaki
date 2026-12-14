<meta charset="utf-8">
<form method="get">Họ tên: <input name="ten"><button>Tìm</button></form>
<?php
require __DIR__.'/connect.php';
$ten="%".($_GET['ten'] ?? '')."%";
$stmt=mysqli_prepare($conn,"SELECT * FROM sinhvien WHERE HoTen LIKE ?");
mysqli_stmt_bind_param($stmt,"s",$ten);
mysqli_stmt_execute($stmt);
$result=mysqli_stmt_get_result($stmt);
echo "<table border='1'><tr><th>MaSV</th><th>MaKhoaVien</th><th>Lop</th><th>HoTen</th><th>NgaySinh</th></tr>";
while($row=mysqli_fetch_assoc($result)){
    echo "<tr>";
    echo "<td>".htmlspecialchars($row['MaSV'] ?? "")."</td>";
    echo "<td>".htmlspecialchars($row['MaKhoaVien'] ?? "")."</td>";
    echo "<td>".htmlspecialchars($row['Lop'] ?? "")."</td>";
    echo "<td>".htmlspecialchars($row['HoTen'] ?? "")."</td>";
    echo "<td>".htmlspecialchars($row['NgaySinh'] ?? "")."</td>";
    echo "</tr>";
}
echo "</table>";
