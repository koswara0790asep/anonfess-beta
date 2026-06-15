<?php
/**
 * MENFES APP - create.php
 * Halaman form kirim menfes anonim
 */
require_once 'config.php';

$errors  = [];
$success = false;
$oldNick = '';
$oldMsg  = '';

// ── HANDLE FORM SUBMIT ──
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Cek spam limit
    if (!checkSpamLimit()) {
        $errors['global'] = 'Kamu terlalu sering kirim! Tunggu beberapa menit ya. ⏳';
    } else {
        // Ambil & sanitasi input
        $nickname = sanitizeInput($_POST['nickname'] ?? '');
        $message  = sanitizeInput($_POST['message']  ?? '');

        $oldNick = $nickname;
        $oldMsg  = $message;

        // Validasi nickname
        if ($nickname && strlen($nickname) > 50) {
            $errors['nickname'] = 'Nama samaran max 50 karakter.';
        }

        // Validasi message
        if (empty($message)) {
            $errors['message'] = 'Isi pesan wajib diisi! Jangan cuma diam. 😅';
        } elseif (strlen($message) < 10) {
            $errors['message'] = 'Pesan terlalu pendek. Minimal 10 karakter.';
        } elseif (strlen($message) > 300) {
            $errors['message'] = 'Pesan terlalu panjang. Maksimal 300 karakter.';
        }

        // Jika tidak ada error, simpan ke DB
        if (empty($errors)) {
            global $badWords;

            // Filter kata kasar
            $filteredNick = $nickname ? filterBadWords($nickname, $badWords) : null;
            $filteredMsg  = filterBadWords($message, $badWords);

            $stmt = $pdo->prepare(
                "INSERT INTO menfes (nickname, message) VALUES (:nickname, :message)"
            );
            $stmt->execute([
                ':nickname' => $filteredNick ?: null,
                ':message'  => $filteredMsg,
            ]);

            // Catat ke session (anti-spam)
            recordSubmission();

            // Set flash message & redirect
            $_SESSION['flash'] = 'Menfes kamu berhasil dikirim! 🎉';
            header('Location: index.php');
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kirim Menfes — MENFES App</title>
    <meta name="description" content="Kirim curhatan anonim kamu sekarang. Tidak perlu daftar, tidak perlu login.">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ════ HEADER ════ -->
<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="logo">
            <span class="logo-dot"></span>
            MENFES
        </a>
        <span class="header-tagline">100% Anonim</span>
        <nav class="header-nav">
            <a href="index.php" class="btn btn-secondary">← Lihat Semua</a>
        </nav>
    </div>
</header>

<!-- ════ CREATE HERO ════ -->
<section class="create-hero">
    <h1>✏ Kirim Menfes</h1>
    <p>Anonim, bebas, tanpa jejak. Cuma kamu yang tau isinya.</p>
</section>

<!-- ════ MAIN CONTENT ════ -->
<main class="create-container">

    <!-- Global Error -->
    <?php if (!empty($errors['global'])): ?>
    <div class="flash error" style="position:static;transform:none;width:100%;margin-bottom:24px;animation:none;">
        <span class="flash-icon">⚠</span>
        <?= htmlspecialchars($errors['global']) ?>
    </div>
    <?php endif; ?>

    <!-- Form Card -->
    <div class="form-card">
        <h2 class="form-title">
            <span class="form-title-num">01</span>
            Isi Form Menfes
        </h2>

        <!-- Rules Box -->
        <div class="rules-box">
            <strong>⚡ Peraturan Singkat</strong>
            <ul>
                <li>Tidak boleh mengandung SARA, ujaran kebencian, atau konten berbahaya</li>
                <li>Kata kasar akan otomatis difilter dengan tanda bintang (***)</li>
                <li>Admin bisa hapus menfes yang melanggar langsung dari database</li>
                <li>Maks 3 kiriman per 10 menit untuk mencegah spam</li>
            </ul>
        </div>

        <form id="menfesForm" method="POST" action="create.php" novalidate>

            <!-- Nickname -->
            <div class="form-group">
                <label class="form-label" for="nickname">
                    Nama Samaran
                    <span class="optional">(opsional)</span>
                </label>
                <input
                    type="text"
                    id="nickname"
                    name="nickname"
                    class="form-input <?= !empty($errors['nickname']) ? 'error-field' : '' ?>"
                    placeholder="Misal: Si Pemalu, Anonim Galau, ..."
                    maxlength="50"
                    value="<?= htmlspecialchars($oldNick) ?>"
                    autocomplete="off"
                >
                <?php if (!empty($errors['nickname'])): ?>
                <p class="field-error">⚠ <?= htmlspecialchars($errors['nickname']) ?></p>
                <?php endif; ?>
                <p class="form-hint">Kosongkan untuk tampil sebagai "Anonim"</p>
            </div>

            <!-- Message -->
            <div class="form-group">
                <label class="form-label" for="message">
                    Isi Menfes <span style="color:var(--red)">*</span>
                </label>
                <textarea
                    id="message"
                    name="message"
                    class="form-textarea <?= !empty($errors['message']) ? 'error-field' : '' ?>"
                    placeholder="Tulis apapun yang ingin kamu sampaikan... perasaan, rahasia, ungkapan hati, atau sekedar pengumuman random. Bebas!"
                    maxlength="300"
                    required
                    rows="6"
                ><?= htmlspecialchars($oldMsg) ?></textarea>
                <?php if (!empty($errors['message'])): ?>
                <p class="field-error">⚠ <?= htmlspecialchars($errors['message']) ?></p>
                <?php endif; ?>

                <!-- Character Counter -->
                <div class="char-counter-wrap">
                    <div class="char-bar-bg">
                        <div class="char-bar" id="charBar" style="width:0%"></div>
                    </div>
                    <span class="char-count" id="charCount">300 karakter tersisa</span>
                </div>
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-red btn-lg" id="submitBtn" style="width:100%;justify-content:center;font-size:17px;">
                🚀 Kirim Menfes Sekarang
            </button>

            <p class="form-hint text-center mt-8">
                Dengan mengirim, kamu setuju konten ini bebas dari ujaran kebencian.
            </p>
        </form>
    </div>

    <!-- Live Preview -->
    <div class="preview-section">
        <div class="preview-label">Preview Kartu Menfesmu</div>
        <div class="preview-card">
            <p class="prev-msg prev-placeholder" id="prevMsg">Pesan kamu akan muncul di sini...</p>
            <p class="prev-nick" id="prevNick">— Anonim</p>
        </div>
    </div>

    <!-- Back link -->
    <div class="text-center mt-24">
        <a href="index.php" class="btn btn-secondary">
            ← Kembali Lihat Semua Menfes
        </a>
    </div>

</main>

<!-- ════ FOOTER ════ -->
<footer class="site-footer">
    <p>MENFES · Ruang curhat anonim bebas rasa. Dibuat dengan <span>♥</span> dan sedikit keberanian.</p>
</footer>

<script src="script.js"></script>
</body>
</html>
