<meta charset="utf-8"><form method="post">
n: <input type="number" step="1" name="n" required>
<button>Tính</button></form>
<?php
if(isset($_POST["n"])){
    $n=(int)$_POST["n"];
    $ok=$n>=2; for($i=2;$i*$i<=$n;$i++) if($n%$i==0){$ok=false;break;} echo $ok?"Số nguyên tố":"Không phải số nguyên tố";
}
