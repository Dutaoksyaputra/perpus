<div class="col-md-12 grid-margin stretch-card">
  <div class="card">
    <div class="card-body">
      <h4 class="card-title">Edit Profile</h4>
      <p class="card-description">Perbarui informasi profil dan keamanan akun Anda</p>
      
      <form class="forms-sample">
        <div class="row">
          
          <div class="col-md-3 text-center border-right">
            <div class="form-group">
              <label>Foto Profil</label>
              <div class="mb-3">
                <img id="preview" src="img/user.jpg" alt="profile" 
                     class="img-thumbnail rounded-circle" 
                     style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #6610f2;">
              </div>
              <div class="custom-file">
                <input type="file" class="custom-file-input" id="fileInput" accept="image/*" onchange="previewImage(this)">
                <label class="btn btn-sm btn-outline-primary btn-block" for="fileInput">
                  <i class="mdi mdi-upload"></i> Pilih Foto
                </label>
              </div>
              <small class="text-muted d-block mt-2">Format: JPG, PNG. Maks 2MB</small>
            </div>
          </div>

          <div class="col-md-4 border-right">
            <div class="form-group">
              <label>Username</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text bg-light"><i class="mdi mdi-account"></i></span>
                </div>
                <input type="text" class="form-control" placeholder="Username" value="Duta">
              </div>
            </div>

            <div class="form-group">
              <label>Email</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text bg-light"><i class="mdi mdi-email"></i></span>
                </div>
                <input type="email" class="form-control" placeholder="Email@example.com">
              </div>
            </div>

            <div class="form-group">
              <label>Mobile</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text bg-light"><i class="mdi mdi-phone"></i></span>
                </div>
                <input type="text" class="form-control" placeholder="Nomor HP">
              </div>
            </div>
          </div>

          <div class="col-md-5">
            <div class="form-group">
              <label>Password Baru</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text bg-light"><i class="mdi mdi-lock"></i></span>
                </div>
                <input type="password" class="form-control" id="pass1" placeholder="Password Baru">
              </div>
            </div>

            <div class="form-group">
              <label>Ulangi Password</label>
              <div class="input-group">
                <div class="input-group-prepend">
                  <span class="input-group-text bg-light"><i class="mdi mdi-lock-check"></i></span>
                </div>
                <input type="password" class="form-control" id="pass2" placeholder="Konfirmasi Password">
              </div>
            </div>

            <div class="form-check form-check-flat form-check-primary mt-4">
              <label class="form-check-label">
                <input type="checkbox" class="form-check-input" onclick="togglePassword()"> Tampilkan Password 
              </label>
              <div class="form-check form-check-flat form-check-primary">
                        
                      <a href="?page=profile" type="submit" class="btn btn-primary mr-2"> Konfirmasi </a>
                      <a href="" class="btn btn-light">Cancel</a>
            </div>
          </div>
          

        </div>