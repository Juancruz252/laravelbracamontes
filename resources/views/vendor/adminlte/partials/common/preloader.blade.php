@php
    // Detecta si el modo oscuro está activado al cargar la página
    $isDark = request()->cookie('dark-mode') === 'true';
    $logo = $isDark
        ? 'vendor/adminlte/dist/img/Logo_Auditoria_White.png'  // modo oscuro → logo blanco
        : 'vendor/adminlte/dist/img/Logo_Auditoria.png';       // modo claro → logo normal
@endphp

<div class="preloader flex-column justify-content-center align-items-center">
    <img id="preloaderLogo"
         src="{{ asset($logo) }}"
         class="pulse-glow"
         alt="{{ config('adminlte.preloader.img.alt', 'Logo_Auditoria') }}"
         width="{{ config('adminlte.preloader.img.width', 60) }}"
         height="{{ config('adminlte.preloader.img.height', 60) }}">
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const logo = document.getElementById('preloaderLogo');

        // Define las rutas de las imágenes
        const logoClaro = "{{ asset('vendor/adminlte/dist/img/Logo_Auditoria.png') }}";
        const logoOscuro = "{{ asset('vendor/adminlte/dist/img/Logo_Auditoria_White.png') }}";

        // Función para actualizar el logo según el modo
        const actualizarLogo = () => {
            const isDark = document.documentElement.classList.contains('dark-mode');
            logo.src = isDark ? logoOscuro : logoClaro;
        };

        // Ejecuta al cargar
        actualizarLogo();

        // Observa los cambios de clase (cuando se cambia de modo)
        const observer = new MutationObserver(() => {
            actualizarLogo();
        });

        // Observa el atributo "class" del <html> o del <body> (dependiendo de tu tema)
        observer.observe(document.documentElement, { attributes: true, attributeFilter: ['class'] });
    });
</script>