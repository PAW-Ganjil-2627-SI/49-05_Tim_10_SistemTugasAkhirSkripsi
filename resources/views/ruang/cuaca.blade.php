@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1 class="mb-2">Prakiraan Cuaca Area Gedung Sidang</h1>
    <p class="text-muted">Wilayah: {{ $lokasi }}</p>

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-bordered table-striped mb-0">
                <thead class="table-dark">
                    <tr>
                        <th>Waktu Lokal</th>
                        <th>Kondisi Cuaca</th>
                        <th>Suhu (°C)</th>
                        <th>Kelembapan (%)</th>
                        <th>Kecepatan Angin (km/jam)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarCuaca as $item)
                        <tr>
                            <td>{{ $item['local_datetime'] }}</td>
                            <td>{{ $item['weather_desc'] }}</td>
                            <td>{{ $item['t'] }}°C</td>
                            <td>{{ $item['hu'] }}%</td>
                            <td>{{ $item['ws'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection