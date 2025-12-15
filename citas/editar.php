<?php
session_start();
if(!isset($_SESSION["usuario"])){ header("Location: ../index.php"); exit; }
include("../conexion.php");
$id=$_GET["id"];
$c=mysqli_query($conexion,"SELECT * FROM citas WHERE id=$id");
$ci=mysqli_fetch_assoc($c);
$rp = mysqli_query($conexion,"SELECT id, CONCAT(nombre,' ',apellidos) AS nom FROM pacientes ORDER BY nom ASC");
$rs = mysqli_query($conexion,"SELECT id, nombre FROM servicios ORDER BY nombre ASC");
?>
<!DOCTYPE html>
<html lang="es">
<head><meta charset="UTF-8"><title>Editar Cita</title><link rel="stylesheet" href="../estilo.css"></head>
<body>
<div class="header">Editar Cita </div>
<a href="lista.php"> Regresar</a><br><br>
<form action="actualizar.php" method="POST">
    <input type="hidden" name="id" value="<?php echo $ci['id']; ?>">
    Paciente:
    <select name="id_paciente" required>
        <?php while($p=mysqli_fetch_assoc($rp)){
            $sel = $p['id']==$ci['id_paciente']?'selected':'';
            echo "<option value='{$p['id']}' $sel>{$p['nom']}</option>";
        } ?>
    </select>
    Servicio:
    <select name="id_servicio" required>
        <?php while($s=mysqli_fetch_assoc($rs)){
            $sel = $s['id']==$ci['id_servicio']?'selected':'';
            echo "<option value='{$s['id']}' $sel>{$s['nombre']}</option>";
        } ?>
    </select>
     Médico:
    <select name="medico" required>
        <option value="">-- Selecciona --</option>
        <option value="Dr Juan Ramirez">Dr Juan Ramirez</option>
        <option value="Dr Saul Salcedo">Dr Saul Salcedo</option>
    </select>
    Fecha: <input type="date" name="fecha" value="<?php echo $ci['fecha']; ?>" required>
    Hora: <input type="time" name="hora" value="<?php echo $ci['hora']; ?>" required>
    Estado:
    <select name="estado">
        <option <?php if($ci['estado']=='Agendada') echo 'selected'; ?>>Agendada</option>
        <option <?php if($ci['estado']=='Atendida') echo 'selected'; ?>>Atendida</option>
        <option <?php if($ci['estado']=='Cancelada') echo 'selected'; ?>>Cancelada</option>
    </select>
    Notas: <textarea name="notas"><?php echo $ci['notas']; ?></textarea>
    <input type="submit" value="Actualizar Cita">
</form>
</body>
</html>
