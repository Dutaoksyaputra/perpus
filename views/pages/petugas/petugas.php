<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">

<style>
    :root {
        --primary: #4f46e5; /* Indigo tone untuk Petugas */
        --primary-light: #eef2ff;
        --success: #059669;
        --warning: #d97706;
        --slate-50: #f8fafc;
        --slate-200: #e2e8f0;
        --slate-400: #94a3b8;
        --slate-700: #1e293b;
    }

    body { 
        background-color: #f1f5f9; 
        color: var(--slate-700);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .animate-fade-in { animation: fadeInUp 0.5s ease-out forwards; }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .glass-card {
        background: white;
        border-radius: 24px;
        border: 1px solid var(--slate-200);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
    }

    /* --- PETUGAS SPECIFIC STYLE --- */
    .table-petugas thead th {
        background: var(--slate-50);
        padding: 18px 24px;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: var(--slate-400);
        border: none;
    }

    .row-petugas {
        transition: 0.3s;
        border-left: 4px solid transparent;
    }

    .row-petugas:hover {
        background: var(--slate-50);
        border-left: 4px solid var(--primary);
    }

    .role-badge {
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 0.7rem;
        font-weight: 700;
        background: var(--primary-light);
        color: var(--primary);
    }

    .status-dot {
        height: 8px;
        width: 8px;
        background-color: var(--success);
        border-radius: 50%;
        display: inline-block;
        margin-right: 6px;
        box-shadow: 0 0 0 2px rgba(5, 150, 105, 0.2);
    }

    .avatar-petugas {
        width: 45px;
        height: 45px;
        border-radius: 14px;
        background: var(--slate-700);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .search-wrapper {
        background: white;
        border: 1px solid var(--slate-200);
        border-radius: 16px;
        padding: 8px 16px;
        display: flex;
        align-items: center;
        box-shadow: 0 2px 4px rgba(0,0,0,0.02);
    }

    .btn-action-circle {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1px solid var(--slate-200);
        background: white;
        color: var(--slate-400);
        transition: 0.2s;
    }

    .btn-action-circle:hover {
        background: var(--primary);
        color: white;
        border-color: var(--primary);
    }
</style>

<div class="container py-5">
    <div class="row mb-5 align-items-center animate-fade-in">
        <div class="col-md-6">
            <h2 class="fw-bold mb-1">Manajemen Petugas</h2>
            <p class="text-muted small mb-0">Atur hak akses dan data tim perpustakaan Anda.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <button class="btn btn-dark px-4 py-2 shadow-sm" style="border-radius: 12px;">
                <i class="mdi mdi-shield-account me-2"></i>Tambah Petugas
            </button>
        </div>
    </div>

    <div class="row mb-4 g-3 animate-fade-in" style="animation-delay: 0.1s;">
        <div class="col-6 col-md-3">
            <div class="glass-card p-3 text-center">
                <small class="text-muted d-block mb-1">Total Tim</small>
                <span class="h5 fw-bold">12</span>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="glass-card p-3 text-center border-bottom border-primary border-3">
                <small class="text-muted d-block mb-1">Aktif Shift</small>
                <span class="h5 fw-bold">4</span>
            </div>
        </div>
    </div>

    <div class="glass-card overflow-hidden animate-fade-in" style="animation-delay: 0.2s;">
        <div class="p-4 bg-light border-bottom">
            <div class="search-wrapper w-100" style="max-width: 400px;">
                <i class="mdi mdi-magnify text-muted me-2"></i>
                <input type="text" id="filterPetugas" class="form-control border-0 bg-transparent shadow-none p-0" placeholder="Cari nama atau jabatan..." onkeyup="searchPetugas()">
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-petugas mb-0" id="tablePetugas">
                <thead>
                    <tr>
                        <th class="ps-4">Identitas Petugas</th>
                        <th>Jabatan</th>
                        <th>Terakhir Aktif</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Opsi</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="row-petugas align-middle">
                        <td class="ps-4 py-4">
                            <div class="d-flex align-items-center">
                                <div>
                                    <span class="fw-bold d-block">Aris Dewantoro</span>
                                    <small class="text-muted">ID: #STF-001</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="role-badge">Administrator</span></td>
                        <td><small class="text-muted">Hari ini, 08:30</small></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <span class="status-dot"></span>
                                <small class="fw-bold text-success">Online</small>
                            </div>
                        </td>
                        <td class="text-end pe-4">
                            <button class="btn-action-circle me-1"><i class="mdi mdi-cog-outline"></i></button>
                            <button class="btn-action-circle"><i class="mdi mdi-eye-outline"></i></button>
                        </td>
                    </tr>
                    <tr class="row-petugas align-middle">
                        <td class="ps-4 py-4">
                            <div class="d-flex align-items-center">
                                <div>
                                    <span class="fw-bold d-block">Lia Yuliana</span>
                                    <small class="text-muted">ID: #STF-005</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="role-badge" style="background:#fff7ed; color:#ea580c;">Pustakawan</span></td>
                        <td><small class="text-muted">28 Jan 2026</small></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <span class="status-dot" style="background:#cbd5e1; box-shadow:none;"></span>
                                <small class="fw-bold text-muted">Offline</small>
                            </div>
                        </td>
                        <td class="text-end pe-4">
                            <button class="btn-action-circle me-1"><i class="mdi mdi-cog-outline"></i></button>
                            <button class="btn-action-circle"><i class="mdi mdi-eye-outline"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
    function searchPetugas() {
        let input = document.getElementById("filterPetugas");
        let filter = input.value.toLowerCase();
        let table = document.getElementById("tablePetugas");
        let tr = table.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            let rowText = tr[i].textContent.toLowerCase();
            tr[i].style.display = rowText.includes(filter) ? "" : "none";
        }
    }
</script>