<?php
require_once 'conexion.php';

// Solo procesar POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Limpiar entradas
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $cedula = trim($_POST['cedula']);
    $correo = trim($_POST['correo']);
    $password = $_POST['password'];
    $confirmar = $_POST['confirmar'];
    $cargo = $_POST['cargo'];

    $errores = [];

    // Validaciones básicas
    if (empty($nombre) || empty($apellido) || empty($cedula) || empty($correo) || empty($password) || empty($confirmar) || empty($cargo)) {
        $errores[] = "Todos los campos son obligatorios.";
    }
    if ($password !== $confirmar) $errores[] = "Las contraseñas no coinciden.";
    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) $errores[] = "Correo inválido.";
    if (!in_array($cargo, ['Director', 'Administrativo', 'Docente'])) $errores[] = "Cargo inválido.";

    // Verificar que no exista cédula o correo
    $check_stmt = $conn->prepare("SELECT id FROM usuarios WHERE cedula = ? OR correo = ?");
    $check_stmt->bind_param("ss", $cedula, $correo);
    $check_stmt->execute();
    $check_stmt->store_result();
    if ($check_stmt->num_rows > 0) {
        $errores[] = "El correo o cédula ya está registrado.";
    }
    $check_stmt->close();

    // Si no hay errores, insertar
    if (empty($errores)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO usuarios (nombre, apellido, cedula, correo, password, cargo, fecha_creacion) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssssss", $nombre, $apellido, $cedula, $correo, $hash, $cargo);

        if ($stmt->execute()) {
            echo "Usuario registrado exitosamente.";
        } else {
            echo "Error al registrar: " . $stmt->error;
        }
        $stmt->close();
    } else {
        echo implode("<br>", $errores);
    }
}

$conn->close();
?>
