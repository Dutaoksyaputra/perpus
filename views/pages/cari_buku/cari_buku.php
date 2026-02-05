<div class="container-fluid py-5" style="font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc;">
  
  <div class="row mb-5 px-3">
    <div class="col-md-8">
      <h2 class="font-weight-bold text-dark mb-2" style="letter-spacing: -1px; font-size: 2.5rem;">Perpustakaan <span class="text-primary">Pasundan</span></h2>
      <p class="text-secondary" style="font-size: 1.1rem;">Eksplorasi ribuan koleksi buku untuk memperluas cakrawala pengetahuan Anda.</p>
    </div>
    <div class="col-md-4 d-flex align-items-center justify-content-md-end mt-3 mt-md-0">
        <button class="btn btn-white shadow-sm border mr-2" style="border-radius: 12px; padding: 10px 20px;">
            <i class="mdi mdi-view-grid"></i>
        </button>
        <button class="btn btn-white shadow-sm border" style="border-radius: 12px; padding: 10px 20px;">
            <i class="mdi mdi-format-list-bulleted"></i>
        </button>
    </div>
  </div>

  <div class="row mb-5 justify-content-center">
    <div class="col-11 col-lg-10">
      <div class="card border-0 shadow-lg" style="border-radius: 24px; margin-top: -30px;">
        <div class="card-body p-4">
          <form class="row align-items-center">
            <div class="col-md-6 mb-3 mb-md-0">
              <div class="input-group bg-light p-1" style="border-radius: 15px;">
                <span class="input-group-text bg-transparent border-0 text-muted"><i class="mdi mdi-magnify" style="font-size: 1.2rem;"></i></span>
                <input type="text" class="form-control border-0 bg-transparent py-3" placeholder="Cari judul, penulis, atau ISBN...">
              </div>
            </div>
            <div class="col-md-3 mb-3 mb-md-0">
              <select class="form-control border-0 bg-light py-3" style="height: auto; border-radius: 15px; -webkit-appearance: none;">
                <option selected disabled>Pilih Kategori</option>
                <option>Sains & Matematika</option>
                <option>Teknologi Informasi</option>
                <option>Seni & Desain</option>
                <option>Sastra & Fiksi</option>
              </select>
            </div>
            <div class="col-md-3">
              <button type="submit" class="btn btn-primary btn-block py-3 shadow-lg" style="border-radius: 15px; font-weight: 700; transition: 0.3s;">
                Tampilkan Koleksi
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="row px-3">
    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
      <div class="card h-100 border-0 shadow-sm book-card" style="border-radius: 20px; transition: 0.4s;">
        <div class="position-relative p-3">
          <div class="status-pill available">Tersedia</div>
          <img src="img/spider.jpg" class="card-img-top shadow" style="height: 320px; object-fit: cover; border-radius: 15px;">
        </div>
        <div class="card-body pt-0 px-4 pb-4">
          <small class="text-primary font-weight-bold text-uppercase" style="letter-spacing: 1px;">Adventure • Action</small>
          <h5 class="font-weight-bold text-dark mt-2 mb-1 title-hover">Spiderman miles morales vol. 2</h5>
          <p class="text-muted small mb-3">Brian Michael Bendis (2017)</p>
          
          <div class="d-flex align-items-center mb-4 bg-light p-2" style="border-radius: 10px;">
            <i class="mdi mdi-map-marker-outline text-danger mr-2"></i>
            <small class="text-dark font-weight-bold">Lt. 2 / Sektor B-05</small>
          </div>

          <div class="row no-gutters">
            <div class="col-4 pr-1">
              <a href="?page=detail" class="btn btn-outline-light text-dark border" style="border-radius: 10px; font-weight: 600;">Detail</a>
            </div>
            <div class="col-8">
              <button class="btn btn-primary btn-block shadow-sm" style="border-radius: 10px; font-weight: 700;">Pinjam Buku</button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
      <div class="card h-100 border-0 shadow-sm book-card opacity-muted" style="border-radius: 20px; transition: 0.4s;" >
        <div class="position-relative p-3">
          <div class="status-pill borrowed">Dipinjam</div>
          <img src="img/laskar.jpg" class="card-img-top shadow" style="height: 320px; object-fit: cover; border-radius: 15px;">
        </div>
        <div class="card-body pt-0 px-4 pb-4">
          <small class="text-warning font-weight-bold text-uppercase" style="letter-spacing: 1px;">Sastra • Drama</small>
          <h5 class="font-weight-bold text-dark mt-2 mb-1">Laskar Pelangi</h5>
          <p class="text-muted small mb-3">Andrea Hirata (2005)</p>
          
          <div class="d-flex align-items-center mb-4 bg-light p-2" style="border-radius: 10px;">
            <i class="mdi mdi-map-marker-outline text-danger mr-2"></i>
            <small class="text-dark font-weight-bold">Lt. 1 / Sektor A-10</small>
          </div>

          <div class="row no-gutters">
            <div class="col-4 pr-1">
              <button class="btn btn-outline-light text-dark border" style="border-radius: 10px; font-weight: 600;">Detail</button>
            </div>
            <div class="col-8">
              <button class="btn btn-secondary disabled btn-block" style="border-radius: 10px; font-weight: 700;">Tidak Tersedia</button>
            </div>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<style>
  /* --- Custom CSS Modern --- */
  
  .book-card:hover {
    transform: translateY(-12px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
  }

  .status-pill {
    position: absolute;
    top: 25px;
    right: 25px;
    z-index: 10;
    padding: 6px 14px;
    border-radius: 50px;
    font-size: 11px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.5px;
  }

  .available {
    background: #10b981;
    color: white;
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
  }

  .borrowed {
    background: #ef4444;
    color: white;
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
  }

  .title-hover:hover {
    color: #2563eb !important;
    cursor: pointer;
  }

  /* Efek untuk buku yang tidak tersedia */
  .opacity-muted img {
    filter: grayscale(0.4);
  }

  /* Button styling */
  .btn-primary {
    background: #2563eb;
    border: none;
  }
  .btn-primary:hover {
    background: #1d4ed8;
    transform: scale(1.02);
  }

  /* Responsive Adjustments */
  @media (max-width: 768px) {
    .card-img-top {
      height: 250px !important;
    }
  }
</style>