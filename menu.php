<?php
session_start();
if(!isset($_SESSION["usuario"])){
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Menú Principal</title>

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
    font-size:40px;
    font-weight:bold;
    color:#008a9a;
    margin-bottom:20px;
}

.content img{
    width:380px;
    margin-bottom:20px;
}
</style>

</head>
<body>

<div class="header">Consultorio Médico</div>

<div class="layout">

    <div class="side-menu">

        <div class="title-section">
            <i class="fas fa-bars"></i>
            Menú
        </div>

        <a href="pacientes/lista.php" class="menu-btn petroleo">Pacientes</a>
        <a href="citas/lista.php" class="menu-btn hielo">Citas</a>
        <a href="cambiar_clave.php" class="menu-btn petroleo">Cambiar Contraseña</a>
        <a href="logout.php" class="menu-btn hielo">Cerrar Sesión</a>

    </div>

    <div class="content">

        <div class="bienvenida">
            Bienvenido, <?php echo $_SESSION["usuario"]; ?>
        </div>

        <img src="calendario.jpg" alt="Calendario">

        <div class="bienvenida" style="font-size:32px;">
            Citas y Pacientes
        </div>

    </div>

</div>

</body>
</html>