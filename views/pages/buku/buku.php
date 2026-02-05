<div class="container-fluid py-5">
  <div class="row mb-4 align-items-center px-2">
    <div class="col-md-8">
      <h3 class="font-weight-bold text-dark" style="letter-spacing: -0.5px;">Manajemen Inventaris Buku</h3>
      <p class="text-secondary">Kelola stok, perbarui informasi, dan pantau status buku secara real-time.</p>
    </div>
    <div class="col-md-4 text-md-right">
      <button class="btn btn-primary shadow-sm py-2 px-4" style="border-radius: 12px; font-weight: 600;">
        <i class="mdi mdi-plus-thick mr-1"></i> Tambah Koleksi Baru
      </button>
    </div>
  </div>

  <div class="row mb-5 px-2">
    <div class="col-md-3">
      <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #4e73df;">
        <div class="small text-muted font-weight-bold">TOTAL KOLEKSI</div>
        <div class="h4 font-weight-bold mb-0">1,284</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #1cc88a;">
        <div class="small text-muted font-weight-bold">TERSEDIA</div>
        <div class="h4 font-weight-bold mb-0">942</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #e74a3b;">
        <div class="small text-muted font-weight-bold">DIPINJAM</div>
        <div class="h4 font-weight-bold mb-0">342</div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card border-0 shadow-sm p-3" style="border-radius: 15px; border-left: 5px solid #f6c23e;">
        <div class="small text-muted font-weight-bold">PERLU PERBAIKAN</div>
        <div class="h4 font-weight-bold mb-0">12</div>
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12">
      <div class="card border-0 shadow-sm" style="border-radius: 20px; overflow: hidden;">
        <div class="card-header bg-white border-0 py-4 px-4">
          <div class="row align-items-center">
            <div class="col-md-4">
               <div class="input-group bg-light" style="border-radius: 10px;">
                  <div class="input-group-prepend">
                    <span class="input-group-text bg-transparent border-0"><i class="mdi mdi-magnify"></i></span>
                  </div>
                  <input type="text" class="form-control bg-transparent border-0" placeholder="Cari ISBN atau Judul...">
               </div>
            </div>
            <div class="col-md-8 text-right">
              <button class="btn btn-light btn-sm font-weight-bold mr-2">Export CSV</button>
              <button class="btn btn-light btn-sm font-weight-bold">Filter Lanjutan</button>
            </div>
          </div>
        </div>

        <div class="table-responsive">
          <table class="table table-hover mb-0">
            <thead class="bg-light">
              <tr class="text-muted uppercase small font-weight-bold">
                <th class="border-0 px-4 py-3">BUKU</th>
                <th class="border-0 py-3">ISBN</th>
                <th class="border-0 py-3">STOK</th>
                <th class="border-0 py-3">KONDISI</th>
                <th class="border-0 px-4 py-3 text-center">AKSI</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td class="px-4 py-4">
                  <div class="d-flex align-items-center">
                    <img src="img/spider.jpg" class="mr-3 shadow-sm" style="width: 45px; height: 60px; object-fit: cover; border-radius: 4px;">
                    <div>
                      <div class="font-weight-bold text-dark">Spiderman miles morales vol. 2</div>
                      <small class="text-muted">Rak: B-05 (Lt. 2)</small>
                    </div>
                  </div>
                </td>
                <td class="align-middle text-muted small">978-602-02-1234</td>
                <td class="align-middle">
                  <span class="font-weight-bold">12</span> <small class="text-muted">Unit</small>
                </td>
                <td class="align-middle">
                  <span class="badge badge-pill badge-success-light text-success" style="background: #e6fcf5; padding: 5px 12px;">Sangat Baik</span>
                </td>
                <td class="align-middle px-4 text-center">
                  <div class="btn-group">
                    <button class="btn btn-sm btn-outline-info mr-1" title="Edit Data" style="border-radius: 6px;">
                      <i class="mdi mdi-pencil-outline"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-warning mr-1" title="Riwayat Pinjam" style="border-radius: 6px;">
                      <i class="mdi mdi-history"></i>
                    </button>
                    <button class="btn btn-sm btn-outline-danger" title="Hapus" style="border-radius: 6px;">
                      <i class="mdi mdi-delete-outline"></i>
                    </button>
                  </div>
                </td>
              </tr>

              <tr>
                <td class="px-4 py-4">
                  <div class="d-flex align-items-center">
                    <img src="img/laskar.jpg" class="mr-3 shadow-sm" style="width: 45px; height: 60px; object-fit: cover; border-radius: 4px;">
                    <div>
                      <div class="font-weight-bold text-dark">Laskar Pelangi</div>
                      <small class="text-muted">Rak: A-10 (Lt. 1)</small>
                    </div>
                  </div>
                </td>
                <td class="align-middle text-muted small">978-979-30-5678</td>
                <td class="align-middle">
                  <span class="font-weight-bold text-danger">2</span> <small class="text-muted">Unit</small>
                </td>
                <td class="align-middle">
                  <span class="badge badge-pill text-warning" style="background: #fff9db; padding: 5px 12px;">Perlu Sampul</span>
                </td>
                <td class="align-middle px-4 text-center">
                  <div class="btn-group">
                    <button class="btn btn-sm btn-outline-info mr-1" style="border-radius: 6px;"><i class="mdi mdi-pencil-outline"></i></button>
                    <button class="btn btn-sm btn-outline-warning mr-1" style="border-radius: 6px;"><i class="mdi mdi-history"></i></button>
                    <button class="btn btn-sm btn-outline-danger" style="border-radius: 6px;"><i class="mdi mdi-delete-outline"></i></button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        
        <div class="card-footer bg-white border-0 py-3 px-4">
          <div class="row align-items-center">
            <div class="col-md-6 small text-muted">Menampilkan 1-10 dari 1,284 buku</div>
            <div class="col-md-6 text-right">
              <nav class="d-inline-block">
                <ul class="pagination mb-0">
                  <li class="page-item disabled"><a class="page-link border-0 small" href="#">Prev</a></li>
                  <li class="page-item active"><a class="page-link border-0 small shadow-sm" href="#" style="border-radius: 6px;">1</a></li>
                  <li class="page-item"><a class="page-link border-0 small" href="#">2</a></li>
                  <li class="page-item"><a class="page-link border-0 small" href="#">Next</a></li>
                </ul>
              </nav>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<style>
  /* Menghilangkan border default pagination */
  .page-link { color: #4e73df; }
  .page-item.active .page-link { background-color: #4e73df; color: white; }
  
  /* Efek hover pada baris tabel */
  tbody tr:hover {
    background-color: #f8f9fc;
    transition: all 0.2s;
  }
  
  /* Kustomisasi icon mdi (jika Anda menggunakan Material Design Icons) */
  .mdi { vertical-align: middle; font-size: 1.1rem; }
</style>