@extends('layouts.app')

@section('title', 'Eksplorasi Topik & Bidang Ilmu')

@section('content')
    <div class="mb-4">
        <h1 class="h3 fw-bold mb-1">Eksplorasi Topik dan Bidang Ilmu</h1>
        <p class="text-muted mb-0">
            Total topik tersedia: <strong class="text-dark">{{ number_format($total) }}</strong>
        </p>
    </div>

    @if (!empty($daftar))
        <div class="row g-3">
            @foreach ($daftar as $item)
                @php
                    $keywords = collect($item['keywords'] ?? [])
                        ->map(fn($k) => is_array($k) ? ($k['display_name'] ?? '') : $k)
                        ->filter()
                        ->take(5)
                        ->values();
                @endphp

                <div class="col-12">
                    <div class="card shadow-sm border-0">
                        <div class="card-body">
                            <h5 class="card-title fw-semibold mb-1">
                                {{ $item['display_name'] ?? '-' }}
                            </h5>

                            <div class="small text-muted mb-2">
                                Rumpun/Bidang:
                                <span class="fw-medium text-dark">
                                    {{ $item['domain']['display_name'] ?? '-' }}
                                </span>
                                —
                                <span class="fw-medium text-dark">
                                    {{ $item['field']['display_name'] ?? '-' }}
                                </span>
                            </div>

                            <p class="card-text mb-3">
                                {{ $item['description'] ?? '-' }}
                            </p>

                            <div class="d-flex flex-wrap align-items-center gap-1">
                                <span class="small text-muted me-1">Kata kunci:</span>
                                @forelse ($keywords as $kw)
                                    <span class="badge text-bg-secondary fw-normal">{{ $kw }}</span>
                                @empty
                                    <span class="small text-muted">-</span>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-warning mb-0">
            Data topik tidak tersedia saat ini.
        </div>
    @endif
@endsection