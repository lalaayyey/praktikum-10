@extends('layouts.main')

@section('judul') Tambah User @endsection

@section('header-action')
    <a href="{{ route('users.index') }}" class="btn btn-secondary btn-sm px-3">
        <i class="fas fa-arrow-left mr-1"></i> Kembali
    </a>
@endsection

@section('konten')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h6 class="mb-0 font-weight-bold" style="color:#3d3d5c;">
                    <i class="fas fa-user-plus mr-2" style="color:#4e54c8;"></i> Form Tambah User
                </h6>
            </div>
            <div class="card-body p-4">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle mr-2"></i>
                        <strong>Terdapat kesalahan:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('users.store') }}">
                    @csrf

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-right" style="color:#3d3d5c;">
                            Nama <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   id="nama" name="nama" value="{{ old('nama') }}"
                                   placeholder="Masukkan nama lengkap">
                            @error('nama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-right" style="color:#3d3d5c;">
                            Email <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="email" class="form-control @error('email') is-invalid @enderror"
                                   id="email" name="email" value="{{ old('email') }}"
                                   placeholder="contoh@email.com">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-right" style="color:#3d3d5c;">
                            Username <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('username') is-invalid @enderror"
                                   id="username" name="username" value="{{ old('username') }}"
                                   placeholder="Masukkan username">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-right" style="color:#3d3d5c;">
                            Password <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <div style="position:relative;">
                                <input type="password" class="form-control @error('password') is-invalid @enderror"
                                       id="password" name="password" placeholder="Minimal 6 karakter">
                                <button type="button" onclick="togglePassword('password', 'eyeIcon')"
                                        style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);
                                               background:none;border:none;color:#9a9ab0;cursor:pointer;">
                                    <i class="fas fa-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                            @error('password')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-right" style="color:#3d3d5c;">
                            Level <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <select class="form-control select2-multiple @error('level') is-invalid @enderror"
                                    name="level[]" multiple="multiple" id="level">
                                <option value="ADMIN"  {{ in_array('ADMIN',  old('level', [])) ? 'selected' : '' }}>ADMIN</option>
                                <option value="GURU"   {{ in_array('GURU',   old('level', [])) ? 'selected' : '' }}>GURU</option>
                                <option value="STAFF"  {{ in_array('STAFF',  old('level', [])) ? 'selected' : '' }}>STAFF</option>
                            </select>
                            @error('level')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr>

                    <div class="form-group row mb-0">
                        <div class="col-sm-9 offset-sm-3 d-flex" style="gap:0.5rem;">
                            <button type="reset" class="btn btn-warning btn-sm px-4">
                                <i class="fas fa-undo mr-1"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary btn-sm px-4">
                                <i class="fas fa-save mr-1"></i> Simpan
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function togglePassword(fieldId, iconId) {
    const field = document.getElementById(fieldId);
    const icon  = document.getElementById(iconId);
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
@endsection
