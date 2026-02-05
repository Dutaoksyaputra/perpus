<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">

<style>
    :root {
        --primary: #2563eb;
        --primary-light: #eff6ff;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --slate-50: #f8fafc;
        --slate-100: #f1f5f9;
        --slate-200: #e2e8f0;
        --text-dark: #1e293b;
        --text-blue: #003087; /* Pengganti hitam */
        --text-muted: #7da0ca; /* Pengganti abu-abu */
    }

    body { 
        background-color: #f4f7fe; 
        color: var(--text-blue);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* --- ANIMATIONS --- */
    @keyframes slideInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-up { animation: slideInUp 0.5s ease-out forwards; }

    /* --- UI COMPONENTS --- */
    .glass-card {
        background: #ffffff;
        border: 1px solid var(--slate-100);
        border-radius: 24px;
        box-shadow: 0 10px 30px -5px rgba(0, 48, 135, 0.05);
    }

    .stat-box {
        padding: 24px;
        border-radius: 20px;
        background: #ffffff;
        border: 1px solid var(--slate-100);
        transition: 0.3s;
    }
    .stat-box:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 97, 255, 0.1);
    }

    .icon-circle {
        width: 48px; height: 48px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem;
        margin-bottom: 15px;
    }

    /* --- FILTER BAR --- */
    .filter-bar {
        background: #ffffff;
        padding: 15px 25px;
        border-radius: 18px;
        display: flex; align-items: center; gap: 15px;
        margin-bottom: 25px;
    }

    .custom-select, .custom-date {
        border: 1.5px solid var(--slate-100);
        background: var(--slate-50);
        padding: 8px 15px;
        border-radius: 12px;
        outline: none;
        color: var(--text-blue);
        font-weight: 600;
        font-size: 0.9rem;
    }

    /* --- TABLE CUSTOMIZATION --- */
    .report-table { width: 100%; border-collapse: separate; border-spacing: 0 8px; }
    
    .report-table thead th {
        color: var(--text-muted);
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        padding: 10px 20px;
        border: none;
    }

    .report-table tbody tr {
        background: #ffffff;
        transition: 0.2s;
    }
    .report-table tbody tr:hover {
        background: var(--primary-light);
    }

    .report-table td {
        padding: 18px 20px;
        border-top: 1px solid var(--slate-50);
        border-bottom: 1px solid var(--slate-50);
        font-size: 0.9rem;
    }

    .report-table td:first-child { border-left: 1px solid var(--slate-50); border-radius: 15px 0 0 15px; }
    .report-table td:last-child { border-right: 1px solid var(--slate-50); border-radius: 0 15px 15px 0; }

    /* --- STATUS INDICATORS --- */
    .status-dot {
        width: 8px; height: 8px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
    }

    .pill-badge {
        padding: 6px 12px;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 700;
        display: inline-flex; align-items: center;
    }

    .bg-blue-soft { background: #eef4ff; color: var(--primary); }
    .bg-green-soft { background: #ecfdf5; color: var(--success); }
    .bg-red-soft { background: #fff1f2; color: var(--danger); }

    .btn-export {
        background: var(--primary);
        color: white;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 700;
        border: none;
        display: flex; align-items: center; gap: 8px;
        transition: 0.2s;
    }
    .btn-export:hover { background: var(--text-blue); transform: translateY(-2px); }

</style>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-end mb-5 animate-up">
        <div>
            <h3 class="fw-bold mb-1" style="color: var(--text-blue);">Laporan Peminjaman</h3>
            <p class="text-muted mb-0">Monitor data peminjaman buku secara periodik</p>
        </div>
        <button class="btn-export shadow-sm">
            <i class="mdi mdi-printer-outline"></i> Cetak Laporan
        </button>
    </div>

    <div class="row g-4 mb-5 animate-up" style="animation-delay: 0.1s;">
        <div class="col-md-3">
            <div class="stat-box shadow-sm">
                <div class="icon-circle bg-blue-soft"><i class="mdi mdi-swap-horizontal"></i></div>
                <h3 class="fw-bold mb-0">1,248</h3>
                <small class="text-muted fw-bold">Total Transaksi</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box shadow-sm">
                <div class="icon-circle bg-green-soft"><i class="mdi mdi-book-check-outline"></i></div>
                <h3 class="fw-bold mb-0">852</h3>
                <small class="text-muted fw-bold">Buku Kembali</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box shadow-sm">
                <div class="icon-circle" style="background: #fff4e5; color: var(--warning);"><i class="mdi mdi-timer-sand"></i></div>
                <h3 class="fw-bold mb-0">384</h3>
                <small class="text-muted fw-bold">Masih Dipinjam</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-box shadow-sm">
                <div class="icon-circle bg-red-soft"><i class="mdi mdi-alert-circle-outline"></i></div>
                <h3 class="fw-bold mb-0">12</h3>
                <small class="text-muted fw-bold">Terlambat</small>
            </div>
        </div>
    </div>

    <div class="glass-card p-4 animate-up" style="animation-delay: 0.2s;">
        <div class="filter-bar border-bottom rounded-0 mb-4 px-0">
            <div class="d-flex align-items-center">
                <i class="mdi mdi-filter-variant text-primary me-2"></i>
                <span class="fw-bold small text-muted uppercase">Filter:</span>
            </div>
            <input type="date" class="custom-date" value="2026-01-01">
            <span class="text-muted small fw-bold">s/d</span>
            <input type="date" class="custom-date" value="2026-02-03">
            <select class="custom-select">
                <option>Semua Status</option>
                <option>Dipinjam</option>
                <option>Kembali</option>
            </select>
            <div class="ms-auto" style="width: 250px;">
                <div class="position-relative">
                    <i class="mdi mdi-magnify position-absolute" style="left: 12px; top: 10px; color: var(--text-muted);"></i>
                    <input type="text" class="custom-date w-100 ps-5" placeholder="Cari peminjam...">
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="report-table">
                <thead>
                    <tr>
                        <th>Peminjam</th>
                        <th>Koleksi Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <b class="d-block">Raka Julian</b>
                            <small class="text-muted">ID: #102190</small>
                        </td>
                        <td>
                            <b class="d-block">Filosofi Teras</b>
                            <small class="text-muted">BK-882</small>
                        </td>
                        <td>12 Jan 2026</td>
                        <td>19 Jan 2026</td>
                        <td>
                            <span class="pill-badge bg-green-soft">
                                <span class="status-dot" style="background: var(--success);"></span>Sudah Kembali
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b class="d-block">Siti Aminah</b>
                            <small class="text-muted">ID: #102201</small>
                        </td>
                        <td>
                            <b class="d-block">Atomic Habits</b>
                            <small class="text-muted">BK-441</small>
                        </td>
                        <td>28 Jan 2026</td>
                        <td>04 Feb 2026</td>
                        <td>
                            <span class="pill-badge bg-blue-soft">
                                <span class="status-dot" style="background: var(--primary);"></span>Sedang Dipinjam
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <b class="d-block">Budi Santoso</b>
                            <small class="text-muted">ID: #102188</small>
                        </td>
                        <td>
                            <b class="d-block">Laskar Pelangi</b>
                            <small class="text-muted">BK-102</small>
                        </td>
                        <td>15 Jan 2026</td>
                        <td>22 Jan 2026</td>
                        <td>
                            <span class="pill-badge bg-red-soft">
                                <span class="status-dot" style="background: var(--danger);"></span>Terlambat
                            </span>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
            <p class="small text-muted mb-0">Menampilkan 1-10 dari 1,248 data</p>
            <div class="d-flex gap-2">
                <button class="btn btn-sm btn-light border rounded-circle" style="width:36px; height:36px;"><i class="mdi mdi-chevron-left"></i></button>
                <button class="btn btn-sm btn-primary rounded-pill px-3 fw-bold">1</button>
                <button class="btn btn-sm btn-light border rounded-pill px-3">2</button>
                <button class="btn btn-sm btn-light border rounded-circle" style="width:36px; height:36px;"><i class="mdi mdi-chevron-right"></i></button>
            </div>
        </div>
    </div>
</div>