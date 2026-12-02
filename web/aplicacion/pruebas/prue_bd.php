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

$id = intval($_GET["id"])??-1;
if($id == -1){
    paginaError("No se ha indicado la persona");
    exit;
}

$sentencia = "select * from personas where id_persona = $id";
$consulta = mysqli_query($bd, $sentencia);

if(!$consulta){
    paginaError("Se ha producido un error en base de datos");
    exit;
}

$fila =$consulta->fetch_assoc();

if(!$fila){
    paginaError("No se encuentra la persona");
    exit;
}



// Generar la consulta para una tabla
$sentSelect = "*";
$sentFrom = "personas";
$sentWhere = "";
$sentOrder = "nombre";

// miro si hay filtrado
if(isset($_POST["f"]))
{
    $nombre = $_POST["nombre"]??"";

    if($nombre)
    {
        $sentWhere = "nombre regexp '.*$nombre.*'";
    }
}

// relleno la sentencia
$sentencia="SELECT $sentSelect ".
            "FROM $sentFrom ";

if($sentWhere)
    $sentencia.="WHERE $sentWhere ";

if($sentOrder)
    $sentencia .= "ORDER BY $sentOrder";

$consulta = mysqli_query($bd, $sentencia);

$filas = [];

while($fila = mysqli_fetch_assoc($consulta))
{
    $fila["enlace"]="<a href=\abrir.php?id={$fila["id_persona"]}>".
                    "<img src='/imagenes/24x24/ver.png' alt='ver' />".
                    "</a>".
                    "<a href=\modificar.php?id={$fila["id_persona"]}>".
                    "<img src='/imagenes/24x24/modificar.png' alt='modificar' />".
                    "</a>";
    $filas[] = $fila;
}

//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("PASO PARAMETROs", $barra);
cuerpo($fila);  //llamo a la vista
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
function cuerpo(array $fila)
{
?>
    <br><br>
    PERSONA<br>
    Nombre: <?= htmlspecialchars($fila["nombre"]) ?> 
<?php
}