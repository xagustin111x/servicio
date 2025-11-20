document.getElementById('BotonEnvio').addEventListener('click', function(event) {
    const password = document.querySelector('input[name="password"]').value;
    const confirmarPassword = document.querySelector('input[name="confirmar_password"]').value;
    if (password !== confirmarPassword) {
        alert('Las contraseñas no coinciden.');
        event.preventDefault();
    }
});