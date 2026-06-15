<?php
// config.php - Konfigurasi Database
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'menfes_db');
define('SITE_URL', 'http://localhost/anonfess');

// Koneksi menggunakan PDO
try {
    $pdo = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die(json_encode(['error' => 'Koneksi database gagal: ' . $e->getMessage()]));
}

// Filter kata kasar (basic)
$badWords = [
    'anjing', 'babi', 'bangsat', 'kontol', 'memek', 'ngentot', 'tolol',
    'bodoh', 'idiot', 'goblok', 'bajingan', 'kampret', 'keparat', 'sialan',
    'fuck', 'shit', 'bastard', 'ass', 'damn', 'crap', 'perek', 'lonte', 'jalang',
    'bego', 'ewe', 'puki', 'pantek', 'itil', 'jablay', 'bencong', 'maho', 'setan',
    'iblis', 'asu', 'lontne', 'lante', 'peler', 'pler'
];

function filterBadWords($text, $badWords) {
    // Mapping leetspeak
    $leetMap = [
        'a' => '[a4@]',
        'i' => '[i1!]',
        'e' => '[e3]',
        'o' => '[o0]',
        's' => '[s5$]',
        't' => '[t7]',
        'b' => '[b8]',
        'u' => '[uv]'
    ];

    foreach ($badWords as $word) {

        $pattern = '';

        // Bangun regex fleksibel
        foreach (str_split($word) as $char) {
            if (isset($leetMap[$char])) {
                $pattern .= $leetMap[$char] . '+';
            } else {
                $pattern .= preg_quote($char, '/') . '+';
            }
        }

        // Final regex
        $regex = '/' . $pattern . '/i';

        // Replace langsung di text asli
        $text = preg_replace_callback($regex, function ($matches) {
            return str_repeat('*', strlen($matches[0]));
        }, $text);
    }

    return $text;
}

function sanitizeInput($input) {
    return htmlspecialchars(strip_tags(trim($input)), ENT_QUOTES, 'UTF-8');
}

// Cek spam: max 3 pesan per 10 menit per session
session_start();
function checkSpamLimit() {
    $now = time();
    if (!isset($_SESSION['submissions'])) {
        $_SESSION['submissions'] = [];
    }
    // Bersihkan yang lebih dari 10 menit
    $_SESSION['submissions'] = array_filter($_SESSION['submissions'], function($time) use ($now) {
        return ($now - $time) < 600;
    });
    return count($_SESSION['submissions']) < 3;
}

function recordSubmission() {
    $_SESSION['submissions'][] = time();
}
?>
