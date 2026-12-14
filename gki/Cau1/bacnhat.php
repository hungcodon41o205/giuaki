<meta charset="utf-8"><form method="post">
a: <input type="number" step="any" name="a" required>
b: <input type="number" step="any" name="b" required>
<button>Tính</button></form>
<?php
if(isset($_POST["a"],$_POST["b"])){
    $a=(float)$_POST["a"];
    $b=(float)$_POST["b"];
    if($a==0) echo $b==0?"Vô số nghiệm":"Vô nghiệm"; else echo -$b/$a;
}
