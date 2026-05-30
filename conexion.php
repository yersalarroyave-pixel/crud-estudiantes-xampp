<?php
$conexion = mysqli_connect("localhost", "root", "", "bd_estudiantes");

if (!$conexion) {
    die("❌ error de conexion:" . mysqli_connect_error());
}
?>