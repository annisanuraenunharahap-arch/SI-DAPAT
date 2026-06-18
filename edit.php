<?php
session_start();
require_once 'koneksi.php';

// Proteksi halaman jika pemohon belum login
if (!isset($_SESSION['pemohon_login'])) {
    header("Location: login.php");
    exit;
}

$id = $_GET['id'];
$result = mysqli_query($koneksi, "SELECT * FROM pengajuan WHERE id = $id");
$data = mysqli_fetch_assoc($result);

if (!$data) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $nik = mysqli_real_escape_string($koneksi, $_POST['nik']);
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $layanan = $_POST['layanan'];
    $tanggal = $_POST['tanggal'];
    
    $ttd = $_POST['ttd_base64'];
    if (empty($ttd)) {
        $ttd = $data['ttd'];
    }

    // Penanganan berkas terunggah baru
    $uploaded_files = json_decode($data['files'], true);
    if (!empty($_FILES['berkas']['name'][0])) {
        $new_uploaded = [];
        foreach ($_FILES['berkas']['name'] as $key => $val) {
            $file_name = time() . '_' . basename($_FILES['berkas']['name'][$key]);
            $target_file = 'img/' . $file_name;

            if (move_uploaded_file($_FILES['berkas']['tmp_name'][$key], $target_file)) {
                $new_uploaded[] = $file_name;
            }
        }
        if (!empty($new_uploaded)) {
            $uploaded_files = $new_uploaded; // Timpa file lama
        }
    }

    $files_json = json_encode($uploaded_files);

    $query = "UPDATE pengajuan SET 
                nik = '$nik', 
                nama = '$nama', 
                layanan = '$layanan', 
                tanggal = '$tanggal', 
                files = '$files_json', 
                ttd = '$ttd' 
              WHERE id = $id";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php");
        exit;
    } else {
        echo "<script>alert('Gagal mengupdate data!');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pengajuan - SI-DAPAT</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-slate-50 min-h-screen py-10 px-4">
    <div class="max-w-2xl mx-auto bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
        <div class="p-6 bg-slate-900 text-white flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold">Edit Berkas Pengajuan</h3>
                <p class="text-xs text-slate-400 mt-1">Ubah atau sesuaikan data jika terdapat kesalahan input.</p>
            </div>
            <a href="index.php" class="p-2.5 bg-slate-800 hover:bg-slate-700 rounded-xl transition-all text-xs">
                <i class="fa-solid fa-arrow-left mr-1"></i> Batal
            </a>
        </div>

        <form action="" method="POST" enctype="multipart/form-data" class="p-6 space-y-6" onsubmit="return handleFormSubmit()">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">NIK Pemohon (16 Digit)</label>
                    <input type="text" name="nik" required pattern="[0-9]{16}" maxlength="16"
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                        value="<?= htmlspecialchars($data['nik']); ?>">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Nama Lengkap Sesuai Akta</label>
                    <input type="text" name="nama" required
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                        value="<?= htmlspecialchars($data['nama']); ?>">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Jenis Layanan Dokumen</label>
                    <select name="layanan" required
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 bg-white outline-none">
                        <option value="KTP" <?= $data['layanan'] === 'KTP' ? 'selected' : ''; ?>>KTP</option>
                        <option value="Kartu Keluarga" <?= $data['layanan'] === 'Kartu Keluarga' ? 'selected' : ''; ?>>Kartu Keluarga</option>
                        <option value="Akta Kelahiran" <?= $data['layanan'] === 'Akta Kelahiran' ? 'selected' : ''; ?>>Akta Kelahiran</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase mb-1">Tanggal Pengajuan</label>
                    <input type="date" name="tanggal" required
                        class="w-full px-3 py-2 border border-slate-200 rounded-xl focus:ring-2 focus:ring-blue-500 outline-none"
                        value="<?= $data['tanggal']; ?>">
                </div>
            </div>

            <!-- Upload File Ganda -->
            <div class="space-y-2">
                <label class="block text-sm font-semibold text-slate-700">Berkas Lama Terarsip</label>
                <div class="flex flex-wrap gap-2 text-xs">
                    <?php 
                    $existing_files = json_decode($data['files'], true);
                    if (!empty($existing_files)): foreach ($existing_files as $ext_file): ?>
                        <span class="bg-slate-100 px-3 py-1.5 border border-slate-200 rounded-lg text-slate-600">
                            <i class="fa-solid fa-paperclip mr-1 text-slate-400"></i><?= htmlspecialchars($ext_file); ?>
                        </span>
                    <?php endforeach; endif; ?>
                </div>
                <label class="block text-sm font-semibold text-slate-700 pt-2">Unggah Berkas Baru untuk Mengganti</label>
                <input type="file" name="berkas[]" multiple
                    class="w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:bg-blue-50 file:text-blue-700">
            </div>

            <!-- Canvas Tanda Tangan Digital -->
            <div class="space-y-2">
                <div class="flex justify-between items-center">
                    <label class="block text-xs font-bold text-slate-600 uppercase">Ganti Tanda Tangan Digital</label>
                    <button type="button" onclick="clearCanvas()" class="text-xs text-red-500 hover:underline">
                        <i class="fa-solid fa-eraser"></i> Buat Baru
                    </button>
                </div>
                <div class="bg-slate-100 border border-slate-200 rounded-2xl overflow-hidden">
                    <canvas id="sig-canvas" height="150" class="w-full h-36 bg-slate-50 cursor-crosshair touch-none"></canvas>
                </div>
                <input type="hidden" name="ttd_base64" id="ttd-base64">
                <p class="text-[11px] text-slate-400">Biarkan kosong jika ingin mempertahankan tanda tangan digital lama Anda.</p>
            </div>

            <button type="submit" name="update"
                class="w-full py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold shadow-lg transition-colors">
                Simpan Perubahan Dokumen
            </button>
        </form>
    </div>

    <!-- SCRIPT HANDLING CANVAS SIGNATURE -->
    <script>
        const canvas = document.getElementById('sig-canvas');
        const ctx = canvas.getContext('2d');
        let drawing = false;

        canvas.width = canvas.parentElement.clientWidth;

        const img = new Image();
        img.src = "<?= $data['ttd']; ?>";
        img.onload = function() {
            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);
        };

        let signatureChanged = false;

        function startDrawing(e) {
            if (!signatureChanged) {
                ctx.clearRect(0, 0, canvas.width, canvas.height);
                signatureChanged = true;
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
            signatureChanged = true;
        }

        function handleFormSubmit() {
            if (signatureChanged) {
                const dataUrl = canvas.toDataURL('image/png');
                document.getElementById('ttd-base64').value = dataUrl;
            }
            return true;
        }
    </script>
</body>
</html>