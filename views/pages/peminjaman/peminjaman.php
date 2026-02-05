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
        --slate-700: #334155;
    }

    body { 
        background-color: #f1f5f9; 
        color: var(--slate-700);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    /* --- ANIMATIONS --- */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes scaleIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }

    .animate-fade-in { animation: fadeInUp 0.4s ease-out forwards; }
    .row-animate { animation: scaleIn 0.3s ease-out forwards; }

    /* --- UI COMPONENTS --- */
    .glass-card {
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.5);
        border-radius: 28px;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
    }

    .icon-box {
        width: 42px; height: 42px;
        border-radius: 14px;
        display: flex; align-items: center; justify-content: center;
    }

    .input-group-custom {
        background: var(--slate-50);
        border: 1.5px solid var(--slate-200);
        border-radius: 16px;
        padding: 8px 16px;
        transition: all 0.2s ease;
        display: flex; align-items: center;
    }

    .input-group-custom:focus-within {
        border-color: var(--primary);
        background: #fff;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1);
    }

    /* PERBAIKAN PADA SEARCH MODAL */
    .search-modal-input {
        background: var(--slate-100);
        border: 1.5px solid transparent;
        border-radius: 14px;
        padding: 14px 16px 14px 48px !important; /* Memberi ruang agar teks tidak menabrak ikon */
        width: 100%;
        transition: 0.3s;
        outline: none;
        font-weight: 500;
        height: 50px;
    }

    .search-modal-input:focus {
        background: #fff;
        border-color: var(--primary);
        box-shadow: 0 4px 12px rgba(0,0,0,0.05);
    }

    /* PERBAIKAN POSISI IKON KACA PEMBESAR */
    .position-relative i.mdi-magnify {
        left: 18px !important;
        top: 50% !important;
        transform: translateY(-50%) !important; /* Menjamin ikon tepat di tengah vertikal */
        font-size: 1.3rem !important;
        color: var(--slate-400);
        z-index: 5;
        pointer-events: none; /* Mencegah ikon menghalangi klik pada input */
    }

    .btn-action {
        padding: 8px 16px;
        border-radius: 12px;
        font-weight: 700;
        font-size: 0.85rem;
        border: none;
        transition: 0.2s;
    }

    .btn-primary-custom { background: var(--primary); color: white; }
    .btn-primary-custom:hover { background: #1d4ed8; }

    .btn-close-circle {
        width: 32px; height: 32px;
        border-radius: 50%;
        background: var(--slate-200);
        border: none;
        display: flex; align-items: center; justify-content: center;
        transition: 0.2s;
    }

    .btn-close-circle:hover { background: var(--danger); color: white; transform: rotate(90deg); }

    .badge-kode {
        background: var(--slate-200);
        color: var(--slate-700);
        padding: 4px 10px;
        border-radius: 8px;
        font-family: monospace; font-size: 0.75rem; font-weight: 700;
    }

    .label-tag {
        font-size: 0.7rem; font-weight: 800;
        color: var(--slate-400);
        margin-bottom: 8px; display: block;
        text-transform: uppercase; letter-spacing: 0.5px;
    }

    .hover-item:hover {
        background: var(--primary-light) !important;
        transform: translateX(5px);
        transition: 0.2s;
    }
    
</style>

<div class="container py-5">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="glass-card p-4 animate-fade-in">
                <div class="d-flex align-items-center mb-4">
                    <div class="icon-box bg-primary text-white me-3 shadow-sm">
                        <i class="mdi mdi-layers-plus"></i>
                    </div>
                    <div>
                        <h5 class="font-weight-bold mb-0">Transaksi Baru</h5>
                        <small class="text-muted">Input data perpustakaan</small>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="label-tag">Identitas Anggota</label>
                    <div class="input-group-custom" id="boxAnggota">
                        <i class="mdi mdi-account-circle-outline text-primary me-2" style="font-size: 1.4rem;"></i>
                        <input type="text" id="namaAnggota" class="form-control border-0 bg-transparent p-0 shadow-none fw-bold" placeholder="Cari nama..." readonly>
                        <button class="btn-action btn-primary-custom" id="btnCari" data-bs-toggle="modal" data-bs-target="#modalAnggota">Cari</button>
                        <button class="btn-close-circle d-none" id="btnReset" onclick="resetAnggota()"><i class="mdi mdi-close"></i></button>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="label-tag">Koleksi Buku</label>
                    <div class="input-group-custom border-dashed d-flex justify-content-between" style="border-style: dashed; cursor: pointer; background: #fafafa;" data-bs-toggle="modal" data-bs-target="#modalBuku">
                        <div class="d-flex align-items-center">
                            <i class="mdi mdi-book-search-outline text-success me-3" style="font-size: 1.4rem;"></i>
                            <span class="text-muted small fw-bold">Pilih Koleksi Buku</span>
                        </div>
                        <i class="mdi mdi-plus-circle text-success" style="font-size: 1.5rem;"></i>
                    </div>
                </div>

                <div class="row pt-3 border-top">
                    <div class="col-6">
                        <label class="label-tag">Tgl Pinjam</label>
                        <input type="date" class="form-control border-0 bg-light fw-bold rounded-3" value="2026-01-29">
                    </div>
                    <div class="col-6">
                        <label class="label-tag">Jatuh Tempo</label>
                        <input type="date" class="form-control border-0 text-danger fw-bold rounded-3" style="background:#fff1f2;" value="2026-02-05">
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="glass-card shadow-sm h-100 d-flex flex-column animate-fade-in" style="animation-delay: 0.1s;">
                <div class="p-4 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="font-weight-bold mb-0">Keranjang Pinjaman</h5>
                    <div id="badgeCount" class="badge text-primary px-3 py-2" style="border-radius:10px; background:var(--primary-light);">0 Item</div>
                </div>

                <div class="flex-grow-1 px-4 overflow-auto" style="max-height: 400px;">
                    <table class="table" id="tabelItem">
                        <thead>
                            <tr class="small text-muted">
                                <th class="border-0">Informasi Buku</th>
                                <th class="border-0 text-center">Kode</th>
                                <th class="border-0 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    
                    <div id="stateKosong" class="text-center py-5">
                        <i class="mdi mdi-basket-off-outline text-light" style="font-size: 5rem;"></i>
                        <p class="text-muted fw-bold small">Keranjang masih kosong</p>
                    </div>
                </div>

                <div class="p-4 bg-white border-top" style="border-radius: 0 0 28px 28px;">
                    <button class="btn w-100 py-3 text-white fw-bold shadow-sm" style="background:var(--primary); border-radius:16px;">
                        <i class="mdi mdi-check-decagram-outline me-2"></i>Selesaikan Pinjaman
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalAnggota" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px;">
            <div class="modal-header border-0 px-4 pt-4">
                <h5 class="fw-bold mb-0">Pilih Anggota</h5>
                <button type="button" class="btn-close-circle" data-bs-dismiss="modal"><i class="mdi mdi-close"></i></button>
            </div>
            <div class="modal-body p-4">
                <div class="position-relative mb-4">
                    <i class="mdi mdi-magnify position-absolute" style="left: 15px; top: 12px; font-size: 1.2rem; color: var(--slate-400);"></i>
                    <input type="text" class="search-modal-input ps-5" placeholder="Ketik nama anggota..." onkeyup="filterAnggota(this)">
                </div>
                
                <div class="list-group list-group-flush" id="listAnggota">
                    <button onclick="pilihAnggota('Raka Julian')" class="list-group-item list-group-item-action border-0 rounded-4 mb-2 p-3 d-flex align-items-center hover-item">
                        <div class="avatar-sm bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width:36px; height:36px; font-size:12px; font-weight:700;">RJ</div>
                        <div>
                            <span class="fw-bold d-block">Raka Julian</span>
                            <small class="text-muted">ID: 102190</small>
                        </div>
                    </button>
                    <button onclick="pilihAnggota('Siti Aminah')" class="list-group-item list-group-item-action border-0 rounded-4 mb-2 p-3 d-flex align-items-center hover-item">
                        <div class="avatar-sm bg-success text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width:36px; height:36px; font-size:12px; font-weight:700;">SA</div>
                        <div>
                            <span class="fw-bold d-block">Siti Aminah</span>
                            <small class="text-muted">ID: 102201</small>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBuku" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px;">
            <div class="modal-header border-0 px-4 pt-4">
                <h5 class="fw-bold mb-0">Katalog Koleksi</h5>
                <button type="button" class="btn-close-circle" data-bs-dismiss="modal"><i class="mdi mdi-close"></i></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3">
                    <div class="col-md-6" onclick="tambahItem('Naruto Shippuden Vol.71', 'PRM-01')" style="cursor:pointer">
                        <div class="p-3 border rounded-4 d-flex align-items-center hover-item bg-white">
                            <div class="icon-box bg-light text-primary me-3"><i class="mdi mdi-book-open-page-variant"></i></div>
                            <div><b class="d-block">Naruto Shippuden Vol.71</b><small class="text-muted">Masashi Kishimoto</small></div>
                        </div>
                    </div>
                    <div class="col-md-6" onclick="tambahItem('Laskar Pelangi', 'HEN-02')" style="cursor:pointer">
                        <div class="p-3 border rounded-4 d-flex align-items-center hover-item bg-white">
                            <div class="icon-box bg-light text-primary me-3"><i class="mdi mdi-book-open-page-variant"></i></div>
                            <div><b class="d-block">Laskar Pelangi</b><small class="text-muted">Andrea Hirata</small></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let totalItem = 0;

    function pilihAnggota(nama) {
        document.getElementById('namaAnggota').value = nama;
        document.getElementById('btnCari').classList.add('d-none');
        document.getElementById('btnReset').classList.remove('d-none');
        document.getElementById('boxAnggota').style.background = "var(--primary-light)";
        bootstrap.Modal.getInstance(document.getElementById('modalAnggota')).hide();
    }

    function resetAnggota() {
        document.getElementById('namaAnggota').value = "";
        document.getElementById('btnCari').classList.remove('d-none');
        document.getElementById('btnReset').classList.add('d-none');
        document.getElementById('boxAnggota').style.background = "var(--slate-50)";
    }

    // Fungsi Search Sederhana
    function filterAnggota(input) {
        let filter = input.value.toLowerCase();
        let items = document.getElementById('listAnggota').getElementsByTagName('button');
        for (let i = 0; i < items.length; i++) {
            let txtValue = items[i].textContent || items[i].innerText;
            items[i].style.display = txtValue.toLowerCase().indexOf(filter) > -1 ? "" : "none";
        }
    }

    function tambahItem(judul, kode) {
        totalItem++;
        updateCount();
        document.getElementById('stateKosong').classList.add('d-none');
        
        const tabel = document.querySelector('#tabelItem tbody');
        const row = document.createElement('tr');
        row.className = 'row-animate border-bottom';
        row.innerHTML = `
            <td class="py-3">
                <div class="fw-bold text-dark">${judul}</div>
                <small class="text-muted text-success"><i class="mdi mdi-check-circle me-1"></i>Ready</small>
            </td>
            <td class="py-3 text-center align-middle"><span class="badge-kode">${kode}</span></td>
            <td class="py-3 text-end align-middle">
                <button class="btn-close-circle" onclick="hapusBaris(this)" style="width:28px; height:28px;"><i class="mdi mdi-trash-can-outline" style="font-size:14px;"></i></button>
            </td>
        `;
        tabel.appendChild(row);
        bootstrap.Modal.getInstance(document.getElementById('modalBuku')).hide();
    }

    function hapusBaris(btn) {
        btn.closest('tr').remove();
        totalItem--;
        updateCount();
        if (totalItem === 0) document.getElementById('stateKosong').classList.remove('d-none');
    }

    function updateCount() {
        document.getElementById('badgeCount').innerText = totalItem + ' Item';
    }
</script>