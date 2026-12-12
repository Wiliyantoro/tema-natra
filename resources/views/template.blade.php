<!DOCTYPE html>
<html lang="id">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    @include('theme::commons.meta')
</head>

<body onLoad="renderDate()">
    @include('theme::commons.loading_screen')

    <div class="site-wrapper natra-bg-light natra-min-vh-100">
        <header id="header" data-has-bg="{{ setting('latar_website') ? 'true' : 'false' }}" class="natra-transition">
            @include('theme::commons.header')
        </header>

        <main class="site-main natra-p-4">
            <div class="container natra-max-w-7xl natra-mx-auto">
                @yield('layout')
            </div>
        </main>

        <footer class="site-footer">
            @include('theme::commons.footer')
        </footer>
    </div>

    @include('theme::commons.meta_footer')
    <script type="text/javascript">
        function printDiv(divName) {
            var printContents = document.getElementById(divName).innerHTML;
            var originalContents = document.body.innerHTML;
            document.body.innerHTML = printContents;
            window.print();
            document.body.innerHTML = originalContents;
        }
    </script>
    <script type="text/javascript">
        function formatRupiah(angka, prefix = 'Rp ') {
            if (angka === null || angka === undefined) return (prefix ?? 'Rp ') + '0,00';
            var number_string = angka.toString().replace(/[^,\d]/g, ''),
                split = number_string.split(','),
                sisa = split[0].length % 3,
                rupiah = split[0].substr(0, sisa),
                ribuan = split[0].substr(sisa).match(/\d{3}/gi);

            if (ribuan) {
                separator = sisa ? '.' : '';
                rupiah += separator + ribuan.join('.');
            }

            rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
            return prefix == undefined ? rupiah : (rupiah ? 'Rp ' + rupiah : '') + ',00';
        }
    </script>
    @stack('scripts')
</body>

</html>
