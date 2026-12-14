<meta charset="utf-8"><form method="post">
a: <input type="number" step="any" name="a" required>
b: <input type="number" step="any" name="b" required>
c: <input type="number" step="any" name="c" required>
<button>Tính</button></form>
<?php
if(isset($_POST["a"],$_POST["b"],$_POST["c"])){
    $a=(float)$_POST["a"];
    $b=(float)$_POST["b"];
    $c=(float)$_POST["c"];
    if($a==0){if($b==0) echo $c==0?"Vô số nghiệm":"Vô nghiệm"; else echo -$c/$b;} else {$d=$b*$b-4*$a*$c; if($d<0) echo "Vô nghiệm"; elseif($d==0) echo -$b/(2*$a); else echo "x1=".((-$b+sqrt($d))/(2*$a))."; x2=".((-$b-sqrt($d))/(2*$a));}
}
