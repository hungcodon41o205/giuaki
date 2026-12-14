<meta charset="utf-8"><form method="post">
n: <input type="number" step="1" name="n" required>
<button>Tính</button></form>
<?php
if(isset($_POST["n"])){
    $n=(int)$_POST["n"];
    if($n<0) echo "Không hợp lệ"; else { $s=1; for($i=1;$i<=$n;$i++) $s*=$i; echo $s; }
}
