<!DOCTYPE html>
<html>
<body>
<form method="POST">
    <input type="text" name="palabra" placeholder="Escribe una palabra">
    <button>Verificar</button>
</form>
<?php
if($_POST){
    $texto = strtolower(str_replace(" ","", $_POST["palabra"]));
    if($texto == strrev($texto)){
        echo "Es un palíndromo";
    }else{
        echo "No es un palíndromo";
    }
}
?>
</body>
</html>