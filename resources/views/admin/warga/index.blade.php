@extends('layouts.app')

@section('title', 'Data Warga')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="fw-bold mb-0">Data Warga</h4>
            <small class="text-muted">Daftar akun warga yang terdaftar di sistem SIGAP</small>
        </div>
        <form action="{{ route('admin.warga.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Cari nama atau email...">
            <button type="submit" class="btn btn-sm btn-primary">Cari</button>
            @if(request('q'))
                <a href="{{ route('admin.warga.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">No</th>
                        <th>Nama & Email</th>
                        <th>RT / RW</th>
                        <th>No. HP</th>
                        <th class="text-center">Total Laporan</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($wargas as $warga)
                        <tr>
                            <td class="ps-3">{{ $wargas->firstItem() + $loop->index }}</td>
                            <td>
                                <div class="fw-semibold">{{ $warga->name }}</div>
                                <small class="text-muted">{{ $warga->email }}</small>
                            </td>
                            <td>
                                @if($warga->rt)
                                    {{ $warga->rt->nama_rt }} / {{ $warga->rt->nama_rw }}
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $warga->no_hp ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge bg-info text-dark">{{ $warga->laporans_count }}</span>
                            </td>
                            <td class="text-end pe-3">
                                <form action="{{ route('admin.warga.destroy', $warga) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus akun warga ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted">
                                Belum ada data warga yang ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($wargas->hasPages())
            <div class="card-footer bg-white border-0 py-3">
                {{ $wargas->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
