<?php
session_start();
if(!isset($_SESSION["usuario"]) || $_SESSION["rol"] != "paciente"){
    header("Location: index.php");
    exit;
}

include("conexion.php");

$id_usuario = $_SESSION["id_usuario"];
$sql = "SELECT * FROM pacientes WHERE id_usuario=$id_usuario";
$r = mysqli_query($conexion, $sql);
$pac = mysqli_fetch_assoc($r);
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Portal del Paciente</title>

<link rel="stylesheet" href="estilo.css">

<link rel="stylesheet" href="vendor/lib/fontawesome-free_v5.15.4/css/all.min.css">

<style>
body{
    margin:0;
    font-family: Arial, Helvetica, sans-serif;
    background:white;
}

.layout{
    display:flex;
    margin-top:20px;
}

.side-menu{
    width:320px;
    padding:25px;
}

.title-section{
    font-size:28px;
    margin-bottom:20px;
    color:#333;
    font-weight:bold;
    display:flex;
    align-items:center;
    gap:10px;
}

.menu-btn{
    display:block;
    padding:22px;
    margin-bottom:18px;
    font-size:20px;
    font-weight:bold;
    color:white;
    border-radius:8px;
    text-decoration:none;
    text-align:center;
}

.petroleo{ background:#006b75; }
.hielo{ background:#6fc9ff; }

.menu-btn:hover{ opacity:.85; }

.content{
    flex:1;
    text-align:center;
    padding-top:30px;
}

.bienvenida{
    font-size:36px;
    font-weight:bold;
    color:#008a9a;
    margin-bottom:20px;
}

.content img{
    width:380px;
    margin-bottom:20px;
}

.subtitulo{
    font-size:28px;
    color:#008a9a;
    margin-top:15px;
}
</style>

</head>
<body>

<div class="header">Portal del Paciente</div>

<div class="layout">

    <div class="side-menu">

        <div class="title-section">
            <i class="fas fa-bars"></i>
            Mi menú
        </div>

        <a href="paciente_datos.php" class="menu-btn petroleo">Mis datos</a>
        <a href="paciente_citas.php" class="menu-btn hielo">Mis citas</a>
        <a href="logout.php" class="menu-btn petroleo">Cerrar sesión</a>

    </div>

    <div class="content">

        <div class="bienvenida">
            Bienvenido(a)
            <?php echo $pac ? $pac["nombre"]." ".$pac["apellidos"] : $_SESSION["usuario"]; ?>
        </div>

        <img src="paciente.jpg" alt="Imagen" />

        <div class="subtitulo">Tu información y tus citas</div>

    </div>

</div>

</body>
</html>
