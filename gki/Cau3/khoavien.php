<meta charset="utf-8">
<?php
require __DIR__.'/connect.php';
$sql="SELECT * FROM khoavien";
$result=mysqli_query($conn,$sql);
echo "<table border='1'><tr><th>MaKhoaVien</th><th>TenKhoaVien</th><th>Phone</th><th>Email</th></tr>";
while($row=mysqli_fetch_assoc($result)){
    echo "<tr>";
    echo "<td>".htmlspecialchars($row['MaKhoaVien'] ?? "")."</td>";
    echo "<td>".htmlspecialchars($row['TenKhoaVien'] ?? "")."</td>";
    echo "<td>".htmlspecialchars($row['Phone'] ?? "")."</td>";
    echo "<td>".htmlspecialchars($row['Email'] ?? "")."</td>";
    echo "</tr>";
}
echo "</table>";
