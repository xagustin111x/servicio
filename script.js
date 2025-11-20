document.getElementById('BotonEnviar').addEventListener('click', function(event) {
    const email = document.querySelector('input[name="email"]').value;
    const password = document.querySelector('input[name="password"]').value;

    if (!email || !password) {
        alert('Por favor, completa todos los campos.');
        event.preventDefault();
    }
});
