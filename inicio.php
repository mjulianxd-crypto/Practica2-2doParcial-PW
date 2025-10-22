
<?php
    session_start();

    // Si no hay acceso y no hay cookie, regresamos a login.php
    if (!isset($_SESSION["acceso"]) && !isset($_COOKIE["usuarioRecordado"])) {
        header("Location: login.php");
        exit();
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inicio</title>
</head>
<body>

    <h2>Bienvenido</h2>

    <form method="POST">
    <input type="submit" name="cerrar" value="Cerrar sesión">
</form>

</body>
</html>

<?php
    if (isset($_POST["cerrar"])) {
        // Elimina sesión
        session_unset();
        session_destroy();

        // Elimina cookie si existía
        setcookie("usuarioRecordado", "", time() - 3600);

        header("Location: login.php");
        exit();
}
?>
