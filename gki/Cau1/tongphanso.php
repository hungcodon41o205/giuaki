<meta charset="utf-8"><form method="post">
n: <input type="number" step="1" name="n" required>
<button>Tính</button></form>
<?php
if(isset($_POST["n"])){
    $n=(int)$_POST["n"];
    $s=0; for($i=1;$i<=$n;$i++) $s+=1/(2*$i); echo $s;
}
