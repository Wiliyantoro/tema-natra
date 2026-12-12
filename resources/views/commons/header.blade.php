@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp
@php
    $latar_file = setting('latar_website') ?? '';
    $bg_header = $latar_file ? asset('front/css/images/' . $latar_file) : '';
    $has_bg = (bool) $bg_header;
@endphp
<header style="background-image: @if($has_bg)linear-gradient(rgba(31, 41, 55, 0.4), rgba(31, 41, 55, 0.4)), url('{{ $bg_header }}')@else none @endif; background-position: center; background-size: cover; background-repeat: no-repeat; position: relative; color: #fff;" class="natra-header">

    <div class="container natra-header-inner">

        @include('theme::commons.category_menu')

        <div class="site-branding">
            <a href="{{ site_url('/') }}" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 0.75rem;">
                <figure style="margin: 0;">
                    <img src="{{ gambar_desa($desa['logo']) }}" alt="Logo {{ ucfirst(setting('sebutan_desa')) . ' ' . title_case($desa['nama_desa']) }}" style="width: 48px; height: 48px; object-fit: contain; background: rgba(255,255,255,0.15); border-radius: var(--natra-radius-sm); padding: 4px;">
                </figure>
                <div>
                    <h1 class="site-title" style="margin: 0; font-size: 1.25rem; font-weight: 700;">{{ ucwords(setting('sebutan_desa')) }} {{ $desa['nama_desa'] }}</h1>
                    <p class="site-subtitle" style="margin: 0.15rem 0 0; font-size: 0.875rem; color: rgba(255,255,255,0.85);">{{ ucfirst(setting('sebutan_kecamatan_singkat')) }} {{ title_case($desa['nama_kecamatan']) }}, {{ ucfirst(setting('sebutan_kabupaten_singkat')) }} {{ title_case($desa['nama_kabupaten']) }}, Provinsi {{ title_case($desa['nama_propinsi']) }}</p>
                </div>
            </a>
        </div>

        <form method="get" action="{{ site_url() }}" class="search-box">
            <div class="form-group" style="margin: 0;">
                <input type="text" name="cari" maxlength="50" class="form-control" value="{{ $cari }}" placeholder="Cari Artikel">
                <button type="submit"><i class="fa fa-search"></i></button>
            </div>
        </form>

        @if ($w_gal)
            <div class="marquee-container" style="display: block; width: 100%; margin-top: 1rem; overflow: hidden;">
                <div class="marquee-track-natra" style="display: flex; gap: 12px; padding-top: 8px;">
                    @for ($i = 0; $i < 2; $i++)
                        @foreach ($w_gal as $album)
                            @if (is_file(LOKASI_GALERI . 'kecil_' . $album['gambar']))
                                @php $link = route('web.galeri.detail', $album['id']) @endphp
                                <a href="{{ $link }}" style="display: block; flex-shrink: 0; width: 120px; height: 72px;" title="{{ $album['nama'] }}" @if($i === 1) aria-hidden="true" @endif>
                                    <img src="{{ AmbilGaleri($album['gambar'], 'kecil') }}" alt="{{ $album['nama'] }}" style="width: 100%; height: 100%; object-fit: cover; border-radius: 6px;">
                                </a>
                            @endif
                        @endforeach
                    @endfor
                </div>
            </div>
        @endif

        @if ($teks_berjalan)
            <div style="display: block; padding: 0.75rem 1rem; background: rgba(255,255,255,0.15); color: #fff; font-size: 0.9rem; margin-top: 1rem; border-radius: var(--natra-radius);">
                <div class="marquee-track-natra" style="display: flex; white-space: nowrap;">
                    @for ($i = 0; $i < 2; $i++)
                        @foreach ($teks_berjalan as $marquee)
                            <span style="padding: 0 12px; border-right: 3px solid rgba(255,255,255,0.3); flex-shrink: 0;" @if($i === 1) aria-hidden="true" @endif>
                                {{ $marquee['teks'] }}
                                @if (trim($marquee['tautan']) && $marquee['judul_tautan'])
                                    <a href="{{ $marquee['tautan'] }}" style="color: #fff;">{{ $marquee['judul_tautan'] }}</a>
                                @endif
                            </span>
                        @endforeach
                    @endfor
                </div>
            </div>
        @endif

    </div>
</header>
@include('theme::commons.main_menu')
@include('theme::commons.mobile_menu')
