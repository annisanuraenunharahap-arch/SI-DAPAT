<?php
session_start();
require_once 'koneksi.php';

// Proteksi halaman jika belum login
if (!isset($_SESSION['pemohon_login'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['pemohon_id'];
$pemohon_nama = $_SESSION['pemohon_nama'];
$pemohon_nik = $_SESSION['pemohon_nik'];

// Ambil data pengajuan khusus milik pemohon yang login saja
$query = "SELECT * FROM pengajuan WHERE user_id = $user_id ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
$data_pengajuan = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data_pengajuan[] = $row;
}

// Rekap statistik personal milik pemohon
$total_ktp = 0;
$total_kk = 0;
$total_akta = 0;
foreach ($data_pengajuan as $dp) {
    if ($dp['layanan'] === 'KTP') $total_ktp++;
    if ($dp['layanan'] === 'Kartu Keluarga') $total_kk++;
    if ($dp['layanan'] === 'Akta Kelahiran') $total_akta++;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SI-DAPAT | Portal Mandiri</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 text-slate-800 font-sans min-h-screen flex flex-col md:flex-row">

    <!-- SIDEBAR -->
    <aside class="w-full md:w-64 bg-slate-900 text-slate-300 flex flex-col border-r border-slate-800">
        <div class="p-6 border-b border-slate-800 flex items-center gap-3">
            <div class="bg-blue-600 text-white p-2 rounded-xl">
                <i class="fa-solid fa-id-card text-lg"></i>
            </div>
            <div>
                <span class="font-bold text-white block text-lg tracking-wide">SI-DAPAT</span>
                <!-- Perubahan nama sub-judul sidebar sesuai permintaan -->
                <span class="text-xs text-slate-500 block">Layanan Dokumen Online</span>
            </div>
        </div>

        <nav class="flex-1 p-4 space-y-1">
            <button onclick="switchTab('dashboard')" id="nav-dashboard" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-left font-medium bg-blue-600/10 text-blue-400">
                <i class="fa-solid fa-chart-pie text-lg"></i>
                <span>Portal Pemohon</span>
            </button>
            <button onclick="switchTab('pelayanan')" id="nav-pelayanan" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-left font-medium hover:bg-slate-800 hover:text-white text-slate-300">
                <i class="fa-solid fa-file-invoice text-lg"></i>
                <span>Pengajuan Saya</span>
            </button>
            <button onclick="switchTab('tutorial')" id="nav-tutorial" class="w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-left font-medium hover:bg-slate-800 hover:text-white text-slate-300">
                <i class="fa-solid fa-circle-play text-lg"></i>
                <span>Panduan Video</span>
            </button>
        </nav>

        <div class="p-4 border-t border-slate-800 bg-slate-950/40">
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold">
                    <?= substr($pemohon_nama, 0, 2); ?>
                </div>
                <div class="truncate max-w-[140px]">
                    <span class="font-medium text-white block text-sm truncate"><?= htmlspecialchars($pemohon_nama); ?></span>
                    <span class="text-xs text-slate-500 block truncate">ID: <?= htmlspecialchars($pemohon_nik); ?></span>
                </div>
            </div>
            <a href="logout.php" class="w-full py-2 px-3 bg-red-950/30 hover:bg-red-900/40 border border-red-900/50 rounded-lg text-red-400 text-xs font-semibold flex items-center justify-center gap-2 transition-colors">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar Portal
            </a>
        </div>
    </aside>

    <!-- CONTENT CONTAINER -->
    <main class="flex-1 flex flex-col min-w-0">
        <header class="bg-white border-b border-slate-200 h-16 flex items-center justify-between px-6 z-10">
            <h2 id="header-title" class="text-xl font-bold text-slate-800">Portal Pemohon</h2>
            <div class="flex items-center gap-2">
                <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span class="text-xs text-slate-500 font-semibold">Akun Terverifikasi</span>
            </div>
        </header>

        <div class="flex-1 overflow-y-auto p-6">
            
            <!-- TAB: DASHBOARD -->
            <div id="tab-dashboard" class="space-y-6">
                <!-- Sambutan -->
                <div class="bg-gradient-to-r from-blue-700 to-indigo-700 rounded-3xl p-6 md:p-8 text-white relative overflow-hidden shadow-lg">
                    <h3 class="text-2xl font-bold mb-2">Halo, <?= htmlspecialchars($pemohon_nama); ?>!</h3>
                    <p class="text-blue-100 text-sm max-w-xl">Selamat datang di Portal Layanan Mandiri. Di sini Anda dapat mengajukan permohonan dokumen kependudukan secara cepat tanpa harus antre langsung ke kantor pelayanan.</p>
                    <div class="mt-4 flex gap-3">
                        <a href="tambah.php" class="bg-white text-blue-700 hover:bg-blue-50 font-bold px-5 py-2.5 rounded-xl text-sm transition-all shadow-md">
                            <i class="fa-solid fa-file-signature mr-1.5"></i> Ajukan Berkas Baru
                        </a>
                    </div>
                </div>

                <!-- Statistik Data Milik Pemohon -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 flex items-center gap-4 shadow-sm">
                        <div class="p-3 bg-blue-100 text-blue-600 rounded-xl"><i class="fa-solid fa-id-card text-2xl"></i></div>
                        <div>
                            <span class="text-xs font-semibold text-slate-400 block">KTP DIAJUKAN</span>
                            <span class="text-2xl font-bold text-slate-800"><?= $total_ktp; ?></span>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 flex items-center gap-4 shadow-sm">
                        <div class="p-3 bg-teal-100 text-teal-600 rounded-xl"><i class="fa-solid fa-users text-2xl"></i></div>
                        <div>
                            <span class="text-xs font-semibold text-slate-400 block">KK DIAJUKAN</span>
                            <span class="text-2xl font-bold text-slate-800"><?= $total_kk; ?></span>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 flex items-center gap-4 shadow-sm">
                        <div class="p-3 bg-indigo-100 text-indigo-600 rounded-xl"><i class="fa-solid fa-baby text-2xl"></i></div>
                        <div>
                            <span class="text-xs font-semibold text-slate-400 block">AKTA DIAJUKAN</span>
                            <span class="text-2xl font-bold text-slate-800"><?= $total_akta; ?></span>
                        </div>
                    </div>
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 flex items-center gap-4 shadow-sm">
                        <div class="p-3 bg-amber-100 text-amber-600 rounded-xl"><i class="fa-solid fa-folder-open text-2xl"></i></div>
                        <div>
                            <span class="text-xs font-semibold text-slate-400 block">TOTAL PERMOHONAN</span>
                            <span class="text-2xl font-bold text-slate-800"><?= count($data_pengajuan); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- TAB: PELAYANAN (DATATABLE) -->
            <div id="tab-pelayanan" class="space-y-6 hidden">
                <div class="bg-white p-4 rounded-2xl border border-slate-200 flex flex-col md:flex-row gap-4 items-center justify-between shadow-sm">
                    <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto flex-1">
                        <input type="text" id="table-search" oninput="filterData()"
                            class="pl-4 pr-4 py-2 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 w-full max-w-md"
                            placeholder="Cari permohonan berdasarkan nama pemohon...">
                        <select id="filter-layanan" onchange="filterData()"
                            class="border border-slate-200 rounded-xl px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="ALL">Semua Jenis Layanan</option>
                            <option value="KTP">KTP</option>
                            <option value="Kartu Keluarga">Kartu Keluarga</option>
                            <option value="Akta Kelahiran">Akta Kelahiran</option>
                        </select>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="flex gap-2">
                        <!-- Tautan PDF persyaratan dokumen resmi -->
                        <a href="dokumen/persyaratan_layanan.pdf" download="Persyaratan_Layanan_SI_DAPAT.pdf" 
                           class="bg-red-50 hover:bg-red-100 text-red-700 border border-red-200 font-bold px-4 py-2 rounded-xl text-sm transition-all flex items-center gap-2 shadow-sm">
                            <i class="fa-solid fa-file-pdf"></i> Unduh Persyaratan PDF
                        </a>
                        <a href="tambah.php" class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-4 py-2 rounded-xl text-sm transition-all shadow-md flex items-center gap-2">
                            <i class="fa-solid fa-plus"></i> Permohonan Baru
                        </a>
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm">
                    <table class="w-full text-left border-collapse" id="data-table">
                        <thead>
                            <tr class="bg-slate-50 text-slate-500 text-xs font-bold uppercase tracking-wider border-b border-slate-200">
                                <th class="py-4 px-6">Identitas Pemohon</th>
                                <th class="py-4 px-6">Layanan</th>
                                <th class="py-4 px-6">Tanggal Pengajuan</th>
                                <th class="py-4 px-6">Status Pengajuan</th>
                                <th class="py-4 px-6 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 text-sm">
                            <?php if (empty($data_pengajuan)): ?>
                                <tr>
                                    <td colspan="5" class="py-12 text-center text-slate-400">
                                        <i class="fa-solid fa-folder-open text-4xl mb-2 block"></i>
                                        Belum ada riwayat pengajuan permohonan.
                                    </td>
                                </tr>
                            <?php else: foreach ($data_pengajuan as $dp): ?>
                            <tr class="table-row-item hover:bg-slate-50 transition-colors" 
                                data-nama="<?= strtolower($dp['nama']); ?>" 
                                data-nik="<?= $dp['nik']; ?>" 
                                data-layanan="<?= $dp['layanan']; ?>">
                                <td class="py-4 px-6">
                                    <span class="font-semibold text-slate-900 block"><?= htmlspecialchars($dp['nama']); ?></span>
                                    <span class="text-xs text-slate-400 block mt-0.5"><i class="fa-solid fa-id-badge mr-1"></i><?= htmlspecialchars($dp['nik']); ?></span>
                                </td>
                                <td class="py-4 px-6">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold <?= $dp['layanan'] === 'KTP' ? 'bg-blue-100 text-blue-700' : ($dp['layanan'] === 'Kartu Keluarga' ? 'bg-teal-100 text-teal-700' : 'bg-indigo-100 text-indigo-700'); ?>">
                                        <?= $dp['layanan']; ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-slate-500 font-medium"><?= date('d M Y', strtotime($dp['tanggal'])); ?></td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span> <?= $dp['status']; ?>
                                    </span>
                                </td>
                                <td class="py-4 px-6 text-right space-x-1.5 whitespace-nowrap">
                                    <button onclick="openDetailModal(<?= htmlspecialchars(json_encode($dp)); ?>)" 
                                        class="p-2 bg-blue-50 hover:bg-blue-100 text-blue-600 rounded-lg text-xs inline-flex items-center gap-1 transition-colors">
                                        <i class="fa-solid fa-eye"></i> Detail
                                    </button>
                                    <a href="edit.php?id=<?= $dp['id']; ?>" class="p-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg text-xs inline-flex items-center gap-1 transition-colors">
                                        <i class="fa-solid fa-pencil"></i> Edit
                                    </a>
                                    <a href="hapus.php?id=<?= $dp['id']; ?>" onclick="return confirm('Apakah Anda yakin ingin membatalkan/menghapus pengajuan ini?')" 
                                        class="p-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-xs inline-flex items-center gap-1 transition-colors">
                                        <i class="fa-solid fa-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- TAB: TUTORIAL (MENGGUNAKAN VIDEO LOKAL MP4) -->
            <div id="tab-tutorial" class="space-y-6 hidden">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm space-y-4">
                        <div class="relative aspect-video rounded-xl bg-slate-900 overflow-hidden border border-slate-800 shadow-inner">
                            <video id="video-player" class="w-full h-full" controls src="video/akta_kelahiran.mp4">
                                Browser Anda tidak mendukung pemutar video HTML5.
                            </video>
                        </div>
                        <div>
                            <span class="text-xs bg-blue-100 text-blue-800 font-semibold px-2.5 py-1 rounded-full uppercase" id="video-tag">Akta Kelahiran</span>
                            <h3 class="text-xl font-bold mt-2" id="video-display-title">Panduan Membuat Akta Kelahiran Online</h3>
                            <p class="text-sm text-slate-500 mt-1 leading-relaxed" id="video-display-desc">Langkah-langkah resmi pendaftaran akta kelahiran baru melalui aplikasi layanan online pendaftaran penduduk sipil.</p>
                        </div>
                    </div>
                    
                    <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm flex flex-col">
                        <h4 class="font-bold mb-4 text-slate-800 flex items-center gap-2">
                            <i class="fa-solid fa-list-ol text-blue-600"></i> Daftar Putar Panduan
                        </h4>
                        <div class="space-y-3 flex-1 overflow-y-auto max-h-[380px]" id="playlist-container">
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </main>

    <!-- MODAL DETAIL PERMOHONAN -->
    <div id="detail-modal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl w-full max-w-lg shadow-2xl flex flex-col max-h-[85vh] overflow-hidden transform scale-95 transition-transform">
            <div class="p-6 border-b border-slate-100 flex items-center justify-between bg-slate-50">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">Detail Berkas Permohonan</h3>
                    <p class="text-xs text-slate-500">Status dan arsip dokumen kependudukan digital.</p>
                </div>
                <button onclick="closeDetailModal()" class="p-2 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            
            <div class="p-6 space-y-4 overflow-y-auto text-sm">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 block uppercase">NIK Pemohon</span>
                        <span id="detail-nik" class="font-bold text-slate-700"></span>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 block uppercase">Nama Lengkap</span>
                        <span id="detail-nama" class="font-bold text-slate-700"></span>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 block uppercase">Jenis Layanan</span>
                        <span id="detail-layanan" class="font-bold text-blue-600"></span>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-slate-400 block uppercase">Tanggal Pengajuan</span>
                        <span id="detail-tanggal" class="font-bold text-slate-700"></span>
                    </div>
                </div>

                <div class="border-t border-slate-100 pt-3">
                    <span class="text-xs font-semibold text-slate-400 block uppercase mb-1.5">File Persyaratan Terunggah</span>
                    <div id="detail-files-list" class="space-y-1"></div>
                </div>

                <div class="border-t border-slate-100 pt-3 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-semibold text-slate-400 block uppercase">Tanda Tangan Digital Pemohon</span>
                        <span class="text-[10px] text-slate-400">Tersertifikasi sistem SI-DAPAT</span>
                    </div>
                    <img id="detail-ttd-img" src="" alt="Tanda Tangan" class="h-16 border border-slate-100 bg-slate-50 rounded p-1">
                </div>
            </div>

            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end">
                <button onclick="closeDetailModal()" class="px-5 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-colors">
                    Tutup Detail
                </button>
            </div>
        </div>
    </div>

    <!-- SCRIPT UTAMA -->
    <script>
        // DATA DAFTAR PUTAR VIDEO LOKAL
        const playlistData = [
            {
                id: 1,
                title: "Panduan Membuat Akta Kelahiran Online",
                desc: "Langkah-langkah resmi pendaftaran akta kelahiran baru melalui aplikasi layanan online pendaftaran penduduk sipil.",
                videoPath: "video/akta_kelahiran.mp4", 
                duration: "03:45",
                tag: "Akta Kelahiran"
            },
            {
                id: 2,
                title: "Cara Urus Kartu Keluarga (KK) Baru Secara Mandiri",
                desc: "Video edukasi mengenai cara penambahan anggota keluarga, perbaikan data, hingga mencetak kartu keluarga secara mandiri.",
                videoPath: "video/kartu_keluarga.mp4", 
                duration: "05:12",
                tag: "Kartu Keluarga"
            },
            {
                id: 3,
                title: "E-KTP & Aktivasi Identitas Kependudukan Digital",
                desc: "Cara melakukan aktivasi IKD (Identitas Kependudukan Digital) langsung lewat smartphone Anda tanpa ribet.",
                videoPath: "video/ktp_digital.mp4", 
                duration: "04:30",
                tag: "KTP Digital"
            }
        ];

        let activeVideo = playlistData[0];

        window.onload = function() {
            renderPlaylist();
        };

        function renderPlaylist() {
            const container = document.getElementById('playlist-container');
            container.innerHTML = '';

            playlistData.forEach((item) => {
                const isActive = item.id === activeVideo.id;
                const activeClasses = isActive 
                    ? "bg-blue-50 border-blue-200 text-blue-700" 
                    : "bg-white hover:bg-slate-50 border-slate-100 text-slate-700";

                const itemDiv = document.createElement('div');
                itemDiv.className = `flex gap-3 p-3 rounded-xl border cursor-pointer transition-all ${activeClasses}`;
                itemDiv.onclick = () => selectVideo(item.id);
                itemDiv.innerHTML = `
                    <div class="relative w-20 h-14 bg-slate-800 text-white flex items-center justify-center rounded-lg overflow-hidden shrink-0 border border-slate-200">
                        <i class="fa-solid fa-video text-lg opacity-40"></i>
                        <span class="absolute bottom-1 right-1 bg-black/75 text-[9px] text-white px-1 rounded font-semibold">${item.duration}</span>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h5 class="font-bold text-xs line-clamp-2">${item.title}</h5>
                        <p class="text-[10px] text-slate-400 mt-1 flex items-center gap-1 font-medium">
                            <i class="fa-solid fa-play-circle text-blue-500"></i> ${item.tag}
                        </p>
                    </div>
                `;
                container.appendChild(itemDiv);
            });
        }

        function selectVideo(id) {
            const selected = playlistData.find(v => v.id === id);
            if (!selected) return;

            activeVideo = selected;

            const player = document.getElementById('video-player');
            player.src = selected.videoPath; 
            player.play(); 
            
            document.getElementById('video-display-title').innerText = selected.title;
            document.getElementById('video-display-desc').innerText = selected.desc;
            document.getElementById('video-tag').innerText = selected.tag;
            
            renderPlaylist();
        }

        function switchTab(tabName) {
            document.getElementById('tab-dashboard').classList.add('hidden');
            document.getElementById('tab-pelayanan').classList.add('hidden');
            document.getElementById('tab-tutorial').classList.add('hidden');

            document.getElementById(`tab-${tabName}`).classList.remove('hidden');

            const btns = ['nav-dashboard', 'nav-pelayanan', 'nav-tutorial'];
            btns.forEach(id => {
                const btn = document.getElementById(id);
                btn.className = "w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-left font-medium hover:bg-slate-800 hover:text-white text-slate-300";
            });

            const activeBtn = document.getElementById(`nav-${tabName}`);
            activeBtn.className = "w-full flex items-center gap-3 px-4 py-3 rounded-xl transition-all text-left font-medium bg-blue-600/10 text-blue-400";
            
            document.getElementById('header-title').innerText = tabName === 'dashboard' ? 'Portal Pemohon' : (tabName === 'pelayanan' ? 'Pengajuan Saya' : 'Panduan Video');

            // Otomatis pause video jika pengguna keluar dari menu panduan video
            if (tabName !== 'tutorial') {
                const player = document.getElementById('video-player');
                if (player) {
                    player.pause();
                }
            }
        }

        // CLIENT-SIDE FILTER (DATATABLE SEARCH)
        function filterData() {
            const search = document.getElementById('table-search').value.toLowerCase();
            const layanan = document.getElementById('filter-layanan').value;
            const rows = document.querySelectorAll('.table-row-item');

            rows.forEach(row => {
                const nama = row.getAttribute('data-nama');
                const nik = row.getAttribute('data-nik');
                const rowLayanan = row.getAttribute('data-layanan');

                const matchesSearch = nama.includes(search) || nik.includes(search);
                const matchesLayanan = layanan === 'ALL' || rowLayanan === layanan;

                if (matchesSearch && matchesLayanan) {
                    row.classList.remove('hidden');
                } else {
                    row.classList.add('hidden');
                }
            });
        }

        // MODAL DETAIL CONTROLLERS
        function openDetailModal(data) {
            document.getElementById('detail-nik').innerText = data.nik;
            document.getElementById('detail-nama').innerText = data.nama;
            document.getElementById('detail-layanan').innerText = data.layanan;
            document.getElementById('detail-tanggal').innerText = data.tanggal;
            document.getElementById('detail-ttd-img').src = data.ttd;

            const filesListDiv = document.getElementById('detail-files-list');
            filesListDiv.innerHTML = '';
            
            const files = JSON.parse(data.files);
            if(files.length > 0) {
                files.forEach(file => {
                    filesListDiv.innerHTML += `
                        <a href="img/${file}" target="_blank" class="text-xs text-blue-600 hover:underline flex items-center gap-1.5 py-0.5">
                            <i class="fa-solid fa-file-pdf text-red-500"></i> ${file}
                        </a>
                    `;
                });
            } else {
                filesListDiv.innerHTML = '<span class="text-xs text-slate-400">Tidak ada berkas terlampir</span>';
            }

            const modal = document.getElementById('detail-modal');
            modal.classList.remove('hidden');
        }

        function closeDetailModal() {
            document.getElementById('detail-modal').classList.add('hidden');
        }
    </script>
</body>
</html>