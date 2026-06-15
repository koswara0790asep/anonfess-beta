<?php
/**
 * MENFES APP - index.php
 * Halaman utama: tampil semua menfes
 */
require_once 'config.php';

// ── PAGINATION ──
$perPage  = 9;
$page     = max(1, (int)($_GET['page'] ?? 1));
$offset   = ($page - 1) * $perPage;

// Hitung total
$stmtCount = $pdo->query("SELECT COUNT(*) FROM menfes WHERE is_visible = 1");
$total     = (int)$stmtCount->fetchColumn();
$totalPage = (int)ceil($total / $perPage);
$page      = min($page, max(1, $totalPage));

// Ambil data
$stmt = $pdo->prepare(
    "SELECT id, nickname, message, created_at
     FROM menfes
     WHERE is_visible = 1
     ORDER BY created_at DESC
     LIMIT :limit OFFSET :offset"
);
$stmt->bindValue(':limit',  $perPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset,  PDO::PARAM_INT);
$stmt->execute();
$menfes = $stmt->fetchAll();

// Flash message dari session
$flash = '';
if (isset($_SESSION['flash'])) {
    $flash = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// Helper: format waktu relatif
function timeAgo($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)       return 'Baru saja';
    if ($diff < 3600)     return floor($diff / 60) . ' menit lalu';
    if ($diff < 86400)    return floor($diff / 3600) . ' jam lalu';
    if ($diff < 2592000)  return floor($diff / 86400) . ' hari lalu';
    return date('d M Y', strtotime($datetime));
}

// Warna accent card
$accents = ['#FFE000','#FF2D2D','#0057FF','#00C853','#FF3CAC','#FF6B00'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MENFES — Curhatan Anonim Kita</title>
    <meta name="description" content="Kirim pesan rahasia secara anonim. Tanpa nama, tanpa jejak.">
    <link rel="stylesheet" href="style.css">
    <!-- QRCode.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
</head>
<body>

<!-- ════ HEADER ════ -->
<header class="site-header">
    <div class="header-inner">
        <a href="index.php" class="logo">
            <span class="logo-dot"></span>
            MENFES
        </a>
        <span class="header-tagline">Anonim · Bebas · Jujur</span>
        <nav class="header-nav">
            <button class="btn btn-secondary" onclick="refreshPage(this)" title="Refresh">
                ↻ Refresh
            </button>
            <a href="create.php" class="btn btn-primary">✏ Kirim Menfes</a>
        </nav>
    </div>
</header>

<!-- ════ FLASH MESSAGE ════ -->
<?php if ($flash): ?>
<div class="flash success" id="flashMsg">
    <span class="flash-icon">🎉</span>
    <?= htmlspecialchars($flash) ?>
</div>
<?php endif; ?>

<!-- ════ HERO ════ -->
<section class="hero">
    <div class="hero-inner">
        <h1>
            Tempat <span>Curhat</span><br>
            Paling Anonim Se-Jagat
        </h1>
        <p>Sampaikan isi hatimu tanpa harus reveal identitas. Bebas bicara, bebas berasa.</p>
        <div>
            <a href="create.php" class="btn btn-lg" style="background:var(--yellow);color:var(--black);margin-right:10px;">
                ✏ Tulis Menfes
            </a>
            <button class="btn btn-lg" style="background:transparent;color:#fff;border-color:#fff;" onclick="openQR()">
                📲 Share QR
            </button>
        </div>
        <div class="hero-stats" style="margin-top:28px;">
            <div class="hero-stat">
                <strong><?= number_format($total) ?></strong>
                Total Menfes
            </div>
            <div class="hero-stat" style="background:var(--red);color:#fff;">
                <strong>100%</strong>
                Anonim
            </div>
            <div class="hero-stat">
                <strong>0</strong>
                Login Required
            </div>
        </div>
    </div>
</section>

<!-- ════ MAIN CONTENT ════ -->
<main class="main-container">

    <!-- Controls Bar -->
    <div class="controls-bar">
        <div class="controls-left">
            <span class="section-label">
                Semua Menfes
                <span class="count-badge"><?= $total ?></span>
            </span>
        </div>
        <div class="controls-right">
            <span style="font-size:13px;color:#888;font-weight:600;">
                Hal <?= $page ?> / <?= max(1,$totalPage) ?>
            </span>
            <button class="btn btn-secondary" onclick="copyCreateLink()" title="Salin link form">
                🔗 Share Link
            </button>
        </div>
    </div>

    <!-- Grid Cards -->
    <div class="menfes-grid" id="menfes-container">
        <p style="text-align:center; grid-column: 1/-1;">Memuat pesan...</p>
    </div>

    <!-- Pagination -->
    <?php if ($totalPage > 1): ?>
    <nav class="pagination" aria-label="Navigasi halaman">
        <a href="?page=<?= $page - 1 ?>" 
           class="page-link <?= $page <= 1 ? 'disabled' : '' ?>"
           aria-label="Sebelumnya">← Prev</a>

        <?php
        $startPage = max(1, $page - 2);
        $endPage   = min($totalPage, $page + 2);
        if ($startPage > 1): ?>
            <a href="?page=1" class="page-link">1</a>
            <?php if ($startPage > 2): ?><span class="page-link disabled">…</span><?php endif; ?>
        <?php endif; ?>

        <?php for ($p = $startPage; $p <= $endPage; $p++): ?>
            <a href="?page=<?= $p ?>" class="page-link <?= $p == $page ? 'active' : '' ?>">
                <?= $p ?>
            </a>
        <?php endfor; ?>

        <?php if ($endPage < $totalPage): ?>
            <?php if ($endPage < $totalPage - 1): ?><span class="page-link disabled">…</span><?php endif; ?>
            <a href="?page=<?= $totalPage ?>" class="page-link"><?= $totalPage ?></a>
        <?php endif; ?>

        <a href="?page=<?= $page + 1 ?>" 
           class="page-link <?= $page >= $totalPage ? 'disabled' : '' ?>"
           aria-label="Berikutnya">Next →</a>
    </nav>
    <?php endif; ?>

</main>

<!-- ════ FOOTER ════ -->
<footer class="site-footer">
    <p>MENFES · Ruang curhat anonim bebas rasa. Dibuat dengan <span>♥</span> dan sedikit keberanian.</p>
    <p style="margin-top:6px;font-size:11px;opacity:0.5;">Data dikelola admin via database. Konten tidak sesuai? Lapor ke admin.</p>
</footer>

<!-- ════ FLOATING ACTION BUTTONS ════ -->
<div class="fab-container">
    <!-- Scroll to top -->
    <button class="fab" id="fabTop" style="opacity:0;pointer-events:none;" title="Ke atas">↑</button>
    <!-- QR Code -->
    <button class="fab" onclick="openQR()" title="QR Code form">📲</button>
    <!-- Write -->
    <a href="create.php" class="fab fab-write" title="Tulis menfes">✏</a>
</div>

<!-- ════ QR CODE OVERLAY ════ -->
<div class="qr-overlay" id="qrOverlay" role="dialog" aria-modal="true" aria-label="QR Code">
    <div class="qr-box">
        <button class="qr-close" onclick="closeQR()" aria-label="Tutup">✕</button>
        <h3>📲 Scan & Kirim Menfes</h3>
        <p>Scan QR ini atau klik tombol di bawah untuk buka form menfes</p>
        <div id="qrCanvas" class="qr-canvas" style="width:220px;height:220px;margin:0 auto 16px;"></div>
        <p style="font-size:10px;color:#888;word-break:break-all;margin-bottom:16px;" id="qrURL"></p>
        <a href="create.php" class="btn btn-primary" style="width:100%;justify-content:center;">
            ✏ Buka Form Langsung
        </a>
        <button onclick="copyCreateLink();closeQR();" class="btn btn-secondary" style="width:100%;justify-content:center;margin-top:8px;">
            🔗 Salin Link
        </button>
    </div>
</div>

<script src="script.js"></script>
<script>
    // Fungsi untuk mengambil data dari get_menfes.php
    function fetchMenfes() {
        const container = document.getElementById('menfes-container');
        // Ambil parameter 'page' dari URL browser jika ada
        const urlParams = new URLSearchParams(window.location.search);
        const page = urlParams.get('page') || 1;

        fetch('get_menfes.php?page=' + page)
            .then(response => response.text())
            .then(html => {
                // Update isi container tanpa refresh halaman
                container.innerHTML = html;
            })
            .catch(err => console.warn('Gagal memuat data:', err));
    }

    // Jalankan setiap 5 detik
    setInterval(fetchMenfes, 5000);

    // Jalankan sekali saat halaman pertama kali dibuka
    document.addEventListener('DOMContentLoaded', fetchMenfes);
</script>
</body>
</html>
