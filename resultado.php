<?php


$numero = $_POST['numero'];

if($numero  > 100){
echo 'El numero: ' . $numero. ' que ingresaste es mayor que 100.'; 
}
else{
echo 'El numero: ' . $numero. ' que ingresaste es menor o igual que 100.'; 
}

