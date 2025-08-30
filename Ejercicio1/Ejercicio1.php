<?php

namespace Ejercicio1;

class ejercicio1
{


    function semaforo_a($color)
    {

        if ($color == "verde") {
            return "avance";
        } else if ($color == "amarillo") {
            return "precaucion";
        } else if ($color == "rojo") {
            return "detengase";
        } else {
            return "caso desconocido";
        }

    }

    function semaforo_b($color)
    {

        return ($color == "verde") ? "avance" :
                (($color == "amarillo") ? "precaucion" :
                (($color == "rojo") ? "detengase" : "caso desconocido"));
    }

    function semaforo_c($color)
    {
        switch ($color) {

            case  "verde" :
                return "avance";
                break;

            case "amarillo" :
                return "precaucion";
                break;

            case "rojo" :
                return "frene";
                break;

            default :
                return "caso desconocido";
                break;
        }
    }
}