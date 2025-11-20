<?php
include 'backend/conexion.php';


// === Procesar registro en el servidor ===
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $conn->real_escape_string($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $apellido = $conn->real_escape_string($_POST['apellido']);
    $dni = $conn->real_escape_string($_POST['dni']);
    $grado = intval($_POST['grado']);
    $ca = intval($_POST['ca']);

    // Verificar que el correo no esté duplicado
    $check = $conn->prepare("SELECT usuario_id FROM usuarios WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<script>alert('El correo ya está registrado.'); window.history.back();</script>";
        exit;
    }

    // Insertar usuario
    $stmt = $conn->prepare("INSERT INTO usuarios (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $email, $password);

    if ($stmt->execute()) {
        $usuario_id = $conn->insert_id;

        // Insertar aspirante vinculado
        $stmt2 = $conn->prepare("INSERT INTO aspirantes (usuario_id, nombre, apellido, dni, grado, Ca) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt2->bind_param("isssii", $usuario_id, $nombre, $apellido, $dni, $grado, $ca);

        if ($stmt2->execute()) {
          // Alerta y vuelta a la pagina anterior
            echo "<script>alert('✅ Registro exitoso.'); window.location='pagina.html';</script>";
        } else {
            echo "<p>Error al registrar aspirante: " . $conn->error . "</p>";
        }
    } else {
        echo "<p>Error al registrar usuario: " . $conn->error . "</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Registro de Aspirante</title>
<style>
body {
  font-family: Arial, sans-serif;
  background-color: #f0f0f0;
  padding: 20px;
}
form {
  background-color: #fff;
  padding: 20px;
  border-radius: 10px;
  max-width: 500px;
  margin: 0 auto;
  box-shadow: 0 0 10px rgba(0,0,0,0.2);
}
label { font-weight: bold; }
input, select {
  width: 100%;
  padding: 10px;
  margin: 5px 0 15px;
  border: 1px solid #ccc;
  border-radius: 5px;
  transition: border-color 0.3s, box-shadow 0.3s;
}
input:focus, select:focus {
  outline: none;
  border-color: #007bff;
  box-shadow: 0 0 5px #007bff;
}
input.valid, select.valid {
  border-color: #28a745;
  box-shadow: 0 0 5px #28a745;
}
input.invalid, select.invalid {
  border-color: #dc3545;
  box-shadow: 0 0 5px #dc3545;
}
button {
  background-color: #007bff;
  color: white;
  padding: 10px 20px;
  border: none;
  border-radius: 5px;
  cursor: pointer;
}
button:hover { background-color: #0056b3; }
.error { color: red; font-size: 0.9em; }
/* Botón Volver */
      .btn-volver {
          position: fixed;
          top: 20px;
          left: 20px;
          background-color: #007bff;
          color: #fff;
          padding: 10px 15px;
          border-radius: 5px;
          text-decoration: none;
          font-weight: bold;
      }
      .btn-volver:hover {
          background-color: #0056b3;
      }
</style>

<script>
// === VALIDACIÓN EN TIEMPO REAL ===
document.addEventListener("DOMContentLoaded", () => {
  const form = document.forms["registroForm"];
  const email = form["email"];
  const password = form["password"];
  const confirm = form["confirm"];
  const dni = form["dni"];

  // Validar email (formato simple)
  email.addEventListener("input", () => {
    const emailRegex = /^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/;
    validarCampo(email, emailRegex.test(email.value));
  });

  // Validar contraseña
  confirm.addEventListener("input", () => {
    validarCampo(confirm, confirm.value === password.value);
  });
  password.addEventListener("input", () => {
    validarCampo(password, password.value.length >= 6);
  });

  // Validar DNI (exactamente 8 números)
  dni.addEventListener("input", () => {
    const dniRegex = /^[0-9]{8}$/;
    validarCampo(dni, dniRegex.test(dni.value));
  });

  // Función para marcar campo como válido o inválido
  function validarCampo(campo, esValido) {
    if (esValido) {
      campo.classList.add("valid");
      campo.classList.remove("invalid");
    } else {
      campo.classList.add("invalid");
      campo.classList.remove("valid");
    }
  }
});

// === VALIDACIÓN FINAL AL ENVIAR ===
function validarFormulario() {
  const form = document.forms["registroForm"];
  const password = form["password"].value;
  const confirm = form["confirm"].value;
  const dni = form["dni"].value;

  if (password !== confirm) {
    alert("⚠️ Las contraseñas no coinciden.");
    return false;
  }

  const dniRegex = /^[0-9]{8}$/;
  if (!dniRegex.test(dni)) {
    alert("⚠️ El DNI debe tener exactamente 8 números.");
    return false;
  }

  return true;
}
</script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
</head>
<body>
   <main>
     <button onclick="window.history.back()" style="background:#007BFF;border:none;padding:10px 15px;border-radius:10px;cursor:pointer;color:white;font-size:20px;">
    <i class="fa-solid fa-house"></i>
</button>
  </main>

<h2>Registro de Aspirante</h2>

<form name="registroForm" method="POST" action="" onsubmit="return validarFormulario()">
  <label>Email:</label>
  <input type="email" name="email" required>

  <label>Contraseña:</label>
  <input type="password" name="password" placeholder="Mínimo 6 caracteres" required>

  <label>Confirmar Contraseña:</label>
  <input type="password" name="confirm" required>

  <label>Nombre:</label>
  <input type="text" name="nombre" required>

  <label>Apellido:</label>
  <input type="text" name="apellido" required>

  <label>DNI:</label>
  <input type="text" name="dni" maxlength="8" required>

  <label>Grado:</label>
  <select name="grado" required>
    <option value="">-- Seleccionar Grado --</option>
    <?php
      $grados = $conn->query("SELECT id_grado, descripcion FROM grado ORDER BY descripcion");
      while ($g = $grados->fetch_assoc()) {
        echo "<option value='{$g['id_grado']}'>{$g['descripcion']}</option>";
      }
    ?>
  </select>

  <label>Compañía (Ca):</label>
  <select name="ca" required>
    <option value="">-- Seleccionar Compañía --</option>
    <?php
      $cas = $conn->query("SELECT id_compañias, descripcion FROM compañias ORDER BY descripcion");
      while ($c = $cas->fetch_assoc()) {
        echo "<option value='{$c['id_compañias']}'>{$c['descripcion']}</option>";
      }
    ?>
  </select>

  <button type="submit">Registrar</button>
</form>

</body>
</html>
