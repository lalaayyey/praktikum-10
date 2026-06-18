@extends('layouts.main')

@section('judul') Dashboard @endsection

@section('konten')
<div class="row">
    <!-- Stats Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100" style="border-left: 4px solid #4e54c8;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-muted text-uppercase mb-1">Total Users</div>
                        <div style="font-size:1.75rem; font-weight:800; color:#3d3d5c;">
                            {{ \App\Models\User::count() }}
                        </div>
                    </div>
                    <div style="width:48px;height:48px;background:linear-gradient(135deg,#4e54c8,#8f94fb);
                         border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.25rem;">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="mt-2">
                    <a href="{{ route('users.index') }}" style="font-size:0.75rem; color:#4e54c8; font-weight:600;">
                        Lihat semua <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100" style="border-left: 4px solid #00b894;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-muted text-uppercase mb-1">Users Aktif</div>
                        <div style="font-size:1.75rem; font-weight:800; color:#3d3d5c;">
                            {{ \App\Models\User::where('status', 'ACTIVE')->count() }}
                        </div>
                    </div>
                    <div style="width:48px;height:48px;background:linear-gradient(135deg,#00b894,#00cec9);
                         border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.25rem;">
                        <i class="fas fa-user-check"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100" style="border-left: 4px solid #fdcb6e;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-muted text-uppercase mb-1">Semester</div>
                        <div style="font-size:1.75rem; font-weight:800; color:#3d3d5c;">Ganjil</div>
                    </div>
                    <div style="width:48px;height:48px;background:linear-gradient(135deg,#fdcb6e,#e17055);
                         border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.25rem;">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card h-100" style="border-left: 4px solid #e17055;">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <div class="text-xs font-weight-bold text-muted text-uppercase mb-1">Tahun Ajaran</div>
                        <div style="font-size:1.75rem; font-weight:800; color:#3d3d5c;">{{ date('Y') }}/{{ date('Y')+1 }}</div>
                    </div>
                    <div style="width:48px;height:48px;background:linear-gradient(135deg,#e17055,#d63031);
                         border-radius:12px;display:flex;align-items:center;justify-content:center;color:white;font-size:1.25rem;">
                        <i class="fas fa-school"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Card -->
<div class="card">
    <div class="card-body p-4">
        <div class="d-flex align-items-center">
            <div style="width:56px;height:56px;background:linear-gradient(135deg,#4e54c8,#8f94fb);
                 border-radius:14px;display:flex;align-items:center;justify-content:center;
                 color:white;font-size:1.5rem;flex-shrink:0;">
                <i class="fas fa-hand-wave"></i>
            </div>
            <div class="ml-3">
                <h5 class="mb-1" style="font-weight:800; color:#3d3d5c;">
                    Selamat Datang, {{ Auth::user()->name }}! 👋
                </h5>
                <p class="mb-0 text-muted" style="font-size:0.875rem;">
                    Anda login sebagai
                    @if(Auth::user()->level)
                        @foreach(json_decode(Auth::user()->level) as $lvl)
                            <span class="badge badge-level badge-{{ strtolower($lvl) }}">{{ $lvl }}</span>
                        @endforeach
                    @endif
                    — {{ now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
