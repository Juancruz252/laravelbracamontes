@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')

@php( $dashboard_url = View::getSection('dashboard_url') ?? config('adminlte.dashboard_url', 'home') )

@if (config('adminlte.use_route_url', false))
    @php( $dashboard_url = $dashboard_url ? route($dashboard_url) : '' )
@else
    @php( $dashboard_url = $dashboard_url ? url($dashboard_url) : '' )
@endif

@php
    $isDark = request()->cookie('dark-mode') === 'true';
    $logo = $isDark
        ? 'vendor/adminlte/dist/img/Logo_Auditoria.png'
        : 'vendor/adminlte/dist/img/Logo_Auditoria.png';
@endphp

<a href="{{ $dashboard_url }}" class="brand-link {{ config('adminlte.classes_brand') }}">

<img id="logoXL"
     src="{{ asset($logo) }}"
     alt="Logo Auditoría & Asesoría Bracamonte"
     class="brand-image"
     height="40">

</a>
