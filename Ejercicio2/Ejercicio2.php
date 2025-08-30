<?php

namespace Ejercicio2;

class ejercicio2
{

    function binomoCuadradoPerfecto_a($a , $b)
    {
        $suma = $a + $b;

        $resultado = pow($suma , 2);

        return $resultado;
    }

    function  binomoCuadradoPerfecto_b($a , $b)
    {
     $resultado = (pow($a, 2) + (2 * $a * $b) + pow($b ,2));

     return $resultado;
    }
}