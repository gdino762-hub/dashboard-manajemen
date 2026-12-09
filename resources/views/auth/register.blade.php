<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Manajemen Tugas | {{ $title ?? 'Registrasi' }}</title>

    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">

    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/register.css') }}" rel="stylesheet">

</head>
<body class="register-simple-body">
    <div class="container">
        <div class="min-vh-100 d-flex align-items-center justify-content-center py-4">
            <div class="row justify-content-center w-100">
                <div class="col-xl-5 col-lg-6 col-md-8">
                    <div class="register-card p-4 p-sm-5">
                        <div class="register-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h1 class="register-title">Registrasi Akun</h1>
                        <p class="register-subtitle">Lengkapi data di bawah untuk membuat akun baru.</p>

                        <form action="{{ route('registerProses') }}" class="user" method="POST">
                            @csrf

                            <div class="form-group">
                                <label class="register-label" for="registerNama">Nama Lengkap</label>
                                <input type="text" class="form-control register-input @error('nama') is-invalid @enderror" id="registerNama" name="nama"
                                placeholder="Masukkan Nama Anda" value="{{ old('nama') }}">
                                @error('nama')
                                    <small class="text-danger d-block mt-1 register-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="register-label" for="registerEmail">Alamat Email</label>
                                <input type="email" class="form-control register-input @error('email') is-invalid @enderror" id="registerEmail" name="email"
                                placeholder="Masukkan Email Anda" value="{{ old('email') }}">
                                @error('email')
                                    <small class="text-danger d-block mt-1 register-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="register-label" for="registerPassword">Password</label>
                                <input type="password" class="form-control register-input @error('password') is-invalid @enderror" id="registerPassword" name="password"
                                placeholder="Masukkan Password Anda" value="{{ old('password') }}">
                                @error('password')
                                    <small class="text-danger d-block mt-1 register-error">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="register-label" for="registerPasswordConfirmation">Konfirmasi Password</label>
                                <input type="password" class="form-control register-input" id="registerPasswordConfirmation" name="password_confirmation"
                                placeholder="Ulangi Password">
                            </div>

                            <button type="submit" class="btn-register-solid">Daftar Sekarang</button>
                        </form>

                        <div class="register-footer">
                            Sudah Punya Akun?
                            <a href="{{ route('login') }}" class="small register-login-link">Login di sini!</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>
</body>
</html>
