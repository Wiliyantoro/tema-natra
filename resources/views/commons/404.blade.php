@php defined('BASEPATH') OR exit('No direct script access allowed'); @endphp

<style>
    .error_page_content {
        width: 100%;
        text-align: center;
        padding-bottom: 45px;
    }

    .error_page_content h1 {
        font-size: 40px;
        font-weight: 700;
        margin: 0;
        color: var(--natra-primary, #4f46e5);
        position: relative;
        line-height: 1;
    }

    .error_page_content h1:before,
    .error_page_content h1:after {
        display: none;
        /* atau sesuaikan jika masih ingin garis */
    }

    .error_page_content h2 {
        font-size: 60px;
        font-weight: 400;
        color: var(--natra-gray-300, #cbd5e1);
    }

    .error_page_content h3 {
        font-size: 24px;
        margin-top: 35px;
        color: var(--natra-gray-900, #0f172a);
    }

    .error_page_content p {
        font-size: 18px;
        line-height: 1.6;
        margin-top: 20px;
        border-top: 2px solid var(--natra-primary, #4f46e5);
        border-bottom: 2px solid var(--natra-primary, #4f46e5);
        padding: 12px;
        color: var(--natra-gray-600, #475569);
        background: var(--natra-gray-50, #f8fafc);
        border-radius: var(--natra-radius, 10px);
    }

    .error_page_content p a {
        color: var(--natra-primary, #4f46e5);
        font-weight: 600;
        text-decoration: none;
    }

    .error_page_content p a:hover,
    .error_page_content p a:focus {
        color: var(--natra-primary-dark, #4338ca);
        text-decoration: underline;
    }
</style>
<main style="width: 100%; max-width: 720px; margin: 20px auto; padding: 0 15px; text-align: center; color: var(--natra-gray-700, #334155);">
    <div class="error_page_content" style="margin-top: 20px;">
        <h1>PEMBERITAHUAN</h1>
        <h3>{{ $judulPesan ?: 'Menu Belum Aktif' }}</h3>
        <p>{!! $isiPesan ?: "Ikut Panduan berikut untuk mengaktifkan Menu Dinamis <br> <a href='https://panduan.opendesa.id/opensid/halaman-administrasi/admin-web/menu' target='_blank' rel='noopener noreferrer'>Link Panduan</a>" !!}</p>
        {{-- Catatan: output kasar disengaja karena $isiPesan berisi pesan panduan hardcode
             dari sistem (bukan input user langsung), aman dari XSS. --}}
    </div>
</main>
