
<?php
session_start();
if(!isset($_SESSION["usuario"])){ header("Location: ../index.php"); exit; }
include("../conexion.php");

$busca = isset($_GET["q"]) ? trim($_GET["q"]) : "";
$w = $busca !== "" 
    ? " WHERE nombre LIKE '%$busca%' 
        OR apellidos LIKE '%$busca%' 
        OR alergias LIKE '%$busca%' 
        OR padecimientos LIKE '%$busca%'" 
    : "";
$sql = "SELECT * FROM pacientes $w ORDER BY id DESC";
$r = mysqli_query($conexion, $sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Pacientes</title>
<link rel="stylesheet" href="../estilo.css">
</head>
<body>
<div class="header">Pacientes </div>
<a href="../menu.php"> Menú</a> | <a href="agregar.php"> Agregar Paciente</a>

<form method="GET" style="width:90%;margin:15px auto;background:#fff;padding:12px;border-radius:8px">
    Buscar (nombre, apellidos, alergias, padecimientos):
    <input type="text" name="q" value="<?php echo htmlspecialchars($busca); ?>">
    <input type="submit" value="Buscar">
</form>

<table>
<tr>
    <th>ID</th>
    <th>Nombre</th>
    <th>Sexo</th>
    <th>Edad</th>
    <th>Peso (kg)</th>
    <th>Altura (cm)</th>
    <th>Alergias</th>
    <th>Padecimientos</th>
    <th>Acciones</th>
</tr>
<?php while($f = mysqli_fetch_assoc($r)){ ?>
<tr>
    <td><?php echo $f["id"]; ?></td>
    <td><?php echo $f["nombre"]." ".$f["apellidos"]; ?></td>
    <td><?php echo $f["sexo"]; ?></td>
    <td><?php echo $f["edad"]; ?></td>
    <td><?php echo $f["peso"]; ?></td>
    <td><?php echo $f["altura"]; ?></td>
    <td><?php echo $f["alergias"]; ?></td>
    <td><?php echo $f["padecimientos"]; ?></td>
    <td>
        <a href="editar.php?id=<?php echo $f["id"]; ?>"> Editar</a> |
        <a href="eliminar.php?id=<?php echo $f["id"]; ?>" onclick="return confirm('¿Eliminar paciente?');"> Eliminar</a>
    </td>
</tr>
<?php } ?>
</table>
</body>
</html>