<?php
session_start();
if(!isset($_SESSION["usuario"])){
    header("Location: ../index.php");
    exit;
}
include("../conexion.php");

$sql = "SELECT c.*, p.nombre, p.apellidos, s.nombre AS servicio
        FROM citas c
        JOIN pacientes p ON p.id=c.id_paciente
        JOIN servicios s ON s.id=c.id_servicio
        ORDER BY c.fecha DESC, c.hora DESC, c.id DESC";
$r = mysqli_query($conexion,$sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Todas las Citas</title>

    <link rel="stylesheet" href="../estilo.css">
    <link rel="stylesheet" href="../vendor/lib/fontawesome-free_v5.15.4/css/all.min.css">
</head>
<body>

<div class="header">Todas las Citas</div>

<a href="../menu.php">Menú</a> |
<a href="agregar.php">Agendar Cita</a>
<br><br>

<table>
<tr>
    <th>ID</th>
    <th>Fecha</th>
    <th>Hora</th>
    <th>Paciente</th>
    <th>Servicio</th>
    <th>Médico</th>
    <th>Estado</th>
    <th>Acciones</th>
</tr>

<?php while($f=mysqli_fetch_assoc($r)){ ?>
<tr>
    <td><?php echo (int)$f["id"]; ?></td>
    <td><?php echo htmlspecialchars($f["fecha"]); ?></td>
    <td><?php echo htmlspecialchars($f["hora"]); ?></td>
    <td><?php echo htmlspecialchars($f["nombre"]." ".$f["apellidos"]); ?></td>
    <td><?php echo htmlspecialchars($f["servicio"]); ?></td>
    <td><?php echo htmlspecialchars($f["medico"]); ?></td>
    <td><?php echo htmlspecialchars($f["estado"]); ?></td>

    <td>
        <a href="editar.php?id=<?php echo (int)$f['id']; ?>" title="Editar">
            <i class="fas fa-edit action-icon icon-edit"></i>
        </a> |

        <a href="atender.php?id=<?php echo (int)$f['id']; ?>" title="Atender">
            <i class="fas fa-user-md action-icon icon-atender"></i>
        </a> |

        <a href="ticket.php?id=<?php echo (int)$f['id']; ?>" target="_blank" title="Receta">
            <i class="fas fa-prescription-bottle-alt action-icon icon-receta"></i>
        </a> |

        <a href="eliminar.php?id=<?php echo (int)$f['id']; ?>"
           title="Eliminar"
           onclick="return confirm('¿Eliminar cita ID <?php echo (int)$f['id']; ?>\\nPaciente: <?php echo addslashes($f['nombre'].' '.$f['apellidos']); ?>\\nFecha: <?php echo $f['fecha']; ?> <?php echo $f['hora']; ?> ?');">
            <i class="fas fa-trash-alt action-icon icon-delete"></i>
        </a>
    </td>
</tr>
<?php } ?>

</table>

</body>
</html>


