@extends('layouts.main')

@section('judul') Edit User @endsection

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
                    <i class="fas fa-user-edit mr-2" style="color:#4e54c8;"></i> Form Edit User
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

                <form method="POST" action="{{ route('users.update', $user->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-right" style="color:#3d3d5c;">
                            Nama <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   id="nama" name="nama" value="{{ old('nama', $user->name) }}"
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
                                   id="email" name="email" value="{{ old('email', $user->email) }}"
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
                                   id="username" name="username" value="{{ old('username', $user->username) }}"
                                   placeholder="Masukkan username">
                            @error('username')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-right" style="color:#3d3d5c;">
                            Password Baru
                        </label>
                        <div class="col-sm-9">
                            <div style="position:relative;">
                                <input type="password" class="form-control"
                                       id="password" name="password"
                                       placeholder="Kosongkan jika tidak ingin mengubah">
                                <button type="button" onclick="togglePassword('password','eyeIcon')"
                                        style="position:absolute;right:0.75rem;top:50%;transform:translateY(-50%);
                                               background:none;border:none;color:#9a9ab0;cursor:pointer;">
                                    <i class="fas fa-eye" id="eyeIcon"></i>
                                </button>
                            </div>
                            <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-right" style="color:#3d3d5c;">
                            Level <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            @php
                                $currentLevels = $user->level ? json_decode($user->level, true) : [];
                                $selectedLevels = old('level', $currentLevels);
                            @endphp
                            <select class="form-control select2-multiple @error('level') is-invalid @enderror"
                                    name="level[]" multiple="multiple" id="level">
                                <option value="ADMIN"  {{ in_array('ADMIN',  $selectedLevels) ? 'selected' : '' }}>ADMIN</option>
                                <option value="GURU"   {{ in_array('GURU',   $selectedLevels) ? 'selected' : '' }}>GURU</option>
                                <option value="STAFF"  {{ in_array('STAFF',  $selectedLevels) ? 'selected' : '' }}>STAFF</option>
                            </select>
                            @error('level')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="form-group row">
                        <label class="col-sm-3 col-form-label font-weight-bold text-right" style="color:#3d3d5c;">
                            Status <span class="text-danger">*</span>
                        </label>
                        <div class="col-sm-9">
                            <select class="form-control @error('status') is-invalid @enderror" name="status" id="status">
                                <option value="ACTIVE"   {{ old('status', $user->status) == 'ACTIVE'   ? 'selected' : '' }}>ACTIVE</option>
                                <option value="INACTIVE" {{ old('status', $user->status) == 'INACTIVE' ? 'selected' : '' }}>INACTIVE</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr>

                    <div class="form-group row mb-0">
                        <div class="col-sm-9 offset-sm-3 d-flex" style="gap:0.5rem;">
                            <a href="{{ route('users.index') }}" class="btn btn-warning btn-sm px-4">
                                <i class="fas fa-times mr-1"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary btn-sm px-4">
                                <i class="fas fa-save mr-1"></i> Simpan Perubahan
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
