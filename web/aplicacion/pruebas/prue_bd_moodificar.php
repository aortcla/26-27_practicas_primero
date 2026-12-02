<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
$barra = [
    [
        "TEXTO" => "index",
        "ENLACE" => "./index.php"
    ],
    [
        "TEXTO" => "prueba bd modificar",
    ]
];



//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("Modificar bd", $barra);
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{
    ?>
    <!-- esto va en el head -->
    <?php
}

//vista
function cuerpo()
{
?>
    <br><br>
<?php
}