 <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('sbadmin2/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/js/sb-admin-2.js') }}"></script>
    <!-- Page level plugins -->
    <script src="{{ asset('sbadmin2/vendor/datatables/jquery.dataTables.min.js') }}"></script>
    <script src="{{ asset('sbadmin2/vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>

    <!-- Page level custom scripts -->
    <script src="{{ asset('sbadmin2/js/demo/datatables-demo.js') }}"></script>
    <script src="{{ asset('sweetalert2/dist/sweetalert2.all.min.js') }}"></script>
    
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

    <script>
    const btnLight = document.getElementById('btnLight');
    const btnDark = document.getElementById('btnDark');
    const themeIcon = document.getElementById('themeIcon');
    const themeLabel = document.getElementById('themeLabel');

    function applyTheme(mode) {
        if (mode === 'dark') {
            document.body.classList.add('dark-mode');
            btnDark.className = 'btn btn-info text-white px-2 py-0';
            btnLight.className = 'btn btn-outline-secondary px-2 py-0';
            themeIcon.className = 'fas fa-moon fa-sm fa-fw mr-2 text-info';
            themeLabel.textContent = 'Mode Gelap';
        } else {
            document.body.classList.remove('dark-mode');
            btnLight.className = 'btn btn-warning text-white px-2 py-0';
            btnDark.className = 'btn btn-outline-secondary px-2 py-0';
            themeIcon.className = 'fas fa-sun fa-sm fa-fw mr-2 text-warning';
            themeLabel.textContent = 'Mode Cerah';
        }
        localStorage.setItem('theme', mode);
    }

    applyTheme(localStorage.getItem('theme') || 'light');

    btnLight.addEventListener('click', function (e) {
        e.stopPropagation();
        applyTheme('light');
    });

    btnDark.addEventListener('click', function (e) {
        e.stopPropagation();
        applyTheme('dark');
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const skeleton = document.getElementById('page-skeleton');
        const realContent = document.getElementById('page-real-content');

        function tampilkankonten(){
            if (skeleton) skeleton.style.display = 'none';
            if (realContent) realContent.style.display = 'block'
        }

        setTimeout(tampilkankonten, 250);

        window.addEventListener('pageshow', function (event) {
            if (event.persisted) tampilkankonten();
        });

        document.querySelectorAll('.sidebar a.nav-link').forEach(link => {
            link.addEventListener('click', function () {
                const href = this.getAttribute('href');
                if (!href || href.startsWith('#') || this.hasAttribute('data-toggle')) return;
                if (href.includes('pdf') || href.includes('excel')) return;

                if (skeleton && realContent) {
                    realContent.style.display = 'none';
                    skeleton.style.display = 'block';
                }
            });
        });
    });
</script>

</body>

</html>