<div class="row">
  <div class="col-lg-4 mb-4">
    
    <div class="card card-dash bg-primary text-white shadow-sm p-4 mb-3 text-center" style="background: linear-gradient(45deg, #4b49ac, #2c2a96);">
      <div class="mb-3">
        <i class="mdi mdi-shield-check-outline" style="font-size: 4rem;"></i>
      </div>
      <h5 class="font-weight-bold">Akun Terlindungi</h5>
      <p class="small text-white-50 mb-0">Terakhir diperbarui: Hari ini</p>
    </div>

    <div class="card card-dash bg-white shadow-sm">
      <div class="card-body p-0">
        <div class="list-group list-group-flush rounded">
          
          <a href="#" class="list-group-item list-group-item-action d-flex align-items-center p-3 text-muted">
            <i class="mdi mdi-view-dashboard-outline me-3" style="font-size: 1.2rem;"></i> 
            <span class="ms-2">Ringkasan Akun</span>
          </a>

          <a href="#" class="list-group-item list-group-item-action d-flex align-items-center p-3 bg-light text-primary font-weight-bold" style="border-left: 4px solid #4b49ac;">
            <i class="mdi mdi-key-variant me-3" style="font-size: 1.2rem;"></i>
            <span class="ms-2">Ganti Password</span>
          </a>

          <a href="#" class="list-group-item list-group-item-action d-flex align-items-center p-3 text-muted">
            <i class="mdi mdi-cellphone-key me-3" style="font-size: 1.2rem;"></i>
            <span class="ms-2">Verifikasi 2 Langkah</span>
          </a>

          <a href="#" class="list-group-item list-group-item-action d-flex align-items-center p-3 text-muted">
            <i class="mdi mdi-history me-3" style="font-size: 1.2rem;"></i>
            <span class="ms-2">Riwayat Login</span>
          </a>

        </div>
      </div>
    </div>
    
    <div class="mt-3 text-muted small px-2">
      <i class="mdi mdi-information-outline"></i> <span class="font-italic">Gunakan password yang unik untuk melindungi data pribadi Anda.</span>
    </div>

  </div>

  <div class="col-lg-8">
    <div class="card card-dash bg-white shadow-sm p-4">
      
      <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
        <div>
          <h5 class="mb-1 text-dark font-weight-bold">Buat Password Baru</h5>
          <p class="text-muted small mb-0">Amankan akun Anda dengan kombinasi sandi yang kuat.</p>
        </div>
        <i class="mdi mdi-lock-reset text-primary" style="font-size: 2rem;"></i>
      </div>

      <form action="?page=profile&act=update_password" method="POST">
        
        <div class="mb-4">
          <label for="newPass" class="text-muted d-block small font-weight-bold mb-2">Password Baru</label>
          <div class="input-group">
            <span class="input-group-text bg-light text-muted border-end-0"><i class="mdi mdi-lock-outline"></i></span>
            <input type="password" class="form-control border-start-0 py-2" id="newPass" name="password_baru" placeholder="Masukkan password baru..." required>
          </div>
          <div class="progress mt-2" style="height: 5px;">
            <div class="progress-bar bg-warning" role="progressbar" style="width: 40%;" aria-valuenow="40" aria-valuemin="0" aria-valuemax="100"></div>
          </div>
          <small class="text-muted mt-1 d-block" style="font-size: 0.75rem;">Kekuatan: Sedang</small>
        </div>

        <div class="mb-4">
          <label for="confPass" class="text-muted d-block small font-weight-bold mb-2">Konfirmasi Password</label>
          <div class="input-group">
            <span class="input-group-text bg-light text-muted border-end-0"><i class="mdi mdi-lock-check-outline"></i></span>
            <input type="password" class="form-control border-start-0 py-2" id="confPass" name="konfirmasi_password" placeholder="Ulangi password baru..." required>
          </div>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-5">
           <a href="?page=profile" class="text-muted small text-decoration-none">
             <i class="mdi mdi-arrow-left"></i> Kembali ke Profil
           </a>
           <a href="?page=profile" type="submit" class="btn btn-primary rounded-pill px-5 py-2 shadow-sm">
             Simpan Perubahan
        </a>
        </div>

      </form>
    </div>
  </div>
</div>