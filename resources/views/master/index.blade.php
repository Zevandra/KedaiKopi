@extends('layouts.app')

@section('konten')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">{{ $judul }}</h3>
        <a href="/laporan?menu=dashboard" class="btn btn-outline-secondary btn-sm">Kembali ke Dashboard</a>
    </div>

    <div class="card shadow-sm">
        <div class="card-header fw-bold bg-white">Daftar {{ $judul }}</div>
        <div class="card-body table-responsive p-0">
            <table class="table table-striped table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        @forelse ($kolom as $col)
                            <th>{{ ucwords(str_replace('_', ' ', $col)) }}</th>
                        @empty
                            <th>Info</th>
                        @endforelse
                    </tr>
                </thead>
                <tbody>
                    @forelse ($rows as $row)
                        <tr>
                            @foreach ($kolom as $col)
                                <td>{{ $row->$col ?? '-' }}</td>
                            @endforeach
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ max(count($kolom), 1) }}" class="text-center text-muted py-4">
                                Belum ada data di tabel ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection