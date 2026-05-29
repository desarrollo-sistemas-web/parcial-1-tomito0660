<?php

//Ejercicio 9: Crea una función llamada generarTablaMultiplicar que tome un número entero como parámetro y mostrar los resultados (del 1 al 10) uno debajo del otro por pantalla.
//Complejidad: BAJA (1 punto)

$numero = 1;
function generarTablaMultiplicar($numero) {
   for($i= 3; $i<=10; $i++){
     echo $numero."x".$i."=".($numero*$i)."<br>";
   };
};
 // Tu código aquí