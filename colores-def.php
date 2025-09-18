<?php


// logica backend
// $_SERVER["REQUEST_METHOD"]

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    //Capturar cada uno de los colores :  amarillo, verde, azul o rojo
    $valor = $_POST['valor'];

    // echo "<pre>";
    //var_dump($valor);
    //echo "<pre>";


    $mensajes = [
        "verde" => [
            "mensaje" => "sarasav, crecimiento, fertilidad, dinero , aire libre",
            "clase" => "success",
            "img" => "verde.jfif"
        ],
        "rojo" => [
            "mensaje" => "sarasar, sarasar, sarasar, dinero , aire libre",
            "clase" => "danger",
            "img" => "rojo.jpg"
        ],
        "amarillo" => [
            "mensaje" => "sarasaa, sarasaa, sarasaa, sarasaa , aire libre",
            "clase" => "warning", //clase de bootsrap
            "img" => "amarillo.webp"
        ],
        "azul" => [
            "mensaje" => "sarazaz, sarazaz, sarazaz, dinero , aire libre",
            "clase" => "primary",
            "img" => "azul.jpg"
        ]

    ];




    if (array_key_exists($valor, $mensajes)) {      //en la entrada de la funcion, el array debe tener distinto nombre que la variable , en esta funcio n
        $mensaje = $mensajes[$valor]['mensaje']; //estos son cada uno de los registros  de la pildora ['mensaje']
        $clase = $mensajes[$valor]['clase'];  //['clase']
        $imagen = $mensajes[$valor]['img'];
    }
}

/* echo "<pre>";
var_dump($mensaje);
echo "<pre>";

echo "<pre>";
var_dump($clase);
echo "<pre>";*/


    



/* echo "<pre>";
var_dump($mensaje);
echo "<pre>";

echo "<pre>";
var_dump($clave);
echo "<pre>";


 */







?>


<?php require "partials/header.php" ?>

<div class="container mt-5"> <!--contenedor margin top a 5 columnas-->
    <div class="col-5 mx-auto">
        <h1 class="mb-4 fs-3"> mensaje del color: <?= $valor ?> </h1>

        <div class="alert alert-<?= $clase ?>" role="alert"> <!--en bootstrap, le pongo alerts en la lupita, en la busqueda, y las copio-->
            <?= $mensaje ?>
          
        </div>

<!--<div class="alert alert-primary" role="alert">
  A simple primary alert—check it out!   copiamoe el bootstrap, y donde dice primary, le inyectamos el php, con $clase--> 
<!--donde dice a simple a simple alert-check, le pongo en menaje mio. ver web.dev para ver ls cursos.
</div>-->

          <img width="400" src="img/<?= $imagen ?>" alt="imagen">
          <a href="index.php" class="mt-3 btn btn-<?= $clase ?>">volver</a>

    </div>
    
</div>


<?php require "partials/footer.php" ?>