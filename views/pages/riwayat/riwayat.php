<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">

<div class="container py-5" style="font-family: 'Plus Jakarta Sans', sans-serif; max-width: 1200px; color: #334155;">
  
  <div class="row mb-4 align-items-end">
    <div class="col-md-6">
      <h3 class="font-weight-800 mb-1" style="color: #1e293b; letter-spacing: -1px;">Riwayat Transaksi</h3>
      <p class="text-muted mb-0">Pantau dan kelola seluruh sirkulasi buku perpustakaan.</p>
    </div>
    <div class="col-md-6 text-md-right mt-3 mt-md-0">
      <button class="btn btn-white shadow-sm mr-2" style="border-radius: 12px; font-weight: 700;">
        <i class="mdi mdi-download-outline mr-1"></i> Export PDF
      </button>
      <button class="btn btn-primary shadow-blue" style="border-radius: 12px; font-weight: 700; padding: 10px 20px;">
        <i class="mdi mdi-plus mr-1"></i> Transaksi Baru
      </button>
    </div>
  </div>

  <div class="row mb-5">
    <div class="col-md-3">
      <div class="stat-card border-0 shadow-sm p-3">
        <div class="d-flex align-items-center">
          <div class="stat-icon bg-soft-primary text-primary mr-3"><i class="mdi mdi-swap-horizontal"></i></div>
          <div>
            <small class="text-muted font-weight-bold d-block">Total Pinjam</small>
            <h4 class="font-weight-800 mb-0">1,284</h4>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card border-0 shadow-sm p-3">
        <div class="d-flex align-items-center">
          <div class="stat-icon bg-soft-warning text-warning mr-3"><i class="mdi mdi-clock-outline"></i></div>
          <div>
            <small class="text-muted font-weight-bold d-block">Sedang Berjalan</small>
            <h4 class="font-weight-800 mb-0">42</h4>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card border-0 shadow-sm p-3">
        <div class="d-flex align-items-center">
          <div class="stat-icon bg-soft-danger text-danger mr-3"><i class="mdi mdi-alert-circle-outline"></i></div>
          <div>
            <small class="text-muted font-weight-bold d-block">Terlambat</small>
            <h4 class="font-weight-800 mb-0">12</h4>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="stat-card border-0 shadow-sm p-3">
        <div class="d-flex align-items-center">
          <div class="stat-icon bg-soft-success text-success mr-3"><i class="mdi mdi-check-all"></i></div>
          <div>
            <small class="text-muted font-weight-bold d-block">Selesai</small>
            <h4 class="font-weight-800 mb-0">1,230</h4>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="card border-0 shadow-sm" style="border-radius: 24px; overflow: hidden;">
    <div class="card-header bg-white border-0 p-4">
      <div class="row align-items-center">
        <div class="col-lg-4 mb-3 mb-lg-0">
          <div class="search-wrapper">
            <i class="mdi mdi-magnify"></i>
            <input type="text" placeholder="Cari Anggota atau Judul Buku...">
          </div>
        </div>
        <div class="col-lg-8">
          <div class="d-flex flex-wrap justify-content-lg-end" style="gap: 10px;">
            <select class="filter-select"><option>Semua Status</option><option>Dipinjam</option><option>Dikembalikan</option></select>
            <select class="filter-select"><option>Januari 2026</option></select>
            <button class="btn btn-light" style="border-radius: 12px;"><i class="mdi mdi-filter-variant"></i></button>
          </div>
        </div>
      </div>
    </div>

    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead class="bg-light-header">
          <tr>
            <th class="border-0 px-4 py-3">ANGGOTA</th>
            <th class="border-0 py-3">KOLEKSI</th>
            <th class="border-0 py-3">TGL PINJAM</th>
            <th class="border-0 py-3">JATUH TEMPO</th>
            <th class="border-0 py-3">STATUS</th>
            <th class="border-0 px-4 py-3 text-right">AKSI</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td class="px-4 py-4">
              <div class="d-flex align-items-center">
                <div class="avatar-table mr-3">AF</div>
                <div><div class="font-weight-bold text-dark">Ahmad Fauzi</div><small class="text-muted">ID-0091</small></div>
              </div>
            </td>
            <td class="py-4">
              <div class="font-weight-bold mb-0">Laskar Pelangi</div>
              <small class="text-primary font-weight-bold">Buku Umum</small>
            </td>
            <td class="py-4 font-weight-600">22 Jan 2026</td>
            <td class="py-4 font-weight-600 text-danger">29 Jan 2026</td>
            <td class="py-4 align-middle"><span class="badge-status status-late">Terlambat</span></td>
            <td class="px-4 py-4 text-right">
              <button class="btn-circle-action" title="Detail"><i class="mdi mdi-eye-outline"></i></button>
              <button class="btn-circle-action text-success" title="Kembalikan"><i class="mdi mdi-keyboard-return"></i></button>
            </td>
          </tr>
          <tr>
            <td class="px-4 py-4">
              <div class="d-flex align-items-center">
                <div class="avatar-table mr-3 bg-soft-info text-info">SA</div>
                <div><div class="font-weight-bold text-dark">Siti Aminah</div><small class="text-muted">ID-0112</small></div>
              </div>
            </td>
            <td class="py-4">
              <div class="font-weight-bold mb-0">Naruto Shippuden Vol.71</div>
              <small class="text-primary font-weight-bold">Komik </small>
            </td>
            <td class="py-4 font-weight-600">25 Jan 2026</td>
            <td class="py-4 font-weight-600">01 Feb 2026</td>
            <td class="py-4 align-middle"><span class="badge-status status-borrowed">Dipinjam</span></td>
            <td class="px-4 py-4 text-right">
              <button class="btn-circle-action"><i class="mdi mdi-eye-outline"></i></button>
              <button class="btn-circle-action text-success"><i class="mdi mdi-keyboard-return"></i></button>
            </td>
          </tr>
          <tr>
            <td class="px-4 py-4">
              <div class="d-flex align-items-center">
                <div class="avatar-table mr-3 bg-soft-success text-success">RP</div>
                <div><div class="font-weight-bold text-dark">Rian Putra</div><small class="text-muted">ID-0045</small></div>
              </div>
            </td>
            <td class="py-4 text-muted">
              <div class="font-weight-bold mb-0">Laskar Pelangi</div>
              <small class="font-weight-bold">Buku Umum</small>
            </td>
            <td class="py-4 text-muted">15 Jan 2026</td>
            <td class="py-4 text-muted">22 Jan 2026</td>
            <td class="py-4 align-middle"><span class="badge-status status-returned">Selesai</span></td>
            <td class="px-4 py-4 text-right">
              <button class="btn-circle-action"><i class="mdi mdi-printer-outline"></i></button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    
    <div class="card-footer bg-white border-0 p-4">
      <div class="d-flex justify-content-between align-items-center">
        <small class="text-muted">Menampilkan 1-10 dari 1,284 data</small>
        <div class="pagination-custom">
          <button disabled><i class="mdi mdi-chevron-left"></i></button>
          <button class="active">1</button>
          <button>2</button>
          <button>3</button>
          <button><i class="mdi mdi-chevron-right"></i></button>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
  body { background-color: #f8fafc; }
  .font-weight-800 { font-weight: 800; }
  .font-weight-600 { font-weight: 600; }

  /* Cards & Stats */
  .stat-card { background: white; border-radius: 20px; transition: 0.3s; border: 1px solid transparent; }
  .stat-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.05) !important; border-color: #e2e8f0; }
  .stat-icon { width: 48px; height: 48px; border-radius: 14px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; }
  
  .bg-soft-primary { background: #eff6ff; }
  .bg-soft-warning { background: #fffbeb; }
  .bg-soft-danger { background: #fef2f2; }
  .bg-soft-success { background: #f0fdf4; }
  .bg-soft-info { background: #f0f9ff; }

  /* Search & Filter */
  .search-wrapper { position: relative; display: flex; align-items: center; }
  .search-wrapper i { position: absolute; left: 15px; color: #94a3b8; font-size: 1.2rem; }
  .search-wrapper input { 
    width: 100%; padding: 12px 12px 12px 45px; border-radius: 12px; border: 1.5px solid #e2e8f0; 
    background: #f8fafc; font-size: 0.9rem; font-weight: 600; outline: none; transition: 0.3s;
  }
  .search-wrapper input:focus { border-color: #2563eb; background: white; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08); }
  
  .filter-select { 
    border: 1.5px solid #e2e8f0; background: white; padding: 10px 15px; border-radius: 12px; 
    font-size: 0.85rem; font-weight: 700; color: #475569; outline: none;
  }

  /* Table UI */
  .bg-light-header { background: #f8fafc; }
  .bg-light-header th { color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
  
  .avatar-table { 
    width: 40px; height: 40px; border-radius: 10px; background: #eef2ff; color: #2563eb; 
    display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.8rem;
  }

  /* Status Badges */
  .badge-status { 
    padding: 6px 12px; border-radius: 8px; font-weight: 800; font-size: 0.75rem; display: inline-block;
  }
  .status-late { background: #fef2f2; color: #ef4444; border: 1px solid #fee2e2; }
  .status-borrowed { background: #fffbeb; color: #d97706; border: 1px solid #fef3c7; }
  .status-returned { background: #f0fdf4; color: #16a34a; border: 1px solid #dcfce7; }

  /* Action Buttons */
  .btn-circle-action { 
    width: 35px; height: 35px; border-radius: 10px; border: none; background: #f1f5f9; 
    color: #475569; transition: 0.2s; margin-left: 5px;
  }
  .btn-circle-action:hover { background: #1e293b; color: white; transform: scale(1.1); }
  
  /* Pagination */
  .pagination-custom { display: flex; gap: 5px; }
  .pagination-custom button { 
    width: 35px; height: 35px; border-radius: 8px; border: 1px solid #e2e8f0; 
    background: white; font-weight: 700; transition: 0.2s; color: #475569;
  }
  .pagination-custom button.active { background: #2563eb; color: white; border-color: #2563eb; }
  .pagination-custom button:hover:not(.active):not(:disabled) { background: #f1f5f9; }

  .shadow-blue { box-shadow: 0 4px 15px rgba(37, 99, 235, 0.25); }
  .btn-white { background: white; color: #1e293b; border: 1.5px solid #e2e8f0; }
</style>