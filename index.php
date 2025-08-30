<html>
<body>
<div>
    <?php
    require_once("Ejercicio1/Ejercicio1.php");
    require_once("Ejercicio2/Ejercicio2.php");
    require_once("Ejercicio3/Ejercicio3.php");
    require_once("Ejercicio4/Ejercicio4.php");
    require_once("Ejercicio5/Ejercicio5.php");
    require_once("Ejercicio5/Saludar.php");

    use Ejercicio1\ejercicio1;
    use Ejercicio2\ejercicio2;
    use Ejercicio3\ejercicio3;
    use Ejercicio4\ejercicio4;
    use Ejercicio5\Ejercicio5;
    use Ejercicio5\Saludar;


    $semaforo = new ejercicio1();
    $calculadoraBinomio = new ejercicio2();
    $concatenador = new ejercicio3();
    $incrementador = new ejercicio4();
    $sumadorDeArray = new ejercicio5();
    $saludador = new Saludar("Guido", "Forti");

    $verde = "verde";
    $amarillo = "amarillo";
    $rojo = "rojo";

    echo "<h1>FUNCION SEMAFORO A</h1>";
    echo $semaforo->semaforo_a($verde);
    echo "<br>";
    echo $semaforo->semaforo_a($amarillo);
    echo "<br>";
    echo $semaforo->semaforo_a($rojo);
    echo "<br>";
    echo "<h1>FUNCION SEMAFORO B</h1>";
    echo $semaforo->semaforo_b($verde);
    echo "<br>";
    echo $semaforo->semaforo_b($amarillo);
    echo "<br>";
    echo $semaforo->semaforo_b($rojo);
    echo "<br>";
    echo "<h1>FUNCION SEMAFORO C</h1>";
    echo $semaforo->semaforo_c($verde);
    echo "<br>";
    echo $semaforo->semaforo_c($amarillo);
    echo "<br>";
    echo $semaforo->semaforo_c($rojo);
    echo "<br>";

    ?>
</div>

<div>
    <?php

    $numeroA = 10;
    $numeroB = 5;
    echo "<h1> EJERCICIO2 </h1>";

    echo "<h2> FUNCION A </h2>";
    echo "<span>{$calculadoraBinomio->binomoCuadradoPerfecto_a($numeroA,$numeroB)}</span>";
    echo "<h2> FUNCION B </h2>";
    echo "<span>{$calculadoraBinomio->binomoCuadradoPerfecto_b($numeroA,$numeroB)}</span>";
    ?>

</div>


<div>
    <?php
    $stringUno = "hola como";
    $strungDos = " estas ?";

    echo "<h1> EJERCICIO 3 </h1>";
    echo "<span>{$concatenador->concatenarTextos($stringUno, $strungDos)}</span>";


    echo "<h1>EJERCICIO 4</h1>";
    $numero = 1;
    echo "<span>numero antes de la funcion por referencia  = $numero </span>";
    echo "<br>";
    $incrementador->incrementadorSinReferencias($numero);
    echo "<span>numero luego de la funcion SIN referencia  = $numero </span>";
    echo "<br>";
    $incrementador->incrementadorPorReferencia($numero);
    echo "<span>numero luego de la funcion POR referencia  = $numero</span>";
    echo "<br>";
    $incrementador->incrementadorPorReferencia($numero);
    echo "<span>numero luego de la funcion POR referencia 2da vez ( deberia ser 3 ya que ahora numnero es 2 xq se aumento por refe)  = $numero</span>";


    echo "<h1>EJERCICIO 5</h1>";
    $numeros = [2, 3, 10, 5];
    echo "<span>la suma del array es = {$sumadorDeArray->sumadorDeNumerosDeUnArray($numeros)}</span>";

    echo "<h1>EJERCICIO 6</h1>";
    echo "<span>{$saludador->saludoFormal(9)}</span>";
    echo "<br>";
    echo "<span>{$saludador->saludoFormal(16)}</span>";
    echo "<br>";
    echo "<span>{$saludador->saludoFormal(23)}</span>";
    echo "<br>";


    ?>
</div>

</body>

</html>