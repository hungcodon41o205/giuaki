<meta charset="utf-8"><form method="post">
n: <input type="number" step="1" name="n" required>
<button>Tính</button></form>
<?php
if(isset($_POST["n"])){
    $n=(int)$_POST["n"];
    $n=abs($n); $s=0; while($n>0){$s+=$n%10;$n=intdiv($n,10);} echo $s;
}
