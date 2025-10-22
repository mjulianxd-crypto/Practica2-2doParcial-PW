
<?php
session_start();

    // Si ya hay sesión, ir a inicio.php
    if (isset($_SESSION["acceso"])) {
        header("Location: inicio.php");
        exit();
    }

    // Si hay cookie, crear sesión y redirigir una sola vez
    if (isset($_COOKIE["usuarioRecordado"]) && !isset($_SESSION["redirigido"])) {
        $_SESSION["acceso"] = true;
        $_SESSION["redirigido"] = true; // evita bucle
        header("Location: inicio.php");
        exit();
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

    <h2>Iniciar sesión</h2>

    <form method="POST">
        Usuario: <input type="text" name="usuario"><br><br>
        Contraseña: <input type="password" name="contrasena"><br><br>
        <input type="checkbox" name="recordar"> Recuérdame<br><br>
        <input type="submit" value="INGRESAR">
</form>

</body>
</html>

<?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $usuario = $_POST["usuario"];
        $contrasena = $_POST["contrasena"];

        if ($usuario == "admin" && $contrasena == "1234") {
            $_SESSION["acceso"] = true;

            if (isset($_POST["recordar"])) {
                setcookie("usuarioRecordado", "admin", time() + 60*5); // 5 min
            }

            header("Location: inicio.php");
            exit();
        } else {
            header("Location: error.php");
            exit();
        }
}
?>
