@extends('layouts.app')

@section('content')
<div class="container-fluid">

<div class="app-page-header">
    <div class="app-page-heading">
        <span class="app-page-header-icon mr-3"><i class="fas fa-user-circle"></i></span>
        <div>
            <h1 class="app-page-title">{{ $title }}</h1>
            <small class="app-page-subtitle">Kelola data pribadi dan keamanan akun Anda.</small>
        </div>
    </div>
</div>

@push('styles')
<style>
    .profile-shell {
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        background-color: #ffffff;
        overflow: hidden;
    }

    .profile-cover {
        height: 115px;
        background-color: #0f766e;
    }

    .profile-identity {
        padding: 0 24px 24px;
    }

    .profile-avatar-ring {
        width: 78px;
        height: 78px;
        border-radius: 50%;
        border: 4px solid #ffffff;
        background-color: #f0fdfa;
        color: #0f766e;
        display: grid;
        place-items: center;
        font-size: 1.3rem;
        font-weight: 800;
        margin-top: -39px;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.12);
        flex-shrink: 0;
    }

    .profile-name {
        margin: 10px 0 2px;
        color: #0f172a;
        font-size: 1.25rem;
        font-weight: 700;
    }

    .profile-mail {
        margin: 0 0 8px;
        color: #64748b;
        font-size: 0.9rem;
    }

    .profile-badge {
        display: inline-block;
        padding: 5px 12px;
        border-radius: 50px;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.04em;
        text-transform: uppercase;
    }

    .profile-badge-admin {
        background-color: #ccfbf1;
        border: 1px solid #99f6e4;
        color: #0f766e;
    }

    .profile-badge-employee {
        background-color: #ccfbf1;
        border: 1px solid #99f6e4;
        color: #0f766e;
    }

    .info-tile {
        height: 100%;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        padding: 16px 18px;
        border-radius: 12px;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .info-tile:hover {
        border-color: #99f6e4;
        background-color: #ffffff;
        box-shadow: 0 6px 16px rgba(15, 118, 110, 0.12);
    }

    .info-tile-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        flex-shrink: 0;
    }

    .info-tile-icon.navy {
        background-color: #f0fdfa;
        color: #0d9488;
    }

    .info-tile-icon.teal {
        background-color: #f0fdfa;
        color: #0d9488;
    }

    .info-tile-icon.amber {
        background-color: #fffbeb;
        color: #b45309;
    }

    .info-tile-icon.slate {
        background-color: #f1f5f9;
        color: #475569;
    }

    .info-label {
        margin-bottom: 4px;
        color: #64748b;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
    }

    .info-value {
        margin: 0;
        color: #0f172a;
        font-weight: 600;
        word-break: break-word;
    }

    .info-note {
        color: #94a3b8;
        font-size: 0.75rem;
    }

    .profile-divider {
        margin: 24px 0;
        border-top: 1px solid #e2e8f0;
    }

    .btn-profile-gradient {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 20px;
        border: 0;
        border-radius: 10px;
        background-color: #0f766e;
        color: #ffffff;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: opacity 0.2s ease, box-shadow 0.2s ease;
    }

    .btn-profile-gradient:hover,
    .btn-profile-gradient:focus {
        color: #ffffff;
        text-decoration: none;
        opacity: 0.92;
    }

    .btn-profile-gradient:focus {
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.2);
    }

    .profile-label {
        margin-bottom: 6px;
        color: #334155;
        font-size: 0.82rem;
        font-weight: 700;
    }

    .profile-input {
        height: 44px;
        border-radius: 10px;
        border: 1px solid #cbd5e1;
    }

    .profile-input:focus {
        border-color: #0d9488;
        box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.15);
    }

    .profile-input:disabled {
        background-color: #f1f5f9;
        color: #64748b;
    }

    .password-toggle {
        height: 44px;
        border-radius: 0 10px 10px 0;
        border: 1px solid #cbd5e1;
        border-left: 0;
        background-color: #ffffff;
        color: #0d9488;
    }

    @media (max-width: 575.98px) {
        .profile-identity {
            padding: 0 18px 20px;
        }

        .profile-avatar-ring {
            width: 68px;
            height: 68px;
            margin-top: -34px;
            font-size: 1.1rem;
        }
    }
</style>
@endpush

<div class="row">
    <div class="col-lg-9 col-xl-8">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="card border-0 shadow-sm mb-4 profile-shell">
            <div class="profile-cover"></div>

            <div class="profile-identity">
                <div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-center">
                        <div class="profile-avatar-ring">{{ strtoupper(substr($user->nama, 0, 2)) }}</div>
                        <div class="ml-sm-3 mt-3 mt-sm-0">
                            <div class="profile-name">{{ $user->nama }}</div>
                            <p class="profile-mail">
                                <i class="fas fa-envelope mr-1"></i>{{ $user->email }}
                            </p>
                            <span class="profile-badge {{ $user->jabatan == 'Admin' ? 'profile-badge-admin' : 'profile-badge-employee' }}">
                                {{ $user->jabatan }}
                            </span>
                        </div>
                    </div>

                    <button type="button" id="btn-open-edit" class="btn-profile-gradient mt-3 mt-sm-0" style="{{ $errors->any() ? 'display: none;' : '' }}" onclick="toggleEdit(true)">
                        <i class="fas fa-user-edit"></i>
                        Edit Profile
                    </button>
                </div>

                <div class="profile-divider"></div>

                <div id="view-mode" style="{{ $errors->any() ? 'display: none;' : '' }}">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="info-tile">
                                <span class="info-tile-icon navy">
                                    <i class="fas fa-user"></i>
                                </span>
                                <div>
                                    <div class="info-label">Nama Lengkap</div>
                                    <p class="info-value">{{ $user->nama }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <div class="info-tile">
                                <span class="info-tile-icon teal">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                <div>
                                    <div class="info-label">Alamat Email</div>
                                    <p class="info-value">{{ $user->email }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="info-tile">
                                <span class="info-tile-icon amber">
                                    <i class="fas fa-id-badge"></i>
                                </span>
                                <div>
                                    <div class="info-label">Jabatan</div>
                                    <span class="profile-badge {{ $user->jabatan == 'Admin' ? 'profile-badge-admin' : 'profile-badge-employee' }}">
                                        {{ $user->jabatan }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="info-tile">
                                <span class="info-tile-icon slate">
                                    <i class="fas fa-lock"></i>
                                </span>
                                <div>
                                    <div class="info-label">Password</div>
                                    <p class="info-value">••••••••</p>
                                    <span class="info-note">Terenkripsi aman</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="edit-mode" style="{{ $errors->any() ? '' : 'display: none;' }}">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="nama" class="profile-label">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" id="nama" class="form-control profile-input @error('nama') is-invalid @enderror"
                                    value="{{ old('nama', $user->nama) }}">
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="email" class="profile-label">Alamat Email <span class="text-danger">*</span></label>
                                <input type="text" name="email" id="email" class="form-control profile-input @error('email') is-invalid @enderror"
                                    value="{{ old('email', $user->email) }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="jabatan" class="profile-label">Jabatan</label>
                                <input type="text" name="jabatan" id="jabatan" class="form-control profile-input" value="{{ $user->jabatan }}" disabled>
                                <small class="form-text text-muted">Jabatan tidak dapat diubah secara mandiri.</small>
                            </div>

                            <div class="col-md-6 form-group">
                                <label for="password" class="profile-label">Password Baru</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password"
                                        class="form-control profile-input @error('password') is-invalid @enderror"
                                        placeholder="Kosongkan jika tidak ingin mengganti password">
                                    <div class="input-group-append">
                                        <button class="btn password-toggle" type="button" onclick="togglePassword()" title="Tampilkan password">
                                            <i class="fas fa-eye" id="password-toggle-icon"></i>
                                        </button>
                                    </div>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="profile-divider"></div>

                        <button type="submit" class="btn-profile-gradient">
                            <i class="fas fa-save"></i>
                            Simpan Perubahan
                        </button>
                        <button type="button" class="btn btn-light border" onclick="toggleEdit(false)">
                            Batal
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleEdit(isEdit) {
        document.getElementById('view-mode').style.display = isEdit ? 'none' : 'block';
        document.getElementById('edit-mode').style.display = isEdit ? 'block' : 'none';
        document.getElementById('btn-open-edit').style.display = isEdit ? 'none' : 'inline-flex';
    }

    function togglePassword() {
        var input = document.getElementById('password');
        var icon = document.getElementById('password-toggle-icon');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }
</script>
</div>
@endsection
