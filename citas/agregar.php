<?php
session_start();
if(!isset($_SESSION["usuario"])){ header("Location: ../index.php"); exit; }
include("../conexion.php");

$rp = mysqli_query($conexion,"SELECT id, CONCAT(nombre,' ',apellidos) AS nom FROM pacientes ORDER BY nom ASC");
$rs = mysqli_query($conexion,"SELECT id, nombre FROM servicios ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Agendar Cita</title>
    <link rel="stylesheet" href="../estilo.css">
</head>
<body>
<div class="header">Agendar Cita </div>
<a href="lista.php"> Regresar</a><br><br>

<form action="guardar.php" method="POST">
    Paciente:
    <select name="id_paciente" required>
        <option value="">-- Selecciona --</option>
        <?php while($p=mysqli_fetch_assoc($rp)){ echo "<option value='{$p['id']}'>{$p['nom']}</option>"; } ?>
    </select>

    Servicio:
    <select name="id_servicio" required>
        <option value="">-- Selecciona --</option>
        <?php while($s=mysqli_fetch_assoc($rs)){ echo "<option value='{$s['id']}'>{$s['nombre']}</option>"; } ?>
    </select>

    Médico:
    <select name="medico" required>
        <option value="">-- Selecciona --</option>
        <option value="Dr Juan Ramirez">Dr Juan Ramirez</option>
        <option value="Dr Saul Salcedo">Dr Saul Salcedo</option>
    </select>

    Fecha:
    <input type="date" name="fecha" required>

    Hora:
    <input type="time" name="hora" required>

    Notas:
    <textarea name="notas"></textarea>

    <input type="submit" value="Guardar Cita">
</form>

</body>
</html>

