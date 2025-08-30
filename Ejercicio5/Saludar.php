<?php

namespace Ejercicio5;

class Saludar
{
    private $nombre;
    private $apellido;

    public function __construct($nombre , $apellido)
    {
        $this->nombre = $nombre;
        $this->apellido = $apellido;
    }


    function saludoFormal($hora)
    {
        if ($hora >= 5 && $hora< 13) {
            return "Buenos dias " . $this->getNombre() . " " . $this->getApellido() ;
        } elseif ($hora >= 13 && $hora < 21) {
            return "Buenas Tardes " . $this->getNombre() . " " . $this->getApellido();
        } else {
            return "Buenas Noches " . $this->getNombre() . " " . $this->getApellido();
        }
    }



    /**
     * @return mixed
     */
    public function getApellido()
    {
        return $this->apellido;
    }

    /**
     * @param mixed $apellido
     */
    public function setApellido($apellido)
    {
        $this->apellido = $apellido;
    }

    /**
     * @return mixed
     */
    public function getNombre()
    {
        return $this->nombre;
    }

    /**
     * @param mixed $nombre
     */
    public function setNombre($nombre)
    {
        $this->nombre = $nombre;
    }
}