<?php
session_start();
require_once 'koneksi.php';

// Proteksi halaman jika pemohon belum login
if (!isset($_SESSION['pemohon_login'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['pemohon_id'];
$pemohon_nama = $_SESSION['pemohon_nama'];
$pemohon_nik = $_SESSION['pemohon_nik'];

if (isset($_POST['submit'])) {
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $layanan = $_POST['layanan'];
    $tanggal = $_POST['tanggal'];
    $ttd = $_POST['ttd_base64'];

    // Penanganan unggahan banyak berkas (Multiple File Upload)
    $uploaded_files = [];
    if (!empty($_FILES['berkas']['name'][0])) {
        if (!is_dir('img')) {
            mkdir('img', 0777, true);
        }

        foreach ($_FILES['berkas']['name'] as $key => $val) {
            $file_name = time() . '_' . basename($_FILES['berkas']['name'][$key]);
            $target_file = 'img/' . $file_name;

            if (move_uploaded_file($_FILES['berkas']['tmp_name'][$key], $target_file)) {
                $uploaded_files[] = $file_name;
            }
        }
    }

    $files_json = json_encode($uploaded_files);

    // Simpan ke database dengan mengikat 'user_id' pemohon yang login
    $query = "INSERT INTO pengajuan (user_id, nik, nama, layanan, tanggal, files, ttd) 
              VALUES ($user_id, '$nik', '$nama', '$layanan', '$tanggal', '$files_json', '$ttd')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Gagal mengirim pengajuan berkas!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Pengajuan Baru - SI-DAPAT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen py-10 px-4">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="p-6 bg-slate-900 text-white flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold">Formulir Pengajuan Berkas</h3>
                <p class="text-xs text-slate-400 mt-1">Isi data permohonan sesuai dengan dokumen resmi Anda.</p>
            </div>
            <a href="index.php" class="p-2.5 bg-slate-800 hover:bg-slate-700 rounded-xl transition-all text-xs">
                <i class="fa-solid fa-arrow-left mr-1"></i> Batal
            </a>
        </div>

        <!-- Form pendaftaran dengan ID khusus untuk dikirim via JS -->
        <form id="form-pengajuan" action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">NIK Pemohon (Sesuai KTP)</label>
                    <input type="text" id="input-nik" name="nik" required pattern="[0-9]{16}" maxlength="16"
                        class="w-full px-3 py-2.5 border border-slate-200 bg-white font-semibold text-slate-700 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                        value="<?= htmlspecialchars($pemohon_nik); ?>">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Nama Pemohon (Sesuai Akta)</label>
                    <input type="text" id="input-nama" name="nama" required
                        class="w-full px-3 py-2.5 border border-slate-200 bg-white font-semibold text-slate-700 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                        value="<?= htmlspecialchars($pemohon_nama); ?>">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Jenis Layanan Dokumen</label>
                    <select id="input-layanan" name="layanan" required
                        class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white outline-none">
                        <option value="">-- Pilih Layanan --</option>
                        <option value="KTP">KTP</option>
                        <option value="Kartu Keluarga">Kartu Keluarga</option>
                        <option value="Akta Kelahiran">Akta Kelahiran</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Tanggal Pengajuan Hari Ini</label>
                    <input type="date" id="input-tanggal" name="tanggal" required
                        class="w-full px-3 py-2.5 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none">
                </div>
            </div>

            <!-- Upload File Ganda -->
            <div class="space-y-2">
                <label class="block text-xs font-bold text-slate-600 uppercase">Unggah Berkas Persyaratan (Multiple Upload)</label>
                <input type="file" id="input-berkas" name="berkas[]" multiple required
                    class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-[10px] text-slate-400">Anda dapat langsung menyeleksi beberapa file PDF/Scan sekaligus (misal: scan akta lama, ijazah, surat nikah).</p>
            </div>

            <!-- Canvas Tanda Tangan Digital -->
            <div class="space-y-2">
                <div class="flex justify-between items-center">
                    <label class="block text-xs font-bold text-slate-600 uppercase">Gambar Tanda Tangan Digital Anda</label>
                    <button type="button" onclick="clearCanvas()" class="text-xs text-red-500 hover:underline">
                        <i class="fa-solid fa-eraser"></i> Hapus Coretan
                    </button>
                </div>
                <div class="bg-slate-100 border border-slate-200 rounded-2xl overflow-hidden">
                    <canvas id="sig-canvas" height="150" class="w-full h-36 bg-slate-50 cursor-crosshair touch-none"></canvas>
                </div>
                <input type="hidden" name="ttd_base64" id="ttd-base64">
                <p class="text-[11px] text-slate-400">Sapukan kursor mouse atau sentuhan jari Anda langsung pada kotak canvas di atas.</p>
            </div>

            <!-- Tombol Tersembunyi Asli yang Digunakan untuk Memicu Pengiriman Form PHP -->
            <button type="submit" id="real-submit-btn" name="submit" class="hidden"></button>

            <!-- Tombol Pemicu Pratinjau Konfirmasi -->
            <button type="button" onclick="triggerConfirmModal()"
                class="w-full py-3.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-lg shadow-blue-500/20 transition-all flex items-center justify-center gap-2">
                <i class="fa-solid fa-file-invoice"></i> Kirim Permohonan Mandiri
            </button>
        </form>
    </div>

    <!-- MODAL POP-UP: PRATINJAU KONFIRMASI (Tetap berada di halaman yang sama) -->
    <div id="confirm-modal" class="hidden fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl w-full max-w-lg shadow-2xl flex flex-col max-h-[90vh] overflow-hidden transform scale-95 transition-transform duration-300">
            <!-- Header Modal -->
            <div class="p-6 border-b border-slate-100 bg-slate-50 flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-bold text-slate-800"><i class="fa-solid fa-circle-check text-blue-600 mr-1.5"></i>Konfirmasi Pengajuan</h3>
                    <p class="text-xs text-slate-500">Pastikan seluruh data permohonan berikut sudah benar.</p>
                </div>
                <button type="button" onclick="closeConfirmModal()" class="p-2 text-slate-400 hover:text-slate-600 rounded-lg hover:bg-slate-100">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            
            <!-- Isi Konten Modal (Dinamis dari Input Form) -->
            <div class="p-6 space-y-4 overflow-y-auto text-sm">
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-slate-50 p-3 rounded-xl">
                        <span class="text-[10px] font-bold text-slate-400 block uppercase">NIK Pemohon</span>
                        <span id="preview-nik" class="font-semibold text-slate-800"></span>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-xl">
                        <span class="text-[10px] font-bold text-slate-400 block uppercase">Nama Pemohon</span>
                        <span id="preview-nama" class="font-semibold text-slate-800"></span>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-xl">
                        <span class="text-[10px] font-bold text-slate-400 block uppercase">Jenis Layanan</span>
                        <span id="preview-layanan" class="font-bold text-blue-600"></span>
                    </div>
                    <div class="bg-slate-50 p-3 rounded-xl">
                        <span class="text-[10px] font-bold text-slate-400 block uppercase">Tanggal Pengajuan</span>
                        <span id="preview-tanggal" class="font-semibold text-slate-800"></span>
                    </div>
                </div>

                <!-- Bagian Berkas Pendukung -->
                <div class="border-t border-slate-100 pt-3">
                    <span class="text-xs font-bold text-slate-500 block uppercase mb-1.5">Berkas Yang Siap Diunggah</span>
                    <div id="preview-files-list" class="space-y-1 bg-slate-50 p-3 rounded-xl">
                        <!-- List file diisi otomatis lewat JS -->
                    </div>
                </div>

                <!-- Bagian Gambar Tanda Tangan Digital -->
                <div class="border-t border-slate-100 pt-3 flex items-center justify-between">
                    <div>
                        <span class="text-xs font-bold text-slate-500 block uppercase">Tanda Tangan Digital</span>
                        <span class="text-[10px] text-slate-400 block mt-0.5">Tersertifikasi sistem SI-DAPAT</span>
                    </div>
                    <img id="preview-ttd-img" src="" alt="Pratinjau TTD" class="h-16 border border-slate-200 bg-white rounded-lg p-1.5 shadow-inner">
                </div>
            </div>

            <!-- Tombol Aksi di Modal -->
            <div class="p-4 bg-slate-50 border-t border-slate-100 flex justify-end gap-3">
                <button type="button" onclick="closeConfirmModal()" 
                    class="px-5 py-2.5 border border-slate-200 hover:bg-slate-100 rounded-xl text-xs font-bold text-slate-600 transition-colors">
                    Periksa Kembali
                </button>
                <button type="button" onclick="submitRealForm()" 
                    class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-xs font-bold transition-colors shadow-lg shadow-blue-500/20">
                    Ya, Kirim Sekarang
                </button>
            </div>
        </div>
    </div>

    <!-- SCRIPT HANDLING CANVAS SIGNATURE & MODAL POPUP -->
    <script>
        const canvas = document.getElementById('sig-canvas');
        const ctx = canvas.getContext('2d');
        let drawing = false;

        canvas.width = canvas.parentElement.clientWidth;

        ctx.fillStyle = '#cbd5e1';
        ctx.font = 'italic 12px sans-serif';
        ctx.textAlign = 'center';
        ctx.fillText('Silakan coret tanda tangan Anda di sini', canvas.width / 2, canvas.height / 2);

        let hasSigned = false;

        function startDrawing(e) {
            if(!hasSigned) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                hasSigned = true;
            }
            drawing = true;
            draw(e);
        }

        function stopDrawing() {
            drawing = false;
            ctx.beginPath();
        }

        function draw(e) {
            if (!drawing) return;
            const rect = canvas.getBoundingClientRect();
            const clientX = e.touches ? e.touches[0].clientX : e.clientX;
            const clientY = e.touches ? e.touches[0].clientY : e.clientY;
            
            ctx.lineWidth = 3;
            ctx.lineCap = 'round';
            ctx.strokeStyle = '#1e3a8a';

            ctx.lineTo(clientX - rect.left, clientY - rect.top);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(clientX - rect.left, clientY - rect.top);
        }

        canvas.addEventListener('mousedown', startDrawing);
        canvas.addEventListener('mousemove', draw);
        canvas.addEventListener('mouseup', stopDrawing);

        canvas.addEventListener('touchstart', startDrawing);
        canvas.addEventListener('touchmove', draw);
        canvas.addEventListener('touchend', stopDrawing);

        function clearCanvas() {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.fillStyle = '#cbd5e1';
            ctx.font = 'italic 12px sans-serif';
            ctx.textAlign = 'center';
            ctx.fillText('Silakan coret tanda tangan Anda di sini', canvas.width / 2, canvas.height / 2);
            hasSigned = false;
        }

        // FUNGSI MEMBUKA MODAL POP-UP KONFIRMASI (Tanpa Pindah Halaman)
        function triggerConfirmModal() {
            // Validasi Input Dasar
            const nik = document.getElementById('input-nik').value;
            const nama = document.getElementById('input-nama').value;
            const layanan = document.getElementById('input-layanan').value;
            const tanggal = document.getElementById('input-tanggal').value;
            const berkas = document.getElementById('input-berkas').files;

            if (nik.length !== 16 || isNaN(nik)) {
                alert('NIK wajib diisi berupa angka 16 Digit!');
                return;
            }
            if (nama.trim() === '') {
                alert('Nama lengkap tidak boleh kosong!');
                return;
            }
            if (layanan === '') {
                alert('Silakan pilih jenis layanan dokumen!');
                return;
            }
            if (tanggal === '') {
                alert('Tanggal pengajuan tidak boleh kosong!');
                return;
            }
            if (berkas.length === 0) {
                alert('Silakan unggah berkas persyaratan terlebih dahulu!');
                return;
            }
            if (!hasSigned) {
                alert('Tanda tangan digital Anda wajib dibubuhi!');
                return;
            }

            // Transfer data dari form ke Modal Pop-up
            document.getElementById('preview-nik').innerText = nik;
            document.getElementById('preview-nama').innerText = nama;
            document.getElementById('preview-layanan').innerText = layanan;
            document.getElementById('preview-tanggal').innerText = tanggal;

            // Membaca pratinjau tanda tangan
            const dataUrl = canvas.toDataURL('image/png');
            document.getElementById('preview-ttd-img').src = dataUrl;
            document.getElementById('ttd-base64').value = dataUrl;

            // Membaca list berkas yang dipilih pemohon
            const listPreview = document.getElementById('preview-files-list');
            listPreview.innerHTML = '';
            for (let i = 0; i < berkas.length; i++) {
                listPreview.innerHTML += `
                    <div class="flex items-center gap-1.5 text-xs text-slate-700 font-medium py-0.5">
                        <i class="fa-solid fa-file-pdf text-red-500"></i> ${berkas[i].name}
                    </div>
                `;
            }

            // Tampilkan Modal dengan menghapus kelas 'hidden'
            document.getElementById('confirm-modal').classList.remove('hidden');
        }

        // FUNGSI MENUTUP MODAL POP-UP
        function closeConfirmModal() {
            document.getElementById('confirm-modal').classList.add('hidden');
        }

        // PROSES SUBMIT REAL DENGAN PEMICU KLIK TOMBOL TERSEMBUNYI
        function submitRealForm() {
            document.getElementById('real-submit-btn').click();
        }

        document.getElementById('input-tanggal').value = new Date().toISOString().split('T')[0];
    </script>
</body>
</html>