<?php
$conexion = new mysqli ("localhost","root","","bloomapp" );

if($conexion->connect_error){
    die("Error de conexion: ".$conexion->connect_error);
}

$email=$_POST['email'];
$nombre=$_POST['nombre'];
$telefono=$_POST['telefono'];
$mensaje=$_POST['mensaje'];

$sql = "INSERT INTO contactos(email,nombre,telefono,mensaje)
        VALUES('$email','$nombre','$telefono','$mensaje')";

        if($conexion->query($sql)=== TRUE){
            echo "Datos guardados correctamente";
        }else{
            echo "error: ". $conexion->error;
        }
        $conexion->close();
        ?>