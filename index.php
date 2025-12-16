<?php

include("5recoge.php");
include("cabecera.html");

session_name("registro");
session_start();

//Esta autorizado a estar aqui?

if (!isset($_SESSION["registro"]) || $_SESSION["registro"] !== true) {
    header("Location: 1login.php?aviso=Debe identificarse para acceder a esta página.");
    exit();
}

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio 3</title>
</head>
<body>

<ol>
    <li><a href="db_connect.php">Conectar</a></li>
    <li><a href="db_create.php">Crear la base de datos (conecto, creo, desconecto)</a></li>
    <li><a href="db_drop.php">Borrar la base de datos (conecto, borro, desconecto)</a></li>
    <li><a href="table_create_guests.php">Crear tabla myGuests (conecto, creo, desconecto)</a></li>

    <li><a href="table_check_exists.php">Verificar la existencia de la tabla myGuests (conecto, consulto, desconecto)</a></li>
    <li><a href="table_drop.php">Borrar tabla myGuests (conecto, borro, desconecto)</a></li>

    <li><a href="data_insert_single.php">Insertar datos (registro único) (conecto, inserto, desconecto)</a></li>
    <li><a href="data_insert_single_get_last_id.php">Insertar datos (registro único) y Obtener último ID insertado (conecto, inserto, consulto último id, desconecto)</a></li>
    <li><a href="data_insert_multiple_simple.php">Insert multiple data sin preparar (conecto, ejecuto x3, desconecto)</a></li>
    <li><a href="data_insert_multiple_prepared.php">Insert multiple data (conecto, preparo, ejecuto x3, desconecto)</a></li>
    <li><a href="data_count.php">Contar los registros de la tabla (conecto, select, desconecto)</a></li>
    <li><a href="data_select_all.php">Visualizar todos los datos (conecto, select, desconecto)</a></li>
    <li><a href="data_select_where.php">Visualizar los datos cuyo lastName es Doe (conecto, select where, desconecto)</a></li>
    <li><a href="data_select_orderby.php">Visualizar los datos ordenados por lastName (conecto, select orderby, desconecto)</a></li>
    <li><a href="data_select_where_orderby_html_table.php">Visualizar datos filtrados y ordenados en tabla HTML (conecto, select where orderby, desconecto)</a></li>
    <li><a href="data_delete.php">Borrar el usuario id=3 (conecto, delete, desconecto)</a></li>
    <li><a href="data_update.php">Actualizar el lastname del usuario id=2 (conecto, update, desconecto)</a></li>
</ol>

<form method="POST" action="4desconectar.php">
<p >
<input type="submit" name="Desconectar" value="Desconectar">
</p>
</form>

<?php
include("pie.html");
?>

</body>
</html>