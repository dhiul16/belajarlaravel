@extends('layouts.master')

@section('content')
<div>
	<b>Selamat datang!!</b>
	<p><b>Perkenalkan saya {{ $nama }}, dari kelas {{ $kelas }} dengan nim</b></p>
	<p><b>{{ $nim }} </b></p>
</div>

@endsection