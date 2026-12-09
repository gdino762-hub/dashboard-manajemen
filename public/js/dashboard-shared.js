document.addEventListener('DOMContentLoaded', function () {
    var data = window.dashboardSharedData || {};
    var isDarkMode = document.body.classList.contains('dark-mode');
    var textColor  = isDarkMode ? '#94a3b8' : '#64748b';
    var gridColor  = isDarkMode ? 'rgba(51, 65, 85, 0.5)' : 'rgba(226, 232, 240, 0.85)';

    var dataHadir     = data.rekapHadirBulanan || [];
    var dataTerlambat = data.rekapTerlambatBulanan || [];
    var dataIzin      = data.rekapIzinBulanan || [];
    var labelBulanTugas       = data.labelBulan || [];
    var dataTugasSelesai      = data.tugasSelesaiBulanan || [];
    var dataTugasBelumSelesai = data.tugasBelumSelesaiBulanan || [];
    var logbookTerisi = parseInt(data.totalLogbookTerisi || 0, 10);
    var logbookBelum  = parseInt(data.belumIsiLogbook || 0, 10);

    var ctxKehadiran = document.getElementById('chartTrenKehadiran');
    var chartKehadiran = null;

    if (ctxKehadiran) {
        chartKehadiran = new Chart(ctxKehadiran, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                datasets: [
                    {
                        label: 'Hadir Tepat Waktu',
                        data: dataHadir,
                        backgroundColor: '#10b981',
                        hoverBackgroundColor: '#059669'
                    },
                    {
                        label: 'Terlambat',
                        data: dataTerlambat,
                        backgroundColor: '#f59e0b',
                        hoverBackgroundColor: '#d97706'
                    },
                    {
                        label: 'Izin',
                        data: dataIzin,
                        backgroundColor: '#ff6b4a',
                        hoverBackgroundColor: '#e85a3a'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    position: 'bottom',
                    labels: { fontColor: textColor, boxWidth: 12, padding: 16 }
                },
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

    var ctxLogbook = document.getElementById('chartKepatuhanLogbook');
    var chartLogbook = null;

    if (ctxLogbook) {
        var hasData = (logbookTerisi + logbookBelum) > 0;
        chartLogbook = new Chart(ctxLogbook, {
            type: 'doughnut',
            data: {
                labels: hasData ? ['Sudah Isi Logbook', 'Belum Isi Logbook'] : ['Belum Ada Data'],
                datasets: [{
                    data: hasData ? [logbookTerisi, logbookBelum] : [1],
                    backgroundColor: hasData ? ['#0d9488', '#ff6b4a'] : ['#cbd5e1'],
                    borderWidth: 2,
                    borderColor: isDarkMode ? '#1e293b' : '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutoutPercentage: 70,
                legend: {
                    position: 'bottom',
                    labels: { fontColor: textColor, boxWidth: 12, padding: 14 }
                }
            }
        });
    }

    var ctxKinerjaTugas = document.getElementById('chartKinerjaTugas');
    var chartKinerjaTugas = null;

    if (ctxKinerjaTugas) {
        chartKinerjaTugas = new Chart(ctxKinerjaTugas, {
            type: 'bar',
            data: {
                labels: labelBulanTugas,
                datasets: [
                    {
                        label: 'Tugas Selesai',
                        data: dataTugasSelesai,
                        backgroundColor: '#10b981',
                        hoverBackgroundColor: '#059669',
                        borderColor: '#10b981',
                        borderWidth: 1
                    },
                    {
                        label: 'Tugas Belum Selesai',
                        data: dataTugasBelumSelesai,
                        backgroundColor: '#f59e0b',
                        hoverBackgroundColor: '#d97706',
                        borderColor: '#f59e0b',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                tooltips: {
                    mode: 'index',
                    intersect: false
                },
                legend: {
                    position: 'bottom',
                    labels: { fontColor: textColor, boxWidth: 12, padding: 16 }
                },
                scales: {
                    xAxes: [{
                        gridLines: { display: false },
                        ticks: { fontColor: textColor }
                    }],
                    yAxes: [{
                        gridLines: { color: gridColor, drawBorder: false },
                        ticks: {
                            beginAtZero: true,
                            precision: 0,
                            fontColor: textColor
                        }
                    }]
                }
            }
        });
    }

    var observer = new MutationObserver(function () {
        var dark = document.body.classList.contains('dark-mode');
        var newText = dark ? '#94a3b8' : '#64748b';
        var newGrid = dark ? 'rgba(51, 65, 85, 0.5)' : 'rgba(226, 232, 240, 0.85)';

        if (chartKehadiran) {
            chartKehadiran.options.legend.labels.fontColor = newText;
            chartKehadiran.options.scales.xAxes[0].ticks.fontColor = newText;
            chartKehadiran.options.scales.yAxes[0].ticks.fontColor = newText;
            chartKehadiran.options.scales.yAxes[0].gridLines.color = newGrid;
            chartKehadiran.update();
        }

        if (chartLogbook) {
            chartLogbook.data.datasets[0].borderColor = dark ? '#1e293b' : '#ffffff';
            chartLogbook.options.legend.labels.fontColor = newText;
            chartLogbook.update();
        }

        if (chartKinerjaTugas) {
            chartKinerjaTugas.options.legend.labels.fontColor = newText;
            chartKinerjaTugas.options.scales.xAxes[0].ticks.fontColor = newText;
            chartKinerjaTugas.options.scales.yAxes[0].ticks.fontColor = newText;
            chartKinerjaTugas.options.scales.yAxes[0].gridLines.color = newGrid;
            chartKinerjaTugas.update();
        }

        if (window.adminDashboardCharts) {
            var adminCharts = window.adminDashboardCharts;
            if (adminCharts.tugasBulanan) {
                adminCharts.tugasBulanan.options.scales.xAxes[0].ticks.fontColor = newText;
                adminCharts.tugasBulanan.options.scales.yAxes[0].ticks.fontColor = newText;
                adminCharts.tugasBulanan.options.scales.yAxes[0].gridLines.color = newGrid;
                adminCharts.tugasBulanan.update();
            }
            if (adminCharts.statusKaryawan) {
                adminCharts.statusKaryawan.data.datasets[0].borderColor = dark ? '#1e293b' : '#ffffff';
                adminCharts.statusKaryawan.options.legend.labels.fontColor = newText;
                adminCharts.statusKaryawan.update();
            }
            if (adminCharts.statusPenyelesaianTugas) {
                adminCharts.statusPenyelesaianTugas.data.datasets[0].borderColor = dark ? '#1e293b' : '#ffffff';
                adminCharts.statusPenyelesaianTugas.options.legend.labels.fontColor = newText;
                adminCharts.statusPenyelesaianTugas.update();
            }
        }
    });

    observer.observe(document.body, { attributes: true, attributeFilter: ['class'] });

    function syncExportLinks() {
        var params = new URLSearchParams();
        var elBulan = document.getElementById('filterBulan');
        var elTahun = document.getElementById('filterTahun');
        var elUser  = document.getElementById('filterKaryawan');

        if (elBulan) params.set('bulan', elBulan.value);
        if (elTahun) params.set('tahun', elTahun.value);
        if (elUser && elUser.value) params.set('user_id', elUser.value);

        var query = params.toString();
        var btnExcel = document.getElementById('btnExportExcel');
        var btnExcelTable = document.getElementById('btnExportExcelTable');
        var btnPdf   = document.getElementById('btnExportPdf');

        if (btnExcel) btnExcel.href = (data.exportExcelUrl || '') + (query ? '?' + query : '');
        if (btnExcelTable) btnExcelTable.href = (data.exportExcelUrl || '') + (query ? '?' + query : '');
        if (btnPdf)   btnPdf.href   = (data.exportPdfUrl || '') + (query ? '?' + query : '');
    }

    ['filterBulan', 'filterTahun', 'filterKaryawan'].forEach(function (id) {
        var el = document.getElementById(id);
        if (el) el.addEventListener('change', syncExportLinks);
    });
    syncExportLinks();
});
