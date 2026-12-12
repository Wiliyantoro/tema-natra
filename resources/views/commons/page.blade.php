@if (isset($links))
    {!! $links->links('theme::commons.pagination_default') !!}
@endif
        {{-- Catatan: $links->links() adalah hasil bawaan Laravel pagination (sudah di-escaped
             oleh framework), aman untuk di-output kasar. --}}
