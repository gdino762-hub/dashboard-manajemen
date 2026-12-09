<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Tugas - Login</title>

    <!-- Custom fonts for this template-->
    <link href="{{ asset('sbadmin2/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="{{ asset('sbadmin2/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/login.css') }}" rel="stylesheet">

</head>

<body class="login-clean-body">

    <div class="container">
        <div class="min-vh-100 d-flex align-items-center justify-content-center py-4">
            <div class="row justify-content-center w-100">
                <div class="col-xl-10 col-lg-11">

                    <div class="login-card-box">
                        <div class="row no-gutters">

                            <div class="col-lg-6 d-none d-lg-flex flex-column justify-content-between p-5 login-left-panel">
                                <div>
                                    <span class="left-badge">MANAJEMEN TUGAS TIM</span>
                                    <h2 class="left-title">Atur Pekerjaan &amp; Pantau Progres Lebih Mudah</h2>
                                    <p class="left-subtitle">
                                        Ruang kerja sederhana untuk mengelola tugas, izin, dan panduan tim dalam satu tempat.
                                    </p>
                                </div>

                                <div class="feature-list">
                                    <div class="feature-item">
                                        <span class="feature-icon coral"><i class="fas fa-tasks"></i></span>
                                        <div>
                                            <strong>Kelola Tugas</strong>
                                            <small>Pantau daftar pekerjaan &amp; tenggat waktu.</small>
                                        </div>
                                    </div>
                                    <div class="feature-item">
                                        <span class="feature-icon amber"><i class="fas fa-file-signature"></i></span>
                                        <div>
                                            <strong>Pengajuan Izin</strong>
                                            <small>Kirim izin sakit/cuti beserta bukti lampiran.</small>
                                        </div>
                                    </div>
                                    <div class="feature-item">
                                        <span class="feature-icon emerald"><i class="fas fa-book-open"></i></span>
                                        <div>
                                            <strong>Panduan &amp; SOP</strong>
                                            <small>Akses pedoman kerja tim secara terpusat.</small>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-6 p-4 p-sm-5 bg-white">
                                <div class="login-form-inner">
                                    <div class="app-icon">
                                        <i class="fas fa-clipboard-list"></i>
                                    </div>
                                    <div class="form-label-small">TUGAS | LOGIN</div>
                                    <h1 class="form-title-solid">Masuk ke Akun</h1>
                                    <p class="form-subtitle-solid">Masukkan email dan password untuk melanjutkan.</p>

                                    <form class="user" method="POST" action="{{ route('loginProses') }}">
                                        @csrf
                                        <div class="form-field">
                                            <label class="field-label" for="exampleInputEmail">Alamat Email</label>
                                            <div class="input-icon-wrap">
                                                <i class="fas fa-envelope input-icon"></i>
                                                <input type="email" class="form-control custom-field @error('email') is-invalid @enderror"
                                                    id="exampleInputEmail" aria-describedby="emailHelp"
                                                    placeholder="Enter Email Address..." name="email" value="{{ old('email') }}">
                                            </div>
                                            @error('email')
                                                <small class="text-danger field-error">
                                                    {{ $message }}
                                                </small>
                                            @enderror
                                        </div>
                                        <div class="form-field">
                                            <label class="field-label" for="exampleInputPassword">Password</label>
                                            <div class="input-icon-wrap">
                                                <i class="fas fa-lock input-icon"></i>
                                                <input type="password" class="form-control custom-field @error('password') is-invalid @enderror"
                                                    id="exampleInputPassword" placeholder="Password" name="password">
                                                <button type="button" class="password-toggle" id="togglePassword" aria-label="Tampilkan password">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                            </div>
                                            @error('password')
                                                <small class="text-danger field-error">
                                                    {{ $message }}
                                                </small>
                                            @enderror
                                        </div>
                                        <button type="submit" class="btn-login-solid">Login</button>
                                    </form>

                                    <div class="login-links">
                                        <p>
                                            Kembali ke beranda?
                                            <a href="{{ route('welcome') }}" class="link-home"><i class="fas fa-arrow-left"></i> Klik Disini</a>
                                        </p>
                                        <a href="{{ route('register') }}" class="small link-register">Belum punya akun? Register dulu!</a>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Core plugin JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('sbadmin2/js/sb-admin-2.min.js') }}"></script>
    <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>

    <script>
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('exampleInputPassword');

        togglePassword.addEventListener('click', function () {
            const visible = passwordInput.type === 'password';
            passwordInput.type = visible ? 'text' : 'password';
            this.innerHTML = visible ? '<i class="fas fa-eye-slash"></i>' : '<i class="fas fa-eye"></i>';
            this.setAttribute('aria-label', visible ? 'Sembunyikan password' : 'Tampilkan password');
        });
    </script>

    @session('success')
        <script>
        Swal.fire({
        title: "Sukses",
        text: "{{ session('success') }}",
        icon: "success"
        });  
    </script>
    @endsession
    @session('error')
        <script>
        Swal.fire({
        title: "Gagal",
        text: "{{ session('error') }}",
        icon: "error"
        });  
    </script>
    @endsession

</body>

</html>
