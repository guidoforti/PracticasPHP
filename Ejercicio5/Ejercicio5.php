<?php

namespace Ejercicio5;

class Ejercicio5
{


    function sumadorDeNumerosDeUnArray($numeros)
    {
    $suma = 0;
    foreach ($numeros as $numero) {
        $suma += $numero;
    }
    return $suma;
    }
}