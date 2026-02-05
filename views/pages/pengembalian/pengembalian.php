<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@mdi/font@7.2.96/css/materialdesignicons.min.css">

<style>
    :root {
        --primary: #2563eb;
        --primary-light: #eff6ff;
        --success: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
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

    .search-modal-input {
        background: var(--slate-100);
        border: 1.5px solid transparent;
        border-radius: 14px;
        padding: 14px 16px 14px 48px !important;
        width: 100%;
        outline: none;
        font-weight: 500;
        height: 50px;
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
    .btn-close-circle {
        width: 32px; height: 32px;
        border-radius: 50%;
        background: var(--slate-200);
        border: none;
        display: flex; align-items: center; justify-content: center;
    }

    .badge-kode {
        background: var(--slate-200);
        color: var(--slate-700);
        padding: 4px 10px; border-radius: 8px;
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
                    <div class="icon-box bg-warning text-white me-3 shadow-sm">
                        <i class="mdi mdi-arrow-u-left-top"></i>
                    </div>
                    <div>
                        <h5 class="font-weight-bold mb-0">Pengembalian Koleksi</h5>
                        <small class="text-muted">Proses pengembalian buku</small>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="label-tag">Cari Data Peminjam</label>
                    <div class="input-group-custom" id="boxAnggota">
                        <i class="mdi mdi-account-search-outline text-primary me-2" style="font-size: 1.4rem;"></i>
                        <input type="text" id="namaAnggota" class="form-control border-0 bg-transparent p-0 shadow-none fw-bold" placeholder="Nama atau ID Anggota..." readonly>
                        <button class="btn-action btn-primary-custom" id="btnCari" data-bs-toggle="modal" data-bs-target="#modalKembali">Cari</button>
                        <button class="btn-close-circle d-none" id="btnReset" onclick="resetForm()"><i class="mdi mdi-close"></i></button>
                    </div>
                </div>

                <div class="row pt-3 border-top">
                    <div class="col-6">
                        <label class="label-tag">Tgl Kembali (Hari ini)</label>
                        <div class="fw-bold p-2 bg-light rounded-3 text-center">29 Jan 2026</div>
                    </div>
                    <div class="col-6">
                        <label class="label-tag">Total Denda</label>
                        <div id="totalDenda" class="fw-bold p-2 bg-light rounded-3 text-center text-success">Rp 0</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="glass-card shadow-sm h-100 d-flex flex-column animate-fade-in" style="animation-delay: 0.1s;">
                <div class="p-4 d-flex justify-content-between align-items-center border-bottom">
                    <h5 class="font-weight-bold mb-0">Buku yang Dikembalikan</h5>
                    <div id="badgeCount" class="badge text-warning px-3 py-2" style="border-radius:10px; background:#fff7ed;">0 Item</div>
                </div>

                <div class="flex-grow-1 px-4 overflow-auto" style="max-height: 400px;">
                    <table class="table" id="tabelItem">
                        <thead>
                            <tr class="small text-muted">
                                <th class="border-0">Informasi Buku</th>
                                <th class="border-0 text-center">Tenggat</th>
                                <th class="border-0 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    
                    <div id="stateKosong" class="text-center py-5">
                        <i class="mdi mdi-book-check-outline text-light" style="font-size: 5rem;"></i>
                        <p class="text-muted fw-bold small">Pilih anggota untuk memuat daftar pinjaman</p>
                    </div>
                </div>

                <div class="p-4 bg-white border-top" style="border-radius: 0 0 28px 28px;">
                    <button class="btn w-100 py-3 text-white fw-bold shadow-sm" style="background:var(--warning); border-radius:16px;">
                        <i class="mdi mdi-check-circle-outline me-2"></i>Konfirmasi Pengembalian
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalKembali" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px;">
            <div class="modal-header border-0 px-4 pt-4">
                <h5 class="fw-bold mb-0">Cari Peminjam</h5>
                <button type="button" class="btn-close-circle" data-bs-dismiss="modal"><i class="mdi mdi-close"></i></button>
            </div>
            <div class="modal-body p-4">
                <div class="position-relative mb-4">
                    <i class="mdi mdi-magnify position-absolute" style="left: 15px; top: 12px; font-size: 1.2rem; color: var(--slate-400);"></i>
                    <input type="text" class="search-modal-input ps-5" placeholder="Ketik nama anggota..." onkeyup="filterPeminjam(this)">
                </div>
                
                <div class="list-group list-group-flush" id="listPeminjam">
                    <button onclick="prosesKembali('Raka Julian', '102190', [{judul:'Laskar Pelangi', kode:'HEN-02', tgl:'25 Jan 2026'}, {judul:'Filosofi Teras', kode:'BKS-09', tgl:'29 Jan 2026'}])" class="list-group-item list-group-item-action border-0 rounded-4 mb-2 p-3 d-flex align-items-center hover-item">
                        <div class="avatar-sm bg-primary text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width:36px; height:36px; font-size:12px; font-weight:700;">RJ</div>
                        <div class="flex-grow-1">
                            <span class="fw-bold d-block">Raka Julian</span>
                            <small class="text-muted">Pinjam: 2 Buku</small>
                        </div>
                        <i class="mdi mdi-chevron-right text-slate-400"></i>
                    </button>

                    <button onclick="prosesKembali('Siti Aminah', '102201', [{judul:'Naruto Vol.71', kode:'PRM-01', tgl:'10 Feb 2026'}])" class="list-group-item list-group-item-action border-0 rounded-4 mb-2 p-3 d-flex align-items-center hover-item">
                        <div class="avatar-sm bg-success text-white rounded-circle me-3 d-flex align-items-center justify-content-center" style="width:36px; height:36px; font-size:12px; font-weight:700;">SA</div>
                        <div class="flex-grow-1">
                            <span class="fw-bold d-block">Siti Aminah</span>
                            <small class="text-muted">Pinjam: 1 Buku</small>
                        </div>
                        <i class="mdi mdi-chevron-right text-slate-400"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    let currentItems = 0;

    function filterPeminjam(input) {
        let filter = input.value.toLowerCase();
        let items = document.getElementById('listPeminjam').getElementsByTagName('button');
        for (let i = 0; i < items.length; i++) {
            let txtValue = items[i].textContent || items[i].innerText;
            items[i].style.display = txtValue.toLowerCase().indexOf(filter) > -1 ? "" : "none";
        }
    }

    function prosesKembali(nama, id, bukuList) {
        // Update Identitas
        document.getElementById('namaAnggota').value = nama + " (ID: " + id + ")";
        document.getElementById('btnCari').classList.add('d-none');
        document.getElementById('btnReset').classList.remove('d-none');
        document.getElementById('boxAnggota').style.background = "#fffbeb"; // Warna warning soft

        // Reset Tabel
        const tabelBody = document.querySelector('#tabelItem tbody');
        tabelBody.innerHTML = "";
        document.getElementById('stateKosong').classList.add('d-none');

        // Isi Tabel dengan Buku yang dipinjam
        bukuList.forEach(buku => {
            currentItems++;
            const row = document.createElement('tr');
            row.className = 'row-animate border-bottom';
            row.innerHTML = `
                <td class="py-3">
                    <div class="fw-bold text-dark">${buku.judul}</div>
                    <small class="badge bg-light text-primary border-0 px-2">ID: ${buku.kode}</small>
                </td>
                <td class="py-3 text-center align-middle">
                    <span class="small fw-bold ${isLate(buku.tgl) ? 'text-danger' : 'text-success'}">${buku.tgl}</span>
                </td>
                <td class="py-3 text-end align-middle">
                    <div class="form-check form-switch d-inline-block">
                        <input class="form-check-input" type="checkbox" checked onclick="hitungUlang()">
                    </div>
                </td>
            `;
            tabelBody.appendChild(row);
        });

        updateUI();
        bootstrap.Modal.getInstance(document.getElementById('modalKembali')).hide();
    }

    function isLate(tglStr) {
        const today = new Date("2026-01-29");
        const due = new Date(tglStr);
        return today > due;
    }

    function resetForm() {
        document.getElementById('namaAnggota').value = "";
        document.getElementById('btnCari').classList.remove('d-none');
        document.getElementById('btnReset').classList.add('d-none');
        document.getElementById('boxAnggota').style.background = "var(--slate-50)";
        document.querySelector('#tabelItem tbody').innerHTML = "";
        document.getElementById('stateKosong').classList.remove('d-none');
        currentItems = 0;
        updateUI();
    }

    function updateUI() {
        document.getElementById('badgeCount').innerText = currentItems + ' Item';
        // Simulasi denda sederhana
        document.getElementById('totalDenda').innerText = currentItems > 1 ? "Rp 5.000" : "Rp 0";
        document.getElementById('totalDenda').className = currentItems > 1 ? "fw-bold p-2 bg-light rounded-3 text-center text-danger" : "fw-bold p-2 bg-light rounded-3 text-center text-success";
    }

    function hitungUlang() {
        // Logika ketika checkbox diklik (misal hanya mengembalikan sebagian buku)
        let checked = document.querySelectorAll('.form-check-input:checked').length;
        document.getElementById('badgeCount').innerText = checked + ' Item';
    }
</script>