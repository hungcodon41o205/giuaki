<meta charset="utf-8"><form method="post">
n: <input type="number" step="1" name="n" required>
<button>Tính</button></form>
<?php
if(isset($_POST["n"])){
    $n=(int)$_POST["n"];
    for($i=1;$i<=$n;$i++){ for($j=1;$j<=$i;$j++) echo "* "; echo "<br>"; }
}
