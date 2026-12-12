// Toasts informativos de GestiónPro.
// Cualquier elemento con data-toast="texto" muestra ese texto al pasar el mouse
// o al llegar con la tecla Tab. Los mensajes del servidor (guardado, error) también salen como toast.

(function () {
    const contenedor = document.getElementById('toasts');
    let toastAyuda = null;
    let temporizador = null;

    function crearToast(texto, tipo) {
        const toast = document.createElement('div');
        toast.className = 'toast toast-' + tipo;
        toast.textContent = texto;
        contenedor.appendChild(toast);
        // Pequeña pausa para que se vea la animación de entrada.
        requestAnimationFrame(() => toast.classList.add('visible'));
        return toast;
    }

    function quitarToast(toast) {
        if (!toast) return;
        toast.classList.remove('visible');
        setTimeout(() => toast.remove(), 250);
    }

    // Toast de ayuda: solo uno a la vez.
    function mostrarAyuda(texto) {
        clearTimeout(temporizador);
        if (toastAyuda && toastAyuda.textContent === texto) return;
        quitarToast(toastAyuda);
        toastAyuda = crearToast(texto, 'info');
    }

    function ocultarAyuda() {
        clearTimeout(temporizador);
        temporizador = setTimeout(() => {
            quitarToast(toastAyuda);
            toastAyuda = null;
        }, 1200);
    }

    document.querySelectorAll('[data-toast]').forEach((elemento) => {
        elemento.addEventListener('mouseenter', () => mostrarAyuda(elemento.dataset.toast));
        elemento.addEventListener('focus', () => mostrarAyuda(elemento.dataset.toast));
        elemento.addEventListener('mouseleave', ocultarAyuda);
        elemento.addEventListener('blur', ocultarAyuda);
    });

    // Mensaje que viene del servidor después de guardar, entrar o salir.
    const mensaje = document.querySelector('[data-mensaje-texto]');
    if (mensaje) {
        const toast = crearToast(mensaje.dataset.mensajeTexto, mensaje.dataset.mensajeTipo);
        setTimeout(() => quitarToast(toast), 5000);
    }

    // Botón del ojo en el login: muestra u oculta la contraseña.
    const botonClave = document.querySelector('.ver-clave');
    if (botonClave) {
        const campo = document.getElementById('clave');
        botonClave.addEventListener('click', () => {
            const oculto = campo.type === 'password';
            campo.type = oculto ? 'text' : 'password';
            botonClave.setAttribute('aria-label', oculto ? 'Ocultar contraseña' : 'Mostrar contraseña');
        });
    }
})();
