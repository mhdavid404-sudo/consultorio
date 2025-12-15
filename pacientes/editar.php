<?php
session_start();
if(!isset($_SESSION["usuario"])){ header("Location: ../index.php"); exit; }
include("../conexion.php");

$id = $_GET["id"];
$r = mysqli_query($conexion, "SELECT * FROM pacientes WHERE id=$id");
$f = mysqli_fetch_assoc($r);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Paciente</title>
    <link rel="stylesheet" href="../estilo.css">
</head>
<body>
<div class="header">Editar Paciente </div>
<a href="lista.php"> Regresar</a><br><br>

<form action="actualizar.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $f['id']; ?>">

    Nombre:
    <input type="text" name="nombre" value="<?php echo $f['nombre']; ?>" required>

    Apellidos:
    <input type="text" name="apellidos" value="<?php echo $f['apellidos']; ?>" required>

    Sexo:
    <select name="sexo">
        <option <?php if($f['sexo']=='F') echo 'selected'; ?>>F</option>
        <option <?php if($f['sexo']=='M') echo 'selected'; ?>>M</option>
        <option <?php if($f['sexo']=='Otro') echo 'selected'; ?>>Otro</option>
    </select>

    Fecha de nacimiento:
    <input type="date" name="fecha_nacimiento" value="<?php echo $f['fecha_nacimiento']; ?>">

  Edad:
<input type="number" name="edad" min="1" value="<?php echo $f['edad']; ?>">

Peso (kg):
<input type="number" name="peso" step="any" min="20" value="<?php echo $f['peso']; ?>">


Altura (cm):
<input type="number" name="altura" min="1" step="0.01" value="<?php echo $f['altura']; ?>">

    Alergias:
    <input type="text" name="alergias" value="<?php echo $f['alergias']; ?>">

    Padecimientos:
    <input type="text" name="padecimientos" value="<?php echo $f['padecimientos']; ?>">

    <input type="submit" value="Actualizar">
</form>

</body>
</html>
