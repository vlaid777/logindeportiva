document.getElementById('crearCuentaForm').addEventListener('submit', function(e) {
  e.preventDefault(); // Evita que recargue la página

  const formData = new FormData(this);
  const mensaje = document.getElementById('mensajeCrear');
  mensaje.style.color = "red";
  mensaje.textContent = "Procesando...";

  fetch('../backend/registro.php', {
    method: 'POST',
    body: formData
  })
  .then(response => response.text())
  .then(data => {
    mensaje.innerHTML = data;
    // Si el registro fue exitoso, podemos cambiar el color del mensaje
    if(data.toLowerCase().includes("exitosamente")) mensaje.style.color = "green";
    // Limpiar formulario si se registró correctamente
    if(data.toLowerCase().includes("exitosamente")) this.reset();
  })
  .catch(error => {
    mensaje.textContent = "Error en la conexión.";
    console.error(error);
  });
});