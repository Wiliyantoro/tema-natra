@php defined('BASEPATH') || exit('No direct script access allowed'); @endphp
@php
    $alt_slug = PREMIUM ? 'artikel' : 'first';
@endphp

<style>
    #natra-cat-menu-toggle {
        margin: 10px 15px;
        background: var(--natra-primary, #4f46e5);
        border-color: var(--natra-primary, #4f46e5);
        color: #fff;
        border-radius: var(--natra-radius-sm, 8px);
        box-shadow: var(--natra-shadow-sm, 0 1px 3px rgba(15, 23, 42, .08));
    }
    #natra-cat-menu-toggle:hover,
    #natra-cat-menu-toggle:focus {
        background: var(--natra-primary-dark, #4338ca);
        border-color: var(--natra-primary-dark, #4338ca);
        color: #fff;
    }
    #natra-cat-menu-panel h5 {
        font-size: 18px;
        font-weight: 700;
        margin: 0;
        padding: 20px 16px 12px;
        color: var(--natra-gray-900, #0f172a);
        border-bottom: 1px solid var(--natra-gray-200, #e2e8f0);
    }
    #natra-cat-menu-panel a {
        color: var(--natra-gray-700, #334155);
        text-decoration: none;
        border-radius: var(--natra-radius-sm, 8px);
        transition: background-color var(--natra-transition, .25s ease), color var(--natra-transition, .25s ease);
    }
    #natra-cat-menu-panel a:hover,
    #natra-cat-menu-panel a:focus {
        background: var(--natra-primary-light, #eef2ff);
        color: var(--natra-primary-dark, #4338ca);
    }
    #natra-cat-menu-panel .natra-cat-sub a {
        font-size: 13px;
        color: var(--natra-gray-600, #475569);
    }
</style>

<section class="hidden-md hidden-lg">
    <button type="button" id="natra-cat-menu-toggle" class="btn" aria-label="Buka menu kategori" aria-controls="natra-cat-menu-panel" aria-expanded="false">
        <i class="fa fa-list fa-lg"></i>
    </button>

    <div id="natra-cat-menu-overlay" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(15, 23, 42, .55); z-index: 1040;"></div>

    <div id="natra-cat-menu-panel" style="display: none; position: fixed; top: 0; left: 0; height: 100%; width: 75%; max-width: 320px; background: #fff; color: var(--natra-gray-700, #334155); z-index: 1050; overflow-y: auto; box-shadow: 0 10px 30px rgba(15, 23, 42, .25); border-radius: 0 var(--natra-radius, 10px) var(--natra-radius, 10px) 0;">
        <h5>Menu Kategori</h5>
        <div style="padding: 12px 16px 20px;">
            <ul class="list-unstyled" style="font-size: 14px; margin: 0;">
                @foreach ($menu_kiri as $menu)
                    <li>
                        <a href="{{ site_url("{$alt_slug}/kategori/{$menu['slug']}") }}" style="display: block; padding: 8px 10px; font-weight: 500;">
                            {{ $menu['kategori'] }}
                        </a>
                        @if (count($menu['submenu'] ?? []) > 0)
                            <ul class="list-unstyled natra-cat-sub" style="padding-left: 14px; margin: 0;">
                                @foreach ($menu['submenu'] as $submenu)
                                    <li>
                                        <a href="{{ site_url("{$alt_slug}/kategori/{$submenu['slug']}") }}" style="display: block; padding: 6px 10px;">
                                            {{ $submenu['kategori'] }}
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
            </ul>

            <div style="margin-top: 20px;">
                @if (setting('layanan_mandiri') == 1)
                    <a href="{{ site_url('layanan-mandiri') }}" class="btn btn-primary btn-block" style="margin-bottom: 10px;">Layanan
                        Mandiri <i class="fa fa-external-link" style="margin-left: 4px;"></i></a>
                @endif
            </div>
        </div>
    </div>
</section>

@push('scripts')
    <script>
        (function($) {
            var panel = $('#natra-cat-menu-panel');
            var overlay = $('#natra-cat-menu-overlay');
            var tombol = $('#natra-cat-menu-toggle');

            function buka() {
                panel.show();
                overlay.show();
                tombol.attr('aria-expanded', 'true');
            }

            function tutup() {
                panel.hide();
                overlay.hide();
                tombol.attr('aria-expanded', 'false');
            }

            tombol.on('click', function(e) {
                e.preventDefault();
                if (panel.is(':visible')) {
                    tutup();
                } else {
                    buka();
                }
            });
            overlay.on('click', tutup);
        })(jQuery);
    </script>
@endpush
