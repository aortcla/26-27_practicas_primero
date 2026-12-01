<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
$barra = [
    [
        "TEXTO" => "index",
        "ENLACE" => "./index.php"
    ],
    [
        "TEXTO" => "prueba bd",
    ]
];

// Datos básicos
$usuario = getenv("MYSQL_USER");
$contrasenia = getenv("MYSQL_PASSWORD");
$servidor = getenv("MYSQL_SERVIDOR");
$basedatos = getenv("MYSQL_DATABASE");

$bd = mysqli_connect($servidor, $usuario, $contrasenia, $basedatos);


if($bd->connect_errno)
{
    paginaError("No se ha podido conectar");
    exit;
}

$bd->set_charset("utf8");

$consulta = mysqli_query($bd, "select * from personas");

$filas = [];

while($fila = mysqli_fetch_assoc($consulta)){
    $fila["enlace"] = "<a href=\abrir.php?id={$fila["id_persona"]}\>".
                        "<img src=\"/imagenes/24x24/ver.png\" alt =\"ver\">".
                        "</a>";
    $filas[] = $fila;
}



//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("PASO PARAMETROs", $barra);
cuerpo($filas);  //llamo a la vista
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
function cuerpo(array $filas)
{
?>
    <br><br>
    <table>
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Operaciones</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach ($filas as $value) {
                    echo "<tr>";
                    echo "<td>{$value["nombre"]}</td>";
                    echo "<td>{$value["enlace"]}</td>";
                    echo "</tr>";
                }
            ?>
        </tbody>
    </table>

<?php


}