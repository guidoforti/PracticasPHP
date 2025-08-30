<?php

namespace Ejercicio4;

class Ejercicio4
{


    function incrementadorPorReferencia (&$numero) {

        $numero++;
    }

    function incrementadorSinReferencias($numero)
    {
        $numero++;
    }
}