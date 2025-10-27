@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')

@php
    // Definir la URL del dashboard correctamente antes de usarla
    $dashboard_url = View::getSection('dashboard_url') ?? config('adminlte.dashboard_url', 'home');

    if (config('adminlte.use_route_url', false)) {
        $dashboard_url = $dashboard_url ? route($dashboard_url) : '';
    } else {
        $dashboard_url = $dashboard_url ? url($dashboard_url) : '';
    }

    // Detectar modo oscuro desde la cookie
    $isDark = request()->cookie('dark-mode') === 'true';
    $logo = $isDark
        ? 'vendor/adminlte/dist/img/Logo_Auditoria.png'
        : 'vendor/adminlte/dist/img/Logo_Auditoria.png';
@endphp

<a href="{{ $dashboard_url }}" class="brand-link {{ config('adminlte.classes_brand') }}" 
   style="display: flex; align-items: center; gap: 10px;">
    <img id="logoXS"
         src="{{ asset($logo) }}"
         alt="Logo Auditoría & Asesoría Bracamonte"
         class="brand-image img-circle elevation-3"
         style="opacity: .8; height: 40px; width: 40px;">
    <div class="brand-text font-weight-light {{ config('adminlte.classes_brand_text') }}" 
         style="line-height: 1.2; font-size: 1.1rem;">
        <span style="display:block; font-weight:500;">Auditoría & Asesoría</span>
        <strong style="font-size: 1.1rem;">Bracamonte</strong>
    </div>
</a>
