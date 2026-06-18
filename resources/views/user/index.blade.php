@extends('layouts.main')

@section('judul') Manajemen Users @endsection

@section('header-action')
    <a href="{{ route('users.create') }}" class="btn btn-primary btn-sm px-3">
        <i class="fas fa-plus mr-1"></i> Tambah User
    </a>
@endsection

@section('konten')

@if(session('status'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-2"></i> {{ session('status') }}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
@endif

<div class="card">
    <div class="card-header d-flex align-items-center justify-content-between">
        <div>
            <h6 class="mb-0 font-weight-bold" style="color:#3d3d5c;">
                <i class="fas fa-users mr-2" style="color:#4e54c8;"></i> Daftar User
            </h6>
        </div>
        <span class="badge badge-pill" style="background:#e8eaff;color:#4e54c8;font-size:0.75rem;padding:0.4rem 0.75rem;">
            {{ $users->count() }} User
        </span>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover" id="dataTable" width="100%" cellspacing="0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Level</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $i => $user)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>
                            <div class="d-flex align-items-center">
                                <div style="width:34px;height:34px;background:linear-gradient(135deg,#4e54c8,#8f94fb);
                                     border-radius:50%;display:flex;align-items:center;justify-content:center;
                                     color:white;font-weight:800;font-size:0.8rem;flex-shrink:0;margin-right:0.75rem;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div style="font-weight:700;color:#3d3d5c;">{{ $user->name }}</div>
                                    <div style="font-size:0.75rem;color:#9a9ab0;">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <code style="background:#f4f6fb;padding:0.2rem 0.5rem;border-radius:0.3rem;color:#4e54c8;font-size:0.8rem;">
                                {{ $user->username }}
                            </code>
                        </td>
                        <td style="color:#6c757d;font-size:0.875rem;">{{ $user->email }}</td>
                        <td>
                            @if($user->level)
                                @foreach(json_decode($user->level) as $lvl)
                                    <span class="badge badge-level
                                        {{ $lvl == 'ADMIN' ? 'badge-admin' : ($lvl == 'GURU' ? 'badge-guru' : 'badge-staff') }}">
                                        {{ $lvl }}
                                    </span>
                                @endforeach
                            @else
                                <span class="text-muted">–</span>
                            @endif
                        </td>
                        <td>
                            @if($user->status == 'ACTIVE')
                                <span class="badge badge-level badge-guru">ACTIVE</span>
                            @else
                                <span class="badge badge-level" style="background:#fff0f0;color:#e74c3c;">INACTIVE</span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex gap-1" style="gap:0.4rem;">
                                <a href="{{ route('users.edit', $user->id) }}"
                                   class="btn btn-success btn-sm px-3">
                                    <i class="fas fa-edit mr-1"></i> Edit
                                </a>
                                <form onsubmit="return confirm('Yakin hapus user {{ addslashes($user->name) }}?')"
                                      class="d-inline"
                                      action="{{ route('users.destroy', $user->id) }}"
                                      method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm px-3">
                                        <i class="fas fa-trash mr-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
