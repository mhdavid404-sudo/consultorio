<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit;
}

$usuario  = $_POST["usuario"] ?? "";
$pass_md5 = md5($_POST["password"] ?? "");
$recordar = isset($_POST["recordar"]);

$sql = "SELECT id, usuario, rol 
        FROM usuarios 
        WHERE usuario='$usuario' 
          AND password='$pass_md5'
        LIMIT 1";

$r = mysqli_query($conexion, $sql);

if (!$r) {
    echo "Error en la consulta: " . mysqli_error($conexion);
    exit;
}

if (mysqli_num_rows($r) == 1) {

    $f = mysqli_fetch_assoc($r);

    $_SESSION["usuario"]    = $f["usuario"];
    $_SESSION["id_usuario"] = $f["id"];
    $_SESSION["rol"]        = $f["rol"];

    if ($recordar) {
        setcookie("usuario", $f["usuario"], time() + (60*60*24*30), "/");
    } else {
        setcookie("usuario", "", time() - 3600, "/");
    }

    header("Location: " . ($_SESSION["rol"] == "paciente" ? "menu_paciente.php" : "menu.php"));
    exit;

} else {
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <title>Login</title>

        <link rel="stylesheet" href="vendor/lib/sweetalert2_v11.11.1/sweetalert2.min.css">
        <script src="vendor/lib/sweetalert2_v11.11.1/sweetalert2.min.js"></script>

    </head>
    <body>

    <script>
        Swal.fire({
            icon: "error",
            title: "Datos incorrectos",
            text: "El usuario o contraseña no coinciden",
            confirmButtonText: "Intentar de nuevo"
        }).then(() => {
            window.location = "index.php";
        });
    </script>

    </body>
    </html>
    <?php
}
?>
