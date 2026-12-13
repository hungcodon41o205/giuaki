<?php
function hienBang($ketQua, $tieuDe)
{
    if ($ketQua->num_rows === 0) {
        echo '<p>Không tìm thấy bản ghi.</p>';
        return;
    }
    echo '<table border="1" cellpadding="5"><tr>';
    foreach ($tieuDe as $cot) {
        echo "<th>$cot</th>";
    }
    echo '</tr>';
    while ($dong = $ketQua->fetch_row()) {
        echo '<tr>';
        foreach ($dong as $giaTri) {
            echo '<td>' . htmlspecialchars($giaTri) . '</td>';
        }
        echo '</tr>';
    }
    echo '</table>';
}

