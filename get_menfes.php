<?php
require_once 'config.php';

// Ambil parameter page untuk tetap mendukung pagination jika perlu
$perPage  = 9;
$page     = max(1, (int)($_GET['page'] ?? 1));
$offset   = ($page - 1) * $perPage;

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

function timeAgo($datetime) {
    $diff = time() - strtotime($datetime);
    if ($diff < 60)       return 'Baru saja';
    if ($diff < 3600)     return floor($diff / 60) . ' menit lalu';
    if ($diff < 86400)    return floor($diff / 3600) . ' jam lalu';
    if ($diff < 2592000)  return floor($diff / 86400) . ' hari lalu';
    return date('d M Y', strtotime($datetime));
}

if (empty($menfes)): ?>
    <div class="empty-state">
        <span class="empty-icon">🫙</span>
        <h2>Belum Ada Menfes!</h2>
        <p>Jadilah yang pertama berbagi curhat anonim.</p>
        <a href="create.php" class="btn btn-primary btn-lg">✏ Tulis Sekarang</a>
    </div>
<?php else: ?>
    <?php foreach ($menfes as $i => $row): 
        $nick = $row['nickname'] ? htmlspecialchars($row['nickname']) : 'Anonim';
        $msg  = htmlspecialchars($row['message']);
        $num  = str_pad($offset + $i + 1, 3, '0', STR_PAD_LEFT);
    ?>
    <article class="menfes-card">
        <div class="card-num">#<?= $num ?></div>
        <p class="card-message"><?= nl2br($msg) ?></p>
        <div class="card-footer">
            <span class="card-nickname">👤 <?= $nick ?></span>
            <span class="card-time">🕐 <?= timeAgo($row['created_at']) ?></span>
        </div>
    </article>
    <?php endforeach; ?>
<?php endif; ?>