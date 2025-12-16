<?php
session_start();
include 'config/db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $clave = $_POST['clave'];

    $sql = "SELECT * FROM usuarios WHERE usuario = '$usuario' AND clave = '$clave'";
    $resultado = mysqli_query($conn, $sql);

    if (mysqli_num_rows($resultado) == 1) {
        $_SESSION['usuario'] = $usuario;
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Usuario o clave incorrectos";
    }
}
?>

<form method="POST">
  <input type="text" name="usuario" placeholder="Usuario" required>
  <input type="password" name="clave" placeholder="Clave" required>
  <button type="submit">Ingresar</button>
</form>
<?php if (isset($error)) echo "<p>$error</p>"; ?>