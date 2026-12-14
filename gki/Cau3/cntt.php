<meta charset="utf-8">
<?php
require __DIR__.'/connect.php';
$sql="SELECT * FROM sinhvien WHERE MaKhoaVien = 'CNT'";
$result=mysqli_query($conn,$sql);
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
