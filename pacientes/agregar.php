<?php
session_start();
if(!isset($_SESSION["usuario"])){ 
    header("Location: ../index.php"); 
    exit; 
}

include("../conexion.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agregar Paciente</title>
    <link rel="stylesheet" href="../estilo.css">
</head>
<body>

<div class="header">Agregar Paciente</div>

<a href="lista.php">Regresar</a><br><br>

<form action="guardar.php" method="POST">

    <h3>Datos de acceso del paciente</h3>

    Nombre:
    <input type="text" name="nombre" required>

    Apellidos:
    <input type="text" name="apellidos" required>

    Contraseña:
    <input type="password" name="password" required>

    <h3>Datos personales</h3>

    Sexo:
    <select name="sexo">
        <option value="F">F</option>
        <option value="M">M</option>
     
    </select>

    Fecha de nacimiento:
    <input type="date" name="fecha_nacimiento">

    Edad:
    <input type="number" name="edad" min="1">

    Peso (kg):
        <input type="number" name="peso" step="any" min="20" value="<?php echo $f['peso']; ?>">

    Altura (cm):
        <input type="number" name="altura" min="1" step="0.01" value="<?php echo $f['altura']; ?>">

    Alergias:
    <input type="text" name="alergias">

    Padecimientos:
    <input type="text" name="padecimientos">

    <br><br>
    <input type="submit" value="Guardar Paciente">

</form>

</body>
</html>




