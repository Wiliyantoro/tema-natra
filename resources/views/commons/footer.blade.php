@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp

@if (theme_config('statistik_desa'))
    <section class="natra-card natra-mb-6 natra-transition">
        <div class="natra-card-header">
            <h3 class="natra-card-title">
                <i class="fa fa-chart-bar"></i> Statistik {{ ucwords(setting('sebutan_desa')) }}
            </h3>
        </div>
        <div class="natra-card-body natra-p-3">
            <div class="content-grid natra-gap-3 natra-mb-4">
                <div class="natra-card natra-transition natra-shadow-sm">
                    <div class="natra-card-body natra-p-3">
                        <a href="{{ site_url('data-wilayah') }}" style="display: block; text-align: center; text-decoration: none; color: inherit;">
                            <img alt="Statistik Wilayah" src="{{ theme_asset('images/statistik_wil.png') }}" style="width: 100%; max-width: 150px; margin-bottom: 0.5rem; border-radius: var(--natra-radius-sm);" />
                            <div style="font-size: 0.875rem; font-weight: 600; color: var(--natra-gray-700);">Statistik Wilayah</div>
                        </a>
                    </div>
                </div>
                <div class="natra-card natra-transition natra-shadow-sm">
                    <div class="natra-card-body natra-p-3">
                        <a href="{{ site_url('data-statistik/pendidikan-dalam-kk') }}" style="display: block; text-align: center; text-decoration: none; color: inherit;">
                            <img alt="Statistik Pendidikan" src="{{ theme_asset('images/statistik_pend.png') }}" style="width: 100%; max-width: 150px; margin-bottom: 0.5rem; border-radius: var(--natra-radius-sm);" />
                            <div style="font-size: 0.875rem; font-weight: 600; color: var(--natra-gray-700);">Pendidikan Dalam KK</div>
                        </a>
                    </div>
                </div>
                <div class="natra-card natra-transition natra-shadow-sm">
                    <div class="natra-card-body natra-p-3">
                        <a href="{{ site_url('data-statistik/pekerjaan') }}" style="display: block; text-align: center; text-decoration: none; color: inherit;">
                            <img alt="Statistik Pekerjaan" src="{{ theme_asset('images/statistik_pekerjaan.png') }}" style="width: 100%; max-width: 150px; margin-bottom: 0.5rem; border-radius: var(--natra-radius-sm);" />
                            <div style="font-size: 0.875rem; font-weight: 600; color: var(--natra-gray-700);">Statistik Pekerjaan</div>
                        </a>
                    </div>
                </div>
                <div class="natra-card natra-transition natra-shadow-sm">
                    <div class="natra-card-body natra-p-3">
                        <a href="{{ site_url('data-statistik/agama') }}" style="display: block; text-align: center; text-decoration: none; color: inherit;">
                            <img alt="Statistik Agama" src="{{ theme_asset('images/statistik_agama.png') }}" style="width: 100%; max-width: 150px; margin-bottom: 0.5rem; border-radius: var(--natra-radius-sm);" />
                            <div style="font-size: 0.875rem; font-weight: 600; color: var(--natra-gray-700);">Statistik Agama</div>
                        </a>
                    </div>
                </div>
                <div class="natra-card natra-transition natra-shadow-sm">
                    <div class="natra-card-body natra-p-3">
                        <a href="{{ site_url('data-statistik/jenis-kelamin') }}" style="display: block; text-align: center; text-decoration: none; color: inherit;">
                            <img alt="Statistik Jenis Kelamin" src="{{ theme_asset('images/statistik_kelamin.png') }}" style="width: 100%; max-width: 150px; margin-bottom: 0.5rem; border-radius: var(--natra-radius-sm);" />
                            <div style="font-size: 0.875rem; font-weight: 600; color: var(--natra-gray-700);">Jenis Kelamin</div>
                        </a>
                    </div>
                </div>
                <div class="natra-card natra-transition natra-shadow-sm">
                    <div class="natra-card-body natra-p-3">
                        <a href="{{ site_url('data-statistik/rentang-umur') }}" style="display: block; text-align: center; text-decoration: none; color: inherit;">
                            <img alt="Statistik Umur" src="{{ theme_asset('images/statistik_umur.png') }}" style="width: 100%; max-width: 150px; margin-bottom: 0.5rem; border-radius: var(--natra-radius-sm);" />
                            <div style="font-size: 0.875rem; font-weight: 600; color: var(--natra-gray-700);">Rentang Umur</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endif

<footer class="site-footer natra-mt-6">
    <div class="container natra-max-w-7xl natra-mx-auto natra-p-4">
        <div class="content-grid natra-gap-4 natra-mb-6">
            <div class="natra-min-w-200">
                <div class="footer-brand natra-text-primary" style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fa fa-map-marker-alt"></i>
                    {{ ucwords(setting('sebutan_desa')) }} {{ ucwords($desa['nama_desa']) }}
                </div>
                <p style="font-size: 0.9rem; color: #94a3b8; line-height: 1.6; margin-bottom: 1rem;">
                    {{ $desa['alamat_kantor'] }}<br>
                    {{ ucwords(setting('sebutan_kecamatan') . ' ' . $desa['nama_kecamatan']) }} {{ ucwords(setting('sebutan_kabupaten') . ' ' . $desa['nama_kabupaten']) }} Provinsi {{ $desa['nama_propinsi'] }} Kode Pos {{ $desa['kode_pos'] }}
                </p>
                <div style="font-size: 0.875rem; color: #94a3b8;">
                    @if (!empty($desa['email_desa']))
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                            <i class="fa fa-envelope" style="color: var(--natra-primary); width: 16px;"></i>
                            {{ $desa['email_desa'] }}
                        </div>
                    @endif
                    @if (!empty($desa['telepon']))
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <i class="fa fa-phone" style="color: var(--natra-primary); width: 16px;"></i>
                            {{ $desa['telepon'] }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="natra-min-w-200">
                <h3 style="font-size: 1rem; font-weight: 700; color: #fff; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fa fa-folder-open" style="color: var(--natra-accent);"></i> Kategori
                </h3>
                <ul class="labels_nav" style="list-style: none; padding: 0; margin: 0;">
                    @foreach ($menu_kiri as $data)
                        <li style="margin-bottom: 0.5rem;">
                            <a href="{{ site_url('artikel/kategori/' . $data['slug']) }}" style="color: #94a3b8; text-decoration: none; font-size: 0.9rem; transition: color var(--natra-transition);">
                                {{ $data['kategori'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="natra-min-w-200">
                <h3 style="font-size: 1rem; font-weight: 700; color: #fff; margin-bottom: 1rem; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="fa fa-link" style="color: var(--natra-accent);"></i> Media Sosial
                </h3>
                <div style="display: flex; gap: 0.75rem;">
                    @php
                    $social_media = [
                        'facebook' => ['color' => '#2563eb', 'icon' => 'fa-facebook'],
                        'twitter' => ['color' => '#38bdf8', 'icon' => 'fa-twitter'],
                        'instagram' => ['color' => '#ec4899', 'icon' => 'fa-instagram'],
                        'telegram' => ['color' => '#3b82f6', 'icon' => 'fa-telegram'],
                        'whatsapp' => ['color' => '#22c55e', 'icon' => 'fa-whatsapp'],
                        'youtube' => ['color' => '#ef4444', 'icon' => 'fa-youtube'],
                    ];
                    @endphp
                    @foreach ($sosmed as $social)
                        @if ($social['link'])
                            @php
                            $social_media[strtolower($social['nama'])]['link'] = $social['link'];
                            @endphp
                        @endif
                    @endforeach
                    @foreach ($social_media as $sm)
                        @if ($link = $sm['link'])
                            <a href="{{ $link }}" style="display: inline-flex; align-items: center; justify-content: center; background-color: {{ $sm['color'] }}; color: #fff; width: 36px; height: 36px; border-radius: var(--natra-radius-sm); font-size: 1rem; transition: transform var(--natra-transition);" target="_blank" rel="noopener noreferrer">
                                <i class="fa fa-lg {{ $sm['icon'] }}"></i>
                            </a>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <div style="border-top: 1px solid #374151; padding-top: 1.5rem; margin-top: 2rem; font-size: 0.875rem; color: #6b7280; text-align: center;">
            <div>
                Hak cipta situs &copy; {{ date('Y') }} - {{ $desa['nama_desa'] }}
            </div>
            <div style="margin-top: 0.5rem;">
                <a href="https://www.trivusi.web.id" style="color: #94a3b8; text-decoration: none;" target="_blank" rel="noopener">Natra {{ defined('THEME_VERSION') ? THEME_VERSION : 'v2604.0.0' }}</a>
                -
                <a href="https://opensid.my.id" style="color: #94a3b8; text-decoration: none;" target="_blank" rel="noopener">OpenSID {{ ambilVersi() }}</a>
            </div>
        </div>
    </div>

    @include('theme::commons.back_to_top')
</footer>

<style>
.site-footer {
    background: var(--natra-gray-900);
    color: #cbd5e1;
    margin-top: 3rem;
}
.site-footer a {
    color: #94a3b8;
}
.site-footer a:hover {
    color: #fff;
}
.natra-shadow-sm {
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}
.natra-min-w-200 {
    min-width: 200px;
}
</style>
