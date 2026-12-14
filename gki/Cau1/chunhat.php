<meta charset="utf-8"><form method="post">
n: <input type="number" step="1" name="n" required>
m: <input type="number" step="1" name="m" required>
<button>Tính</button></form>
<?php
if(isset($_POST["n"],$_POST["m"])){
    $n=(int)$_POST["n"];
    $m=(int)$_POST["m"];
    for($i=1;$i<=$n;$i++){ for($j=1;$j<=$m;$j++) echo "* "; echo "<br>"; }
}
