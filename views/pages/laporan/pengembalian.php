<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">

<style>
    :root {
        --primary: #0061ff;
        --primary-soft: #eef4ff;
        --success: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
        --white: #ffffff;
        --text-blue: #003087; /* Pengganti hitam */
        --text-muted: #7da0ca; /* Pengganti abu-abu */
        --bg-body: #f8fbff;
    }

    body { 
        background-color: var(--bg-body); 
        color: var(--text-blue);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* --- ANIMATIONS --- */
    @keyframes fadeInSlide {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-entry { animation: fadeInSlide 0.5s ease-out forwards; }

    /* --- UI COMPONENTS --- */
    .glass-card {
        background: var(--white);
        border: 1px solid #eef4ff;
        border-radius: 30px;
        box-shadow: 0 10px 40px rgba(0, 48, 135, 0.04);
    }

    .stat-card-mini {
        padding: 20px;
        border-radius: 20px;
        background: var(--white);
        border: 1px solid #eef4ff;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    /* --- PENALTY BOX --- */
    .penalty-highlight {
        background: #fff5f5;
        border: 2px dashed #feb2b2;
        border-radius: 20px;
        padding: 20px;
        text-align: center;
    }

    .amount-text {
        font-size: 2rem;
        font-weight: 800;
        color: var(--danger);
        display: block;
    }

    /* --- INPUT STYLING --- */
    .search-box-custom {
        background: #f0f5ff;
        border: 2px solid transparent;
        border-radius: 18px;
        padding: 12px 20px 12px 50px;
        width: 100%;
        outline: none;
        transition: 0.3s;
        color: var(--text-blue);
        font-weight: 600;
    }

    .search-box-custom:focus {
        border-color: var(--primary);
        background: var(--white);
        box-shadow: 0 0 0 5px rgba(0, 97, 255, 0.1);
    }

    /* --- TABLE DESIGN --- */
    .custom-table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
    .custom-table thead th {
        color: var(--text-muted);
        font-size: 0.75rem;
        text-transform: uppercase;
        padding: 10px 20px;
        border: none;
    }

    .custom-table tbody tr {
        background: var(--white);
        transition: 0.3s;
        box-shadow: 0 2px 10px rgba(0, 48, 135, 0.02);
    }

    .custom-table td {
        padding: 18px 20px;
        border: none;
    }

    .custom-table td:first-child { border-radius: 18px 0 0 18px; }
    .custom-table td:last-child { border-radius: 0 18px 18px 0; }

    /* --- BADGES & BUTTONS --- */
    .badge-soft {
        padding: 6px 14px;
        border-radius: 10px;
        font-size: 0.75rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    .bg-danger-soft { background: #fff1f2; color: var(--danger); }
    .bg-success-soft { background: #ecfdf5; color: var(--success); }

    .btn-submit {
        background: var(--primary);
        color: white;
        padding: 14px 25px;
        border-radius: 18px;
        font-weight: 700;
        border: none;
        width: 100%;
        box-shadow: 0 10px 20px rgba(0, 97, 255, 0.2);
        transition: 0.3s;
    }

    .btn-submit:hover {
        background: var(--text-blue);
        transform: translateY(-2px);
    }
</style>

<div class="container py-5">
    <div class="row g-4 align-items-center mb-5 animate-entry">
        <div class="col-md-7">
            <h2 class="fw-bold mb-1" style="color: var(--text-blue);">Pengembalian Buku</h2>
            <p style="color: var(--text-muted); margin-bottom: 0;">Proses pengembalian koleksi dan manajemen denda keterlambatan.</p>
        </div>
        <div class="col-md-5">
            <div class="position-relative">
                <i class="mdi mdi-barcode-scan position-absolute" style="left: 20px; top: 13px; color: var(--primary); font-size: 1.2rem;"></i>
                <input type="text" class="search-box-custom" placeholder="Scan Barcode / Masukkan ID Pinjam...">
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4 animate-entry" style="animation-delay: 0.1s;">
            <div class="glass-card p-4 h-100">
                <h5 class="fw-bold mb-4" style="color: var(--text-blue);">Ringkasan Data</h5>
                
                <div class="mb-4">
                    <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase;">Peminjam</label>
                    <div class="d-flex align-items-center mt-2">
                        <div style="width: 45px; height: 45px; border-radius: 12px; background: var(--primary-soft); color: var(--primary); display: flex; align-items: center; justify-content: center; font-weight: 800;">RJ</div>
                        <div class="ms-3">
                            <b class="d-block">Raka Julian</b>
                            <small style="color: var(--text-muted);">ID Member: 102190</small>
                        </div>
                    </div>
                </div>

                <div class="penalty-highlight mb-4">
                    <span style="font-size: 0.75rem; font-weight: 800; color: var(--danger); text-transform: uppercase;">Total Denda</span>
                    <span class="amount-text">Rp 15.000</span>
                    <small style="color: #e53e3e; font-weight: 600;">Terlambat 3 Hari</small>
                </div>

                <div class="mb-4">
                    <label style="font-size: 0.75rem; font-weight: 800; color: var(--text-muted); text-transform: uppercase;">Metode Pembayaran</label>
                    <select class="search-box-custom mt-2" style="padding-left: 20px;">
                        <option>Tunai (Cash)</option>
                        <option>E-Wallet (QRIS)</option>
                        <option>Potong Deposit</option>
                    </select>
                </div>

                <button class="btn-submit">
                    <i class="mdi mdi-check-circle-outline me-2"></i> Proses Pengembalian
                </button>
            </div>
        </div>

        <div class="col-lg-8 animate-entry" style="animation-delay: 0.2s;">
            <div class="glass-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0" style="color: var(--text-blue);">Daftar Buku Dipinjam</h5>
                    <span class="badge-soft bg-danger-soft"><i class="mdi mdi-calendar-clock"></i> Jatuh Tempo: 31 Jan 2026</span>
                </div>

                <div class="table-responsive">
                    <table class="custom-table">
                        <thead>
                            <tr>
                                <th>Informasi Buku</th>
                                <th>Kode Koleksi</th>
                                <th>Kondisi</th>
                                <th>Status Denda</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>
                                    <b class="d-block">Laskar Pelangi</b>
                                    <small style="color: var(--text-muted);">Andrea Hirata</small>
                                </td>
                                <td><span style="font-family: monospace; font-weight: 700; background: #f0f5ff; padding: 4px 10px; border-radius: 8px;">HEN-02</span></td>
                                <td>
                                    <select style="border: none; background: transparent; font-weight: 700; color: var(--primary); outline: none;">
                                        <option>Sangat Baik</option>
                                        <option>Rusak Ringan</option>
                                        <option>Rusak Berat</option>
                                    </select>
                                </td>
                                <td><span class="badge-soft bg-danger-soft">Rp 5.000 / hr</span></td>
                            </tr>
                            <tr>
                                <td>
                                    <b class="d-block">Filosofi Teras</b>
                                    <small style="color: var(--text-muted);">Henry Manampiring</small>
                                </td>
                                <td><span style="font-family: monospace; font-weight: 700; background: #f0f5ff; padding: 4px 10px; border-radius: 8px;">PHI-01</span></td>
                                <td>
                                    <select style="border: none; background: transparent; font-weight: 700; color: var(--primary); outline: none;">
                                        <option>Sangat Baik</option>
                                        <option>Rusak Ringan</option>
                                    </select>
                                </td>
                                <td><span class="badge-soft bg-danger-soft">Rp 5.000 / hr</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 p-3 d-flex align-items-center justify-content-between" style="background: var(--primary-soft); border-radius: 20px;">
                    <div class="d-flex align-items-center">
                        <i class="mdi mdi-information-outline text-primary fs-4 me-3"></i>
                        <small style="color: var(--text-blue); font-weight: 600;">Pastikan kondisi buku diperiksa sebelum menyelesaikan transaksi.</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>