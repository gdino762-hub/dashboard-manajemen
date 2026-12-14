<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Employee Operations | Dashboard Monitoring Kinerja & Aktivitas Tim</title>
  <meta name="description" content="Sistem informasi ManajemenTugas untuk membagikan, mengerjakan, memantau, dan melaporkan tugas tim dalam satu dashboard yang bersih.">
  <meta name="keywords" content="manajemen tugas, sistem informasi tugas, dashboard admin, tugas karyawan, laporan tugas">

  <link rel="icon" href="data:image/svg+xml,%3Csvg%20xmlns='http://www.w3.org/2000/svg'%20viewBox='0%200%2024%2024'%3E%3Crect%20width='24'%20height='24'%20rx='6'%20fill='%230d9488'/%3E%3Cpath%20d='M7%2012.5l3%203%207-7'%20fill='none'%20stroke='white'%20stroke-width='2.2'%20stroke-linecap='round'%20stroke-linejoin='round'/%3E%3C/svg%3E">

  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

  <link href="{{ asset('enno/assets/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('enno/assets/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">

  <link href="{{ asset('css/landing.css') }}" rel="stylesheet">
</head>

<body>

  <nav class="navbar navbar-expand-lg site-navbar sticky-top" aria-label="Navigasi utama">
    <div class="container">
      <a class="navbar-brand" href="#hero">
        <span class="brand-mark"><i class="bi bi-check2-square" aria-hidden="true"></i></span>
        <span class="brand-name">Employee Operations</span>
      </a>

      <button class="navbar-toggler site-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavigation" aria-controls="mainNavigation" aria-expanded="false" aria-label="Buka menu navigasi">
        <i class="bi bi-list" aria-hidden="true"></i>
      </button>

      <div class="collapse navbar-collapse" id="mainNavigation">
        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
          <li class="nav-item"><a class="nav-link active" aria-current="page" href="#hero">Beranda</a></li>
          <li class="nav-item"><a class="nav-link" href="#keunggulan">Keunggulan</a></li>
          <li class="nav-item"><a class="nav-link" href="#peran">Peran Pengguna</a></li>
          <li class="nav-item"><a class="nav-link" href="#alur">Alur Kerja</a></li>
          <li class="nav-item"><a class="nav-link" href="#kontak">Kontak</a></li>
        </ul>
        <div class="nav-action d-flex">
          @auth
            <a class="btn btn-main-custom btn-nav" href="{{ route('dashboard') }}">Dashboard</a>
          @endauth
          @guest
            <a class="btn btn-main-custom btn-nav" href="{{ route('login') }}">Login</a>
            <a class="btn btn-accent-custom btn-nav" href="{{ route('register') }}">Daftar</a>
          @endguest
        </div>
      </div>
    </div>
  </nav>

  <main>
    <section id="hero" class="hero-section">
      <div class="container">
        <div class="row g-5 align-items-center">
          <div class="col-lg-6">
            <span class="hero-badge">Sistem Informasi Employee Operations</span>
            <h1 class="hero-title">Kelola Pembagian dan <span>Progres Tugas Tim</span> Tanpa Ribet</h1>
            <p class="hero-lead">Employee Operations membantu Admin mendistribusikan pekerjaan, Karyawan menyelesaikan tugas tepat waktu, dan tim memantau progres serta laporan dalam satu dashboard yang mudah dipahami.</p>
            <div class="hero-actions">
              @auth
                <a href="{{ route('dashboard') }}" class="btn btn-main-custom btn-hero">Buka Dashboard</a>
              @endauth
              @guest
                <a href="{{ route('login') }}" class="btn btn-main-custom btn-hero">Masuk ke Sistem</a>
              @endguest
              <a href="#alur" class="btn btn-outline-custom btn-hero">Lihat Cara Kerja</a>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="preview-shell">
              <div class="preview-bar">
                <span class="preview-dot"></span>
                <span class="preview-dot"></span>
                <span class="preview-dot"></span>
                <span class="preview-title">Dashboard Employee Operations</span>
              </div>
              <div class="preview-body">
                <div class="preview-head d-flex justify-content-between align-items-center">
                  <div>
                    <span class="preview-eyebrow">Ringkasan Hari Ini</span>
                    <h3 class="preview-heading">Progres Tugas Tim</h3>
                  </div>
                  <span class="preview-date">Diperbarui hari ini</span>
                </div>

                <div class="row g-3 mt-1 preview-stats">
                  <div class="col-4">
                    <div class="preview-stat is-highlight">
                      <span>Total Tugas</span>
                      <strong>{{ $totalTugas }}</strong>
                    </div>
                  </div>
                  <div class="col-4">
                    <div class="preview-stat is-sky">
                      <span>Proses</span>
                      <strong>{{ $tugasProses }}</strong>
                    </div>
                  </div>
                  <div class="col-4">
                    <div class="preview-stat is-emerald">
                      <span>Selesai</span>
                      <strong>{{ $tugasSelesai }}</strong>
                    </div>
                  </div>
                </div>

                <div class="preview-list">
                  <div class="preview-list-head">
                    <span>Tugas Terbaru</span>
                    <a class="preview-link text-decoration-none" href="{{ \Illuminate\Support\Facades\Auth::check() ? route('dashboard') : route('login') }}"><span>Lihat semua</span></a>
                  </div>
                  <div class="preview-task-list">
                  @forelse ($tugasTerbaru as $item)
                    <div class="task-row task-tone-{{ ($loop->index % 4) + 1 }} {{ $item->status == 'selesai' ? 'task-done' : 'task-process' }}">
                      <span class="task-icon"><i class="bi bi-check2-square" aria-hidden="true"></i></span>
                      <div class="task-copy">
                        <strong>{{ \Illuminate\Support\Str::limit($item->tugas, 40) }}</strong>
                        <small>{{ $item->user->nama ?? 'Karyawan' }} · {{ \Carbon\Carbon::parse($item->tanggal_selesai)->locale('id')->translatedFormat('d M Y') }}</small>
                      </div>
                      @if ($item->status == 'selesai')
                        <span class="status-badge status-done">Selesai</span>
                      @else
                        <span class="status-badge status-process">Proses</span>
                      @endif
                    </div>
                  @empty
                    <div class="task-row task-tone-1">
                      <span class="task-icon"><i class="bi bi-check2-square" aria-hidden="true"></i></span>
                      <div class="task-copy">
                        <strong>Belum ada data tugas yang tercatat.</strong>
                      </div>
                      <span></span>
                    </div>
                  @endforelse
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="keunggulan" class="section">
      <div class="container">
        <div class="section-heading">
          <span class="section-eyebrow">Keunggulan Utama</span>
          <h2>Semua yang Dibutuhkan untuk Mengelola Tugas</h2>
          <p>Fitur ringkas yang fokus pada hal penting: pembagian kerja yang jelas, status yang mudah dipantau, dan laporan yang siap digunakan.</p>
        </div>

        <div class="row g-4 feature-grid">
          <div class="col-md-4">
            <article class="soft-card feature-card">
              <div class="feature-icon"><i class="bi bi-diagram-3" aria-hidden="true"></i></div>
              <h3>Distribusi Tugas Terpusat</h3>
              <p>Admin dapat membuat, menjadwalkan, dan menugaskan pekerjaan ke karyawan secara terstruktur.</p>
            </article>
          </div>
          <div class="col-md-4">
            <article class="soft-card feature-card">
              <div class="feature-icon"><i class="bi bi-calendar2-check" aria-hidden="true"></i></div>
              <h3>Tenggat Waktu Jelas</h3>
              <p>Setiap tugas memiliki batas waktu yang mudah dipantau agar pekerjaan tetap tertjadwal.</p>
            </article>
          </div>
          <div class="col-md-4">
            <article class="soft-card feature-card">
              <div class="feature-icon"><i class="bi bi-activity" aria-hidden="true"></i></div>
              <h3>Monitoring Status Real-Time</h3>
              <p>Pantau perkembangan tugas yang sedang dikerjakan hingga selesai langsung dari ringkasan dashboard.</p>
            </article>
          </div>
          <div class="col-md-4">
            <article class="soft-card feature-card">
              <div class="feature-icon"><i class="bi bi-file-earmark-arrow-down" aria-hidden="true"></i></div>
              <h3>Ekspor Laporan Praktis</h3>
              <p>Unduh rekap data tugas dan karyawan ke format laporan secara cepat tanpa rekap manual.</p>
            </article>
          </div>
          <div class="col-md-4">
            <article class="soft-card feature-card">
              <div class="feature-icon"><i class="bi bi-shield-check" aria-hidden="true"></i></div>
              <h3>Akses Sesuai Peran</h3>
              <p>Admin dan Karyawan mendapatkan tampilan yang fokus pada tanggung jawab masing-masing.</p>
            </article>
          </div>
          <div class="col-md-4">
            <article class="soft-card feature-card">
              <div class="feature-icon"><i class="bi bi-list-check" aria-hidden="true"></i></div>
              <h3>Daftar Tugas Terbaru</h3>
              <p>Lihat ringkasan tugas terkini dan statusnya dalam satu tampilan yang mudah dipahami.</p>
            </article>
          </div>
        </div>
      </div>
    </section>

    <section id="peran" class="section section-soft">
      <div class="container">
        <div class="section-heading">
          <span class="section-eyebrow">Peran Pengguna</span>
          <h2>Satu Sistem, Dua Kebutuhan yang Jelas</h2>
          <p>Admin dan Karyawan mendapatkan tampilan yang disesuaikan dengan tanggung jawab masing-masing.</p>
        </div>

        <ul class="nav nav-pills role-tabs justify-content-center gap-2 mb-5" id="roleTab" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link role-tab-admin active" id="admin-tab" data-bs-toggle="pill" data-bs-target="#admin-panel" type="button" role="tab" aria-controls="admin-panel" aria-selected="true">Untuk Admin</button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link role-tab-karyawan" id="karyawan-tab" data-bs-toggle="pill" data-bs-target="#karyawan-panel" type="button" role="tab" aria-controls="karyawan-panel" aria-selected="false">Untuk Karyawan</button>
          </li>
        </ul>

        <div class="tab-content" id="roleTabContent">
          <div class="tab-pane fade show active" id="admin-panel" role="tabpanel" aria-labelledby="admin-tab">
            <div class="role-panel role-panel-admin">
              <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                  <h3>Kendali Penuh atas Data dan Penugasan</h3>
                  <p class="role-intro">Admin memegang kendali atas seluruh proses, mulai dari data karyawan hingga laporan akhir, tanpa perpindahan tools yang berbeda.</p>
                  <ul class="role-list">
                    <li><i class="bi bi-people" aria-hidden="true"></i><span>Mengelola data karyawan dalam satu tempat yang rapi.</span></li>
                    <li><i class="bi bi-calendar2-check" aria-hidden="true"></i><span>Membagikan tugas beserta tenggat waktu yang jelas.</span></li>
                    <li><i class="bi bi-bar-chart-line" aria-hidden="true"></i><span>Memantau grafik progres tugas secara langsung.</span></li>
                    <li><i class="bi bi-printer" aria-hidden="true"></i><span>Mencetak dan mengunduh laporan kapan saja dibutuhkan.</span></li>
                  </ul>
                </div>
                <div class="col-lg-5">
                  <div class="role-visual role-visual-admin">
                    <span class="role-visual-title">Panel Admin</span>
                    <div class="role-visual-row"><span>Total karyawan</span><strong>{{ $totalKaryawan }}</strong></div>
                    <div class="role-visual-row"><span>Tugas aktif</span><strong>{{ $tugasProses }}</strong></div>
                    <div class="role-visual-row"><span>Laporan bulan ini</span><span class="mini-badge badge-emerald">{{ $totalTugas > 0 ? 'Siap' : 'Belum ada' }}</span></div>
                    <div class="role-visual-row"><span>Progres tim</span><span class="mini-badge badge-teal">{{ $progresTim }}%</span></div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="tab-pane fade" id="karyawan-panel" role="tabpanel" aria-labelledby="karyawan-tab">
            <div class="role-panel role-panel-karyawan">
              <div class="row g-4 align-items-center">
                <div class="col-lg-7">
                  <h3>Fokus pada Tugas Tanpa Gangguan</h3>
                  <p class="role-intro">Karyawan melihat semua pekerjaan yang menjadi tanggung jawabnya dan memperbarui status dengan cepat dari dashboard pribadi.</p>
                  <ul class="role-list">
                    <li><i class="bi bi-list-check" aria-hidden="true"></i><span>Melihat daftar tugas pribadi yang diberikan Admin.</span></li>
                    <li><i class="bi bi-alarm" aria-hidden="true"></i><span>Memantau batas waktu pengerjaan setiap tugas.</span></li>
                    <li><i class="bi bi-check2-circle" aria-hidden="true"></i><span>Memperbarui status tugas menjadi selesai dalam satu klik.</span></li>
                  </ul>
                </div>
                <div class="col-lg-5">
                  <div class="role-visual role-visual-karyawan">
                    <span class="role-visual-title">Panel Karyawan</span>
                    @forelse ($tugasKaryawanList as $item)
                      <div class="role-visual-row">
                        <span>{{ \Illuminate\Support\Str::limit($item->tugas, 28) }}</span>
                        @if ($item->status == 'selesai')
                          <span class="mini-badge badge-emerald">Selesai</span>
                        @else
                          <span class="mini-badge badge-amber">Proses</span>
                        @endif
                      </div>
                    @empty
                      <div class="role-visual-row"><span>Belum ada tugas</span><span></span></div>
                    @endforelse
                    <div class="role-visual-row"><span>Tugas selesai</span><strong>{{ $tugasKaryawanSelesai }}</strong></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="alur" class="section section-soft">
      <div class="container">
        <div class="section-heading">
          <span class="section-eyebrow">Alur Kerja</span>
          <h2>Empat Langkah Menuju Tugas Selesai</h2>
          <p>Dari login hingga laporan akhir, alurnya singkat dan mudah diikuti oleh seluruh tim.</p>
        </div>

        <div class="row g-4 step-grid">
          <div class="col-md-6 col-lg-3">
            <article class="soft-card step-card">
              <span class="step-circle">1</span>
              <h3>Masuk ke Akun</h3>
              <p>Login menggunakan akun Admin atau Karyawan yang telah terdaftar di sistem.</p>
            </article>
          </div>
          <div class="col-md-6 col-lg-3">
            <article class="soft-card step-card">
              <span class="step-circle">2</span>
              <h3>Kelola &amp; Kerjakan Tugas</h3>
              <p>Admin mendistribusikan tugas, dan Karyawan mengerjakannya sesuai tenggat.</p>
            </article>
          </div>
          <div class="col-md-6 col-lg-3">
            <article class="soft-card step-card">
              <span class="step-circle">3</span>
              <h3>Update Status</h3>
              <p>Karyawan menandai tugas selesai langsung dari dashboard pribadi.</p>
            </article>
          </div>
          <div class="col-md-6 col-lg-3">
            <article class="soft-card step-card">
              <span class="step-circle">4</span>
              <h3>Pantau &amp; Laporan</h3>
              <p>Admin memantau progres tim dan mengunduh laporan saat dibutuhkan.</p>
            </article>
          </div>
        </div>
      </div>
    </section>

    <section id="kontak" class="section">
      <div class="container">
        <div class="section-heading">
          <span class="section-eyebrow">Kontak</span>
          <h2>Hubungi Tim Kami</h2>
          <p>Butuh bantuan saat mulai menggunakan sistem atau mengatur akses pengguna? Kami siap membantu.</p>
        </div>

        <div class="row g-4 align-items-stretch">
          <div class="col-lg-5">
            <div class="contact-card">
              <div class="contact-item">
                <span class="contact-icon"><i class="bi bi-geo-alt" aria-hidden="true"></i></span>
                <div>
                  <h3>Alamat</h3>
                  <p>Jl. Gn. Bulu No.89, RT.34, Bandut Lor, Argorejo, Kec. Sedayu, Kabupaten Bantul, Daerah Istimewa Yogyakarta 55752</p>
                </div>
              </div>
              <div class="contact-item">
                <span class="contact-icon"><i class="bi bi-telephone" aria-hidden="true"></i></span>
                <div>
                  <h3>Telepon</h3>
                  <p>+62 274 555 0100</p>
                </div>
              </div>
              <div class="contact-item">
                <span class="contact-icon"><i class="bi bi-envelope" aria-hidden="true"></i></span>
                <div>
                  <h3>Email</h3>
                  <p>gdino762@gmail.com</p>
                </div>
              </div>
              <p class="contact-note">Untuk bantuan akses akun, penyesuaian hak pengguna, dan pendampingan penggunaan aplikasi.</p>
            </div>
          </div>

          <div class="col-lg-7">
            <div class="map-frame">
              <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1976.3942248707945!2d110.26733428694068!3d-7.812205057668839!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a5799171c37b5%3A0x3deaa7de52592d83!2sCreativemu%20Academy%20%7C%20Pelatihan%20Digital%20Marketing%20%2C%20Live%20Streamers%20dan%20IT%20di%20Jogja!5e0!3m2!1sid!2sid!4v1794972725147!5m2!1sid!2sid" title="Lokasi Creativemu Academy di Bantul, Yogyakarta" frameborder="0" style="border:0; width: 100%; height: 360px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container">
      <div class="site-footer-inner">
        <strong>Aplikasi Manajemen Tugas</strong>
        <p>© {{ date('Y') }} Aplikasi Manajemen Tugas. Seluruh hak dilindungi.</p>
      </div>
    </div>
  </footer>

  <script src="{{ asset('enno/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script>
    const mainNavbar = document.querySelector('.site-navbar');
    const navLinks = document.querySelectorAll('.site-navbar .nav-link[href^="#"]');
    const sections = Array.from(navLinks)
      .map(link => document.querySelector(link.getAttribute('href')))
      .filter(Boolean);
    let clickTargetId = null;
    let clickReleaseTimer = null;

    function releaseClickTarget() {
      clickTargetId = null;
      window.clearTimeout(clickReleaseTimer);
    }

    function setActiveLink(id) {
      navLinks.forEach(link => {
        const isMatch = link.getAttribute('href') === `#${id}`;
        link.classList.toggle('active', isMatch);
        if (isMatch) {
          link.setAttribute('aria-current', 'page');
        } else {
          link.removeAttribute('aria-current');
        }
      });
    }

    function isClickTargetReached(id) {
      const target = document.getElementById(id);
      if (!target) {
        return true;
      }
      if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 10) {
        return true;
      }
      const targetTop = Math.max(0, target.offsetTop - mainNavbar.offsetHeight - 40);
      return Math.abs(window.scrollY - targetTop) <= 16;
    }

    function syncNavbar() {
      mainNavbar.classList.toggle('is-scrolled', window.scrollY > 12);

      if (clickTargetId && !isClickTargetReached(clickTargetId)) {
        setActiveLink(clickTargetId);
        return;
      }
      if (clickTargetId) {
        releaseClickTarget();
      }

      const scrollPosition = window.scrollY + mainNavbar.offsetHeight + 40;
      const isBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 10;

      if (isBottom && sections.length > 0) {
        setActiveLink(sections[sections.length - 1].id);
        return;
      }

      let currentId = sections[0]?.id;
      sections.forEach(section => {
        if (scrollPosition >= section.offsetTop) {
          currentId = section.id;
        }
      });

      if (currentId) {
        setActiveLink(currentId);
      }
    }

    navLinks.forEach(link => {
      link.addEventListener('click', () => {
        const targetId = link.getAttribute('href').substring(1);
        clickTargetId = targetId;
        setActiveLink(targetId);
        window.clearTimeout(clickReleaseTimer);
        clickReleaseTimer = window.setTimeout(() => {
          if (clickTargetId === targetId) {
            releaseClickTarget();
            syncNavbar();
          }
        }, 1200);
        syncNavbar();
      });
    });

    syncNavbar();
    window.addEventListener('scroll', syncNavbar, { passive: true });
  </script>

</body>

</html>
