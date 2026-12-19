@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp
@php defined('THEME_VERSION') or define('THEME_VERSION', 'v2612.0.1') @endphp
@php defined('FOTO_TIDAK_TERSEDIA') or define('FOTO_TIDAK_TERSEDIA', theme_config('foto_tidak_tersedia') ? base_url(theme_config('foto_tidak_tersedia')) : asset('images/404-image-not-found.jpg')) @endphp
@php $desa_title =  ucwords(setting('sebutan_desa')) . ' '. $desa['nama_desa'] . ' '. ucwords(setting('sebutan_kecamatan')) . ' '. $desa['nama_kecamatan'] . ' '. ucwords(setting('sebutan_kabupaten')) . ' '. $desa['nama_kabupaten']; @endphp

<meta http-equiv="encoding" content="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name='viewport' content='width=device-width, initial-scale=1' />
<meta name='google' content='notranslate' />
<meta name='theme' content='Natra' />
<meta name='designer' content='Ariandi Ryan Kahfi, S.Pd.' />
<meta name='theme:designer' content='Ariandi Ryan Kahfi, S.Pd.' />
<meta name='theme:version' content='{{ THEME_VERSION }}' />
<meta name="keywords" content="{{ setting('website_title') . ' ' . $desa_title }}" />
<meta property="og:site_name" content="{{ $desa_title }}" />
<meta property="og:type" content="article" />
<meta property="fb:app_id" content="147912828718">
<title>
    @if ($single_artikel['judul'] == '')
        {{ setting('website_title') . ' ' . $desa_title }}
    @else
        {{ $single_artikel['judul'] . ' - ' . ucwords(setting('sebutan_desa')) . ' ' . $desa['nama_desa'] }}
    @endif
</title>

<link rel="shortcut icon" href="{{ favico_desa() }}" />
<link rel="stylesheet" href="{{ theme_asset('css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/font-awesome.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/animate.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/slick.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/theme.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/style.min.css') }}">
{{-- FontAwesome sudah dimuat dari assets core (4.7.0, identik) — tidak diulang di sini. --}}
<link rel="stylesheet" href="{{ asset('css/leaflet.css') }}" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" />
<link rel="stylesheet" href="{{ asset('css/mapbox-gl.css') }}" />
<link rel="stylesheet" href="{{ asset('css/peta.css') }}">
<link rel="stylesheet" href="{{ asset('bootstrap/css/dataTables.bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ theme_asset('css/custom.css') }}">
@stack('styles')
@if (isset($single_artikel))
    <meta property="og:title" content="{{ htmlspecialchars($single_artikel['judul']) }}" />
    <meta property="og:url" content="{{ current_url() }}" />
    <meta property="og:image:width" content="1200" />
    <meta property="og:image:height" content="630" />
    <meta property="og:image" content="{{ site_url('og-image/' . $single_artikel['gambar']) }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:description" content="{{ potong_teks($single_artikel['isi'], 300) }} ..." />
@else
    <meta property="og:title" content="{{ $desa_title }}" />
    <meta property="og:url" content="{{ site_url() }}" />
    <meta property="og:description" content="{{ setting('website_title') . ' ' . $desa_title }}" />
@endif
<script type="application/x-javascript"> addEventListener("load", function() { setTimeout(hideURLbar, 0); }, false); function hideURLbar(){ if (window.scrollY == 0) window.scrollTo(0,1); } </script>
<script src="{{ theme_asset('js/jquery.min.js') }}"></script>
<script language='javascript' src="{{ asset('front/js/jquery.cycle2.min.js') }}"></script>
<script language='javascript' src="{{ asset('front/js/jquery.cycle2.carousel.js') }}"></script>
<script src="{{ theme_asset('js/bootstrap.min.js') }}"></script>
<script src="{{ asset('js/leaflet.js') }}"></script>
<script src="{{ asset('front/js/layout.js') }}"></script>
<script src="{{ asset('front/js/jquery.colorbox.js') }}"></script>
<script src="{{ asset('js/leaflet-providers.js') }}"></script>
<script src="{{ asset('js/mapbox-gl.js') }}"></script>
<script src="{{ asset('js/leaflet-mapbox-gl.js') }}"></script>
<script src="{{ asset('js/peta.js') }}"></script>
<script src="{{ asset('bootstrap/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('bootstrap/js/dataTables.bootstrap.min.js') }}"></script>
@include('core::admin.layouts.components.validasi_form', ['web_ui' => true])
<script>
    var BASE_URL = '{{ base_url() }}';
    var SITE_URL = '{{ site_url() }}';
    var setting = @json(setting());
    var config = @json(identitas());
</script>
<script src="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
@include('theme::commons.style')
@if (theme_config('jam', true))
    <script type="text/javascript">
        window.setTimeout("renderDate()", 1);
        days = new Array("Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jum'at", "Sabtu");
        months = new Array("Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

        function renderDate() {
            var mydate = new Date();
            var year = mydate.getYear();
            if (year < 2000) {
                if (document.all)
                    year = "19" + year;
                else
                    year += 1900;
            }
            var day = mydate.getDay();
            var month = mydate.getMonth();
            var daym = mydate.getDate();
            if (daym < 10)
                daym = "0" + daym;
            var hours = mydate.getHours();
            var minutes = mydate.getMinutes();
            var seconds = mydate.getSeconds();
            if (hours <= 9)
                hours = "0" + hours;
            if (minutes <= 9)
                minutes = "0" + minutes;
            if (seconds <= 9)
                seconds = "0" + seconds;
            $('#jam').html('<b class="white">' + days[day] + ", " + daym + " " + months[month] + " " + year + "<br>" + hours + " : " + minutes + " : " + seconds + '</b>');
            setTimeout("renderDate()", 1000)
        }
    </script>
@endif
<div id="fb-root"></div>
<script async defer crossorigin="anonymous" src="https://connect.facebook.net/id_ID/sdk.js#xfbml=1&version=v3.2&appId=147912828718&autoLogAppEvents=1"></script>

<!-- lazy load images -->
<script src="{{ theme_asset('js/yall/yall.min.js') }}"></script>

<style>
    /* ===== NATRA MODERN CSS (inline) ===== */
    :root {
        --natra-primary: #4f46e5;
        --natra-primary-dark: #4338ca;
        --natra-primary-light: #eef2ff;
        --natra-primary-hover: #3730a3;
        --natra-accent: #10b981;
        --natra-accent-hover: #059669;
        --natra-accent-light: #d1fae5;
        --natra-gray-50: #f8fafc;
        --natra-gray-100: #f1f5f9;
        --natra-gray-200: #e2e8f0;
        --natra-gray-300: #cbd5e1;
        --natra-gray-500: #64748b;
        --natra-gray-700: #334155;
        --natra-gray-900: #0f172a;
        --natra-success: #10b981;
        --natra-warning: #f59e0b;
        --natra-danger: #ef4444;
        --natra-info: #3b82f6;
        --natra-radius: 10px;
        --natra-radius-sm: 6px;
        --natra-radius-lg: 16px;
        --natra-shadow: 0 4px 6px -1px rgba(0,0,0,0.06), 0 2px 4px -1px rgba(0,0,0,0.03);
        --natra-shadow-lg: 0 10px 15px -3px rgba(0,0,0,0.07), 0 4px 6px -2px rgba(0,0,0,0.04);
        --natra-transition: 0.25s ease;
    }
    html { scroll-behavior: smooth; }
    body {
        background-color: var(--natra-gray-50);
        color: var(--natra-gray-700);
        font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        font-size: 0.95rem;
        line-height: 1.6;
        overflow-x: hidden;
        margin: 0;
    }
    a { color: var(--natra-primary); text-decoration: none; transition: color var(--natra-transition); }
    a:hover { color: var(--natra-primary-dark); text-decoration: none; }
    h1,h2,h3,h4,h5,h6 { font-weight: 600; color: var(--natra-gray-900); line-height: 1.3; margin-top: 0; margin-bottom: 1rem; }
    h1{font-size:2rem}h2{font-size:1.75rem}h3{font-size:1.5rem}h4{font-size:1.25rem}h5{font-size:1.125rem}h6{font-size:1rem}
    .natra-text-primary{color:var(--natra-primary)}.natra-bg-primary{background:var(--natra-primary);color:#fff}
    .natra-bg-light{background:var(--natra-gray-100)}.natra-shadow{box-shadow:var(--natra-shadow)}
    .natra-radius{border-radius:var(--natra-radius)}.natra-radius-lg{border-radius:var(--natra-radius-lg)}
    .natra-transition{transition:all var(--natra-transition)}
    .natra-p-2{padding:0.5rem}.natra-p-3{padding:1rem}.natra-p-4{padding:1.5rem}.natra-p-6{padding:2.5rem}
    .natra-mb-3{margin-bottom:1rem}.natra-mb-4{margin-bottom:1.5rem}.natra-mb-6{margin-bottom:2.5rem}
    .natra-mt-4{margin-top:1.5rem}.natra-mt-6{margin-top:2.5rem}
    .natra-w-100{width:100%}.natra-d-block{display:block}.natra-d-flex{display:flex}
    .natra-flex-col{flex-direction:column}.natra-items-center{align-items:center}
    .natra-justify-center{justify-content:center}.natra-gap-2{gap:0.5rem}.natra-gap-3{gap:0.75rem}
    /* Header */
    #header{position:relative;width:100%;background:linear-gradient(135deg,var(--natra-primary-dark)0%,var(--natra-primary)100%);color:#fff;padding:0;margin-bottom:1.5rem}
    #header .site-branding{display:flex;align-items:center;gap:1rem;padding:1.5rem}
    #header .site-logo{width:56px;height:56px;object-fit:contain;background:rgba(255,255,255,0.15);border-radius:var(--natra-radius-sm);padding:6px}
    #header .site-info{flex:1}
    #header .site-title{font-size:1.25rem;font-weight:700;margin:0;letter-spacing:-0.02em}
    #header .site-subtitle{font-size:0.875rem;color:rgba(255,255,255,0.85);margin:0.15rem 0 0;opacity:0.9}
    #header[data-has-bg="true"]{background:linear-gradient(135deg,rgba(79,70,229,0.85)0%,rgba(67,56,202,0.85)100%),center/cover no-repeat}
    /* Search */
    .search-box{position:relative;max-width:420px;margin:0 auto 1.5rem}
    .search-box input{width:100%;padding:0.75rem 1rem 0.75rem 2.5rem;border:1px solid var(--natra-gray-300);border-radius:var(--natra-radius-lg);background:rgba(255,255,255,0.9);color:var(--natra-gray-900);font-size:0.95rem;box-shadow:var(--natra-shadow);transition:all var(--natra-transition)}
    .search-box input:focus{outline:none;border-color:var(--natra-primary);box-shadow:var(--natra-shadow),0 0 0 3px rgba(79,70,229,0.15)}
    .search-box button{position:absolute;left:0.75rem;top:50%;transform:translateY(-50%);background:transparent;border:none;color:var(--natra-gray-500);cursor:pointer;padding:0.5rem}
    .search-box button:hover{color:var(--natra-primary)}
    /* Navigasi */
    .main-nav{background:#fff;border-bottom:1px solid var(--natra-gray-200);box-shadow:var(--natra-shadow);position:sticky;top:0;z-index:100}
    .main-nav .container{display:flex;align-items:center;justify-content:space-between;height:56px}
    .main-nav .nav-brand{font-size:1.125rem;font-weight:700;color:var(--natra-primary);letter-spacing:-0.01em}
    .main-nav .nav-links{display:flex;gap:0}
    .main-nav .nav-links a{padding:0.625rem 1rem;color:var(--natra-gray-600);font-weight:500;font-size:0.9rem;border-radius:var(--natra-radius-sm);transition:all var(--natra-transition);white-space:nowrap}
    .main-nav .nav-links a:hover,.main-nav .nav-links a.active{background:var(--natra-primary-light);color:var(--natra-primary)}
    .main-nav .nav-actions{display:flex;gap:0.5rem}
    .btn{display:inline-flex;align-items:center;justify-content:center;gap:0.5rem;padding:0.625rem 1.25rem;border:1px solid transparent;border-radius:var(--natra-radius);font-size:0.95rem;font-weight:500;cursor:pointer;transition:all var(--natra-transition)}
    .btn-primary{background:var(--natra-primary);color:#fff;border-color:var(--natra-primary)}
    .btn-primary:hover{background:var(--natra-primary-dark);border-color:var(--natra-primary-dark);box-shadow:0 4px 12px rgba(79,70,229,0.25);transform:translateY(-1px)}
    .btn-outline{background:transparent;color:var(--natra-primary);border-color:var(--natra-primary)}
    .btn-outline:hover{background:var(--natra-primary);color:#fff}
    .btn-sm{padding:0.5rem 1rem;font-size:0.875rem}.btn-block{width:100%}
    .btn-group{display:flex;gap:0.5rem;flex-wrap:wrap}
    /* Card */
    .natra-card{background:#fff;border:1px solid var(--natra-gray-200);border-radius:var(--natra-radius-lg);box-shadow:var(--natra-shadow);transition:transform var(--natra-transition),box-shadow var(--natra-transition);overflow:hidden}
    .natra-card:hover{transform:translateY(-2px);box-shadow:var(--natra-shadow-lg)}
    .natra-card-header{padding:1rem 1.25rem;border-bottom:1px solid var(--natra-gray-100);background:var(--natra-gray-50)}
    .natra-card-title{font-size:1rem;font-weight:600;color:var(--natra-gray-900);margin:0;display:flex;align-items:center;gap:0.5rem}
    .natra-card-body{padding:1.25rem}
    .natra-card-footer{padding:0.75rem 1.25rem;border-top:1px solid var(--natra-gray-100);background:var(--natra-gray-50);font-size:0.875rem;color:var(--natra-gray-500)}
    /* Badge */
    .badge{display:inline-flex;align-items:center;padding:0.35rem 0.75rem;border-radius:999px;font-size:0.8rem;font-weight:600}
    .badge-primary{background:var(--natra-primary-light);color:var(--natra-primary-dark)}
    .badge-success{background:var(--natra-accent-light);color:var(--natra-accent-hover)}
    .badge-gray{background:var(--natra-gray-100);color:var(--natra-gray-600)}
    /* Form */
    .form-group{margin-bottom:1rem}
    .form-label{display:block;font-size:0.875rem;font-weight:600;color:var(--natra-gray-700);margin-bottom:0.375rem}
    .form-control{width:100%;padding:0.625rem 0.875rem;border:1px solid var(--natra-gray-300);border-radius:var(--natra-radius);font-size:0.95rem;background:#fff;color:var(--natra-gray-900);transition:all var(--natra-transition)}
    .form-control:focus{outline:none;border-color:var(--natra-primary);box-shadow:0 0 0 3px rgba(79,70,229,0.1)}
    /* Sections */
    .section-title{font-size:1.25rem;font-weight:700;color:var(--natra-gray-900);margin-bottom:1.25rem;display:flex;align-items:center;gap:0.5rem}
    .section-title::before{content:"";width:4px;height:20px;background:var(--natra-primary);border-radius:2px}
    .content-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.5rem}
    /* Widgets */
    .widget-card{background:#fff;border:1px solid var(--natra-gray-200);border-radius:var(--natra-radius-lg);box-shadow:var(--natra-shadow);margin-bottom:1.5rem;overflow:hidden}
    .widget-header{padding:1rem 1.25rem;border-bottom:1px solid var(--natra-gray-100);background:var(--natra-gray-50);display:flex;align-items:center;justify-content:space-between}
    .widget-title{font-size:0.95rem;font-weight:600;color:var(--natra-gray-900);margin:0;display:flex;align-items:center;gap:0.5rem}
    .widget-body{padding:1.25rem}
    /* Table */
    .table{width:100%;border-collapse:collapse;font-size:0.9rem}
    .table th,.table td{padding:0.75rem;text-align:left;border-bottom:1px solid var(--natra-gray-100)}
    .table th{font-weight:600;color:var(--natra-gray-600);background:var(--natra-gray-50);font-size:0.85rem;text-transform:uppercase;letter-spacing:0.02em}
    .table tr:hover{background:var(--natra-gray-50)}
    /* Alerts */
    .alert{padding:0.875rem 1.25rem;border-radius:var(--natra-radius);margin-bottom:1rem;font-size:0.9rem;border:1px solid transparent}
    .alert-success{background:var(--natra-accent-light);color:var(--natra-accent-hover);border-color:var(--natra-accent-light)}
    .alert-danger{background:#fef2f2;color:#dc2626;border-color:#fecaca}
    .alert-info{background:var(--natra-primary-light);color:var(--natra-primary-dark);border-color:var(--natra-primary-light)}
    .alert-warning{background:#fef3c7;color:#92400e;border-color:#fde047}
    /* Footer */
    .site-footer{background:var(--natra-gray-900);color:#cbd5e1;padding:3rem 0 1.5rem;margin-top:3rem}
    .site-footer a{color:#94a3b8}
    .site-footer a:hover{color:#fff}
    .site-footer .footer-brand{font-size:1.125rem;font-weight:700;color:#fff;margin-bottom:1rem}
    /* Back to Top */
    .back-to-top{position:fixed;bottom:1.5rem;right:1.5rem;width:44px;height:44px;background:var(--natra-primary);color:#fff;border:none;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:var(--natra-shadow-lg);z-index:100;opacity:0;visibility:hidden;transition:all var(--natra-transition)}
    .back-to-top.visible{opacity:1;visibility:visible}
    .back-to-top:hover{background:var(--natra-primary-dark);transform:translateY(-2px)}
    /* Responsive */
    @media (max-width:768px){
        .main-nav .container{flex-direction:column;gap:1rem;padding:1rem;height:auto}
        .main-nav .nav-links{flex-wrap:wrap;justify-content:center}
        .main-nav .nav-actions{justify-content:center;width:100%}
        .content-grid{grid-template-columns:1fr}
        #header .site-branding{flex-direction:column;text-align:center;gap:0.75rem}
        #header .site-logo{width:48px;height:48px}
    }
    @media (max-width:480px){
        h1{font-size:1.75rem}h2{font-size:1.5rem}
        .content-grid{grid-template-columns:1fr}
        .btn-group{flex-direction:column}
        .btn-group .btn{width:100%}
    }
</style>

<script>
    let yall_option = {
        useLoading: true
    }
    var lazyload = new yall(yall_option);

    window.addEventListener('DOMContentLoaded', (e) => {
        lazyload.run();
    });
</script>

