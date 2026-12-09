(function () {
    var data = window.dashboardAdminData || {};
    var isDarkMode = document.body.classList.contains('dark-mode');
    var textColor = isDarkMode ? '#94a3b8' : '#64748b';
    var gridColor = isDarkMode ? 'rgba(51, 65, 85, 0.5)' : 'rgba(226, 232, 240, 0.85)';

    window.adminDashboardCharts = window.adminDashboardCharts || {};

    var ctxBar = document.getElementById("grafikTugasBulanan");
    if (ctxBar) {
        window.adminDashboardCharts.tugasBulanan = new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"],
                datasets: [{
                    label: "Jumlah Tugas",
                    backgroundColor: "#0d9488",
                    hoverBackgroundColor: "#0f766e",
                    borderColor: "#0d9488",
                    borderRadius: 6,
                    data: data.dataTugasBulanan || [],
                }],
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                legend: { display: false },
                scales: {
                    xAxes: [{
                        gridLines: { display: false },
                        ticks: { fontColor: textColor }
                    }],
                    yAxes: [{
                        gridLines: { color: gridColor, drawBorder: false },
                        ticks: { beginAtZero: true, stepSize: 1, precision: 0, fontColor: textColor }
                    }]
                }
            }
        });
    }

    var ctxDoughnut = document.getElementById("grafikStatusKaryawan");
    if (ctxDoughnut) {
        window.adminDashboardCharts.statusKaryawan = new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: ["Sudah Ditugaskan", "Belum Ditugaskan"],
                datasets: [{
                    data: [data.jumlahDitugaskan || 0, data.jumlahBelum || 0],
                    backgroundColor: ['#10b981', '#ef4444'],
                    hoverBackgroundColor: ['#059669', '#dc2626'],
                    borderWidth: 2,
                    borderColor: isDarkMode ? '#1e293b' : '#ffffff',
                }],
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                cutoutPercentage: 70,
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: { fontColor: textColor, boxWidth: 12, padding: 14 }
                }
            }
        });
    }

    var ctxStatusTugas = document.getElementById("chartStatusPenyelesaianTugas");
    if (ctxStatusTugas) {
        var tugasDone = data.jmlTugasSelesai || 0;
        var tugasProg = data.jmlTugasProses || 0;
        var tugasLate = data.jmlTugasTerlambat || 0;
        var hasTugasData = (tugasDone + tugasProg + tugasLate) > 0;

        window.adminDashboardCharts.statusPenyelesaianTugas = new Chart(ctxStatusTugas, {
            type: 'doughnut',
            data: {
                labels: hasTugasData
                    ? ['Selesai', 'Dalam Proses', 'Melewati Deadline']
                    : ['Belum Ada Data'],
                datasets: [{
                    data: hasTugasData ? [tugasDone, tugasProg, tugasLate] : [1],
                    backgroundColor: hasTugasData ? ['#10b981', '#f59e0b', '#ef4444'] : ['#cbd5e1'],
                    hoverBackgroundColor: hasTugasData ? ['#059669', '#d97706', '#dc2626'] : ['#cbd5e1'],
                    borderWidth: 2,
                    borderColor: isDarkMode ? '#1e293b' : '#ffffff',
                }],
            },
            options: {
                maintainAspectRatio: false,
                responsive: true,
                cutoutPercentage: 70,
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: { fontColor: textColor, boxWidth: 12, padding: 12 }
                }
            }
        });
    }

    // Live Search & Client-Side Sorting Tabel Performa Karyawan
    var searchInput = document.getElementById('searchPerformaKaryawan');
    var tbodyPerforma = document.getElementById('tbodyPerformaKaryawan');
    var emptySearchRow = document.getElementById('performaEmptySearch');

    function refreshPerformaRowNumbers() {
        if (!tbodyPerforma) return;
        var rows = tbodyPerforma.querySelectorAll('tr.performa-row');
        var visibleIdx = 0;
        rows.forEach(function (row) {
            if (row.style.display !== 'none') {
                visibleIdx++;
                var numCell = row.querySelector('.row-num');
                if (numCell) numCell.textContent = visibleIdx;
            }
        });
        if (emptySearchRow) {
            emptySearchRow.style.display = (rows.length > 0 && visibleIdx === 0) ? '' : 'none';
        }
    }

    if (searchInput && tbodyPerforma) {
        searchInput.addEventListener('input', function () {
            var keyword = this.value.trim().toLowerCase();
            var rows = tbodyPerforma.querySelectorAll('tr.performa-row');
            rows.forEach(function (row) {
                var nama = row.getAttribute('data-nama') || '';
                row.style.display = nama.indexOf(keyword) !== -1 ? '' : 'none';
            });
            refreshPerformaRowNumbers();
        });
    }

    var sortableHeaders = document.querySelectorAll('#tabelPerformaKaryawan th.sortable-th');
    var currentSort = { key: null, dir: 'desc' };

    sortableHeaders.forEach(function (th) {
        th.addEventListener('click', function () {
            if (!tbodyPerforma) return;
            var key = this.getAttribute('data-sort-key');
            var type = this.getAttribute('data-sort-type') || 'number';

            if (currentSort.key === key) {
                currentSort.dir = currentSort.dir === 'asc' ? 'desc' : 'asc';
            } else {
                currentSort.key = key;
                currentSort.dir = type === 'text' ? 'asc' : 'desc';
            }

            sortableHeaders.forEach(function (header) {
                header.classList.remove('is-sorted');
                var icon = header.querySelector('.sort-icon');
                if (icon) icon.className = 'fas fa-sort sort-icon';
            });
            this.classList.add('is-sorted');
            var activeIcon = this.querySelector('.sort-icon');
            if (activeIcon) {
                activeIcon.className = 'fas fa-sort-' + (currentSort.dir === 'asc' ? 'up' : 'down') + ' sort-icon';
            }

            var rows = Array.prototype.slice.call(tbodyPerforma.querySelectorAll('tr.performa-row'));
            rows.sort(function (a, b) {
                var valA = a.getAttribute('data-' + key) || '';
                var valB = b.getAttribute('data-' + key) || '';

                if (type === 'number') {
                    var numA = parseFloat(valA);
                    var numB = parseFloat(valB);
                    if (isNaN(numA)) numA = 0;
                    if (isNaN(numB)) numB = 0;
                    return currentSort.dir === 'asc' ? numA - numB : numB - numA;
                }

                return currentSort.dir === 'asc'
                    ? valA.localeCompare(valB)
                    : valB.localeCompare(valA);
            });

            rows.forEach(function (row) {
                tbodyPerforma.insertBefore(row, emptySearchRow || null);
            });
            refreshPerformaRowNumbers();
        });
    });

    // Modal Detail Performa Karyawan
    var detailButtons = document.querySelectorAll('.btn-emp-detail');
    detailButtons.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var uid = this.getAttribute('data-user-id') || '';
            var nama = this.getAttribute('data-nama') || '-';
            var persen = parseInt(this.getAttribute('data-persen') || '0', 10);
            var terlambat = parseInt(this.getAttribute('data-terlambat') || '0', 10);
            var tSelesai = parseInt(this.getAttribute('data-tugas-selesai') || '0', 10);
            var tTotal = parseInt(this.getAttribute('data-tugas-total') || '0', 10);
            var logbook = parseInt(this.getAttribute('data-logbook') || '0', 10);

            document.getElementById('detailNamaKaryawan').textContent = nama;
            document.getElementById('detailPersenHadir').textContent = persen + '%';
            document.getElementById('detailTotalTerlambat').textContent = terlambat + ' kali';
            document.getElementById('detailRasioTugas').textContent = tSelesai + ' / ' + tTotal;
            document.getElementById('detailTotalLogbook').textContent = logbook + ' catatan';

            var catatanEl = document.getElementById('detailCatatanPerforma');
            if (persen < 80 || terlambat > 2) {
                catatanEl.className = 'alert alert-warning border mt-3 mb-0 small';
                catatanEl.innerHTML = '<i class="fas fa-exclamation-circle mr-1"></i> Karyawan ini perlu tindak lanjut kedisiplinan (kehadiran ' + persen + '%, terlambat ' + terlambat + ' kali).';
            } else {
                catatanEl.className = 'alert alert-success border mt-3 mb-0 small';
                catatanEl.innerHTML = '<i class="fas fa-check-circle mr-1"></i> Performa kehadiran dan penyelesaian tugas berada pada jalur yang baik.';
            }

            var baseParams = 'bulan=' + encodeURIComponent(data.bulan || '') + '&tahun=' + encodeURIComponent(data.tahun || '') + (uid ? '&user_id=' + encodeURIComponent(uid) : '');
            document.getElementById('detailBtnFilterDashboard').href = (data.dashboardUrl || '') + "?" + baseParams;
            document.getElementById('detailBtnExportExcel').href = (data.exportExcelUrl || '') + "?" + baseParams;
            var editBtn = document.getElementById('detailBtnEditUser');
            if (uid) {
                editBtn.href = (data.userEditUrl || '') + "/" + encodeURIComponent(uid);
                editBtn.style.display = '';
            } else {
                editBtn.style.display = 'none';
            }

            if (window.jQuery && window.jQuery('#modalDetailPerformaKaryawan').modal) {
                window.jQuery('#modalDetailPerformaKaryawan').modal('show');
            }
        });
    });
})();
