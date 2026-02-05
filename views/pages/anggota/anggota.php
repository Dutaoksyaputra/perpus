<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">

<style>
    :root {
        --primary: #2563eb;
        --primary-light: #eff6ff;
        --success: #10b981;
        --danger: #ef4444;
        --slate-50: #f8fafc;
        --slate-100: #f1f5f9;
        --slate-200: #e2e8f0;
        --slate-400: #94a3b8;
        --slate-600: #475569;
        --slate-700: #334155;
    }

    body { 
        background-color: #f8fafc; 
        color: var(--slate-700);
        font-family: 'Plus Jakarta Sans', sans-serif;
        line-height: 1.6;
    }

    /* --- ANIMATION --- */
    .animate-fade-in { animation: fadeInUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* --- CARDS & LAYOUT --- */
    .glass-card {
        background: white;
        border: 1px solid var(--slate-200);
        border-radius: 24px;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.04);
        transition: all 0.3s ease;
    }

    .stat-card {
        padding: 24px;
        display: flex;
        align-items: center;
        border: 1px solid var(--slate-100);
    }

    .icon-box-large {
        width: 56px;
        height: 56px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-right: 20px;
    }

    /* --- SEARCH BAR --- */
    .search-container {
        position: relative;
        max-width: 400px;
    }

    .search-bar {
        background: var(--slate-50);
        border: 1.5px solid var(--slate-200);
        border-radius: 14px;
        padding: 12px 16px 12px 48px;
        transition: 0.3s;
        width: 100%;
        outline: none;
    }

    .search-bar:focus {
        background: white;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.08);
    }

    .search-icon {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--slate-400);
        font-size: 1.2rem;
    }

    /* --- TABLE CUSTOMIZATION --- */
    .custom-table { margin-bottom: 0; }
    
    .custom-table thead th {
        background: #ffffff;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1px;
        font-weight: 800;
        color: var(--slate-400);
        border-bottom: 1.5px solid var(--slate-100);
        padding: 20px;
    }

    .custom-table tbody tr {
        transition: 0.2s;
        cursor: default;
    }

    .custom-table tbody tr:hover {
        background-color: var(--slate-50);
    }

    .custom-table td {
        padding: 20px;
        border-bottom: 1px solid var(--slate-100);
        vertical-align: middle;
    }

    /* --- UTILITIES --- */
    .id-badge {
        font-family: 'JetBrains Mono', monospace;
        background: var(--slate-100);
        color: var(--slate-600);
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
    }

    .btn-action {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        background: var(--slate-100);
        color: var(--slate-600);
        transition: 0.2s;
        margin-left: 5px;
    }

    .btn-action:hover {
        transform: scale(1.1);
    }

    .btn-edit:hover { background: var(--primary-light); color: var(--primary); }
    .btn-delete:hover { background: #fee2e2; color: var(--danger); }

    .btn-add-modern {
        background: var(--primary);
        color: white;
        padding: 12px 24px;
        border-radius: 14px;
        font-weight: 700;
        border: none;
        display: flex;
        align-items: center;
        gap: 8px;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
        transition: 0.3s;
    }

    .btn-add-modern:hover {
        background: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(37, 99, 235, 0.3);
    }
</style>

<div class="container py-5">
    <div class="row mb-5 align-items-center animate-fade-in">
        <div class="col-md-7">
            <h2 class="fw-bold text-dark mb-1">Database Anggota</h2>
            <p class="text-muted mb-0">Kelola informasi, status, dan riwayat anggota perpustakaan.</p>
        </div>
        <div class="col-md-5 d-flex justify-content-md-end mt-3 mt-md-0">
            <button class="btn btn-add-modern">
                <i class="mdi mdi-account-plus-outline fs-5"></i>
                Tambah Anggota Baru
            </button>
        </div>
    </div>

    <div class="row mb-5 g-4 animate-fade-in" style="animation-delay: 0.1s;">
        <div class="col-md-4">
            <div class="glass-card stat-card">
                <div class="icon-box-large bg-primary text-white"><i class="mdi mdi-account-group"></i></div>
                <div>
                    <span class="text-muted d-block fw-bold small uppercase mb-1">Total Anggota</span>
                    <span class="h4 fw-bold mb-0">1,240</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card stat-card">
                <div class="icon-box-large bg-success text-white"><i class="mdi mdi-account-check"></i></div>
                <div>
                    <span class="text-muted d-block fw-bold small uppercase mb-1">Anggota Aktif</span>
                    <span class="h4 fw-bold mb-0">1,195</span>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="glass-card stat-card">
                <div class="icon-box-large bg-danger text-white"><i class="mdi mdi-account-clock"></i></div>
                <div>
                    <span class="text-muted d-block fw-bold small uppercase mb-1">Expired</span>
                    <span class="h4 fw-bold mb-0">45</span>
                </div>
            </div>
        </div>
    </div>

    <div class="glass-card animate-fade-in" style="animation-delay: 0.2s;">
        <div class="p-4 d-flex justify-content-between align-items-center">
            <div class="search-container flex-grow-1">
                <i class="mdi mdi-magnify search-icon"></i>
                <input type="text" id="filterInput" class="search-bar" placeholder="Cari nama, ID, atau email..." onkeyup="searchTable()">
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table custom-table" id="tableAnggota">
                <thead>
                    <tr>
                        <th class="ps-4">Profil Anggota</th>
                        <th>ID Register</th>
                        <th>Kontak Email</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Manajemen</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div>
                                    <span class="fw-bold text-dark d-block">Raka Julian</span>
                                    <small class="text-muted">Member Sejak: 2024</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="id-badge">#102190</span></td>
                        <td>
                            <div class="d-flex align-items-center text-muted small">
                                <i class="mdi mdi-email-outline me-2"></i>raka.j@email.com
                            </div>
                        </td>
                        <td><span class="status-badge status-active">Aktif</span></td>
                        <td class="text-end pe-4">
                            <button class="btn-action btn-edit" title="Edit Data"><i class="mdi mdi-pencil"></i></button>
                            <button class="btn-action btn-delete" title="Hapus Data"><i class="mdi mdi-trash-can"></i></button>
                        </td>
                    </tr>
                    <tr>
                        <td class="ps-4">
                            <div class="d-flex align-items-center">
                                <div>
                                    <span class="fw-bold text-dark d-block">Siti Aminah</span>
                                    <small class="text-muted">Member Sejak: 2023</small>
                                </div>
                            </div>
                        </td>
                        <td><span class="id-badge">#102201</span></td>
                        <td>
                            <div class="d-flex align-items-center text-muted small">
                                <i class="mdi mdi-email-outline me-2"></i>siti.a@email.com
                            </div>
                        </td>
                        <td><span class="status-badge status-active">Aktif</span></td>
                        <td class="text-end pe-4">
                            <button class="btn-action btn-edit" title="Edit Data"><i class="mdi mdi-pencil"></i></button>
                            <button class="btn-action btn-delete" title="Hapus Data"><i class="mdi mdi-trash-can"></i></button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <div class="p-4 text-center border-top">
            <nav class="d-inline-flex align-items-center gap-3">
                <button class="btn btn-sm btn-light rounded-3"><i class="mdi mdi-chevron-left"></i></button>
                <small class="fw-bold text-muted">Halaman 1 dari 62</small>
                <button class="btn btn-sm btn-light rounded-3"><i class="mdi mdi-chevron-right"></i></button>
            </nav>
        </div>
    </div>
</div>

<script>
    function searchTable() {
        let input = document.getElementById("filterInput");
        let filter = input.value.toLowerCase();
        let table = document.getElementById("tableAnggota");
        let tr = table.getElementsByTagName("tr");

        for (let i = 1; i < tr.length; i++) {
            let rowText = tr[i].textContent.toLowerCase();
            if (rowText.includes(filter)) {
                tr[i].style.display = "";
                tr[i].style.animation = "fadeInUp 0.3s ease forwards";
            } else {
                tr[i].style.display = "none";
            }
        }
    }
</script>