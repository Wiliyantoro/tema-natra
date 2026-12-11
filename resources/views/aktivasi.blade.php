@extends('theme::layouts.full-content')

@section('content')
<div class="panel panel-default">
    <div class="panel-heading">
        <h3 class="panel-title">Aktivasi Tema Natra</h3>
    </div>
    <div class="panel-body text-center">
        <p>Tema Natra telah berhasil diaktifkan dan siap digunakan pada website desa.</p>
        <br>
        <a href="{{ url('/') }}" class="btn btn-primary">Kembali ke Beranda</a>
    </div>
</div>
@endsection
