/**
 * MENFES APP - script.js
 * Neo-Brutalism Interactive Features
 */

/* ════════════════════════════════════════
   QR CODE GENERATOR (Pure JS, no API)
   Uses qrcode.js from CDN
   ════════════════════════════════════════ */

let qrRendered = false;

function openQR() {
    const overlay = document.getElementById('qrOverlay');
    if (!overlay) return;
    overlay.classList.add('open');
    document.body.style.overflow = 'hidden';

    if (!qrRendered) {
        renderQR();
        qrRendered = true;
    }
}

function closeQR() {
    const overlay = document.getElementById('qrOverlay');
    if (!overlay) return;
    overlay.classList.remove('open');
    document.body.style.overflow = '';
}

function renderQR() {
    const canvas = document.getElementById('qrCanvas');
    if (!canvas) return;

    // Tentukan URL target
    const base = window.location.href.split('/').slice(0,-1).join('/');
    const targetURL = base + '/create.php';

    // Gunakan QRCode.js library
    if (typeof QRCode !== 'undefined') {
        canvas.innerHTML = '';
        new QRCode(canvas, {
            text: targetURL,
            width: 220,
            height: 220,
            colorDark: '#0a0a0a',
            colorLight: '#FFE000',
            correctLevel: QRCode.CorrectLevel.M
        });
    } else {
        // Fallback: tampilkan URL
        canvas.innerHTML = `<div style="padding:20px;font-size:11px;word-break:break-all;border:3px solid #000;background:#fff;">${targetURL}</div>`;
    }

    // Tampilkan URL di bawah QR
    const urlDisplay = document.getElementById('qrURL');
    if (urlDisplay) urlDisplay.textContent = targetURL;
}

// Tutup overlay saat klik di luar box
document.addEventListener('DOMContentLoaded', function() {
    const overlay = document.getElementById('qrOverlay');
    if (overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) closeQR();
        });
    }
});

// Tutup saat tekan Escape
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeQR();
});


/* ════════════════════════════════════════
   FLASH MESSAGE AUTO-DISMISS
   ════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', function() {
    const flash = document.querySelector('.flash');
    if (flash) {
        setTimeout(function() {
            flash.style.transition = 'opacity 0.4s, transform 0.4s';
            flash.style.opacity = '0';
            flash.style.transform = 'translateX(-50%) translateY(-10px)';
            setTimeout(function() { flash.remove(); }, 400);
        }, 3500);
    }
});


/* ════════════════════════════════════════
   CHARACTER COUNTER (create.php)
   ════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('message');
    const charCount = document.getElementById('charCount');
    const charBar = document.getElementById('charBar');
    const maxLen = 300;

    if (!textarea || !charCount || !charBar) return;

    function updateCounter() {
        const len = textarea.value.length;
        const remaining = maxLen - len;
        const pct = Math.min((len / maxLen) * 100, 100);

        // Update text
        charCount.textContent = remaining + ' karakter tersisa';

        // Update bar width
        charBar.style.width = pct + '%';

        // Color states
        charCount.className = 'char-count';
        charBar.className = 'char-bar';

        if (len > maxLen * 0.85) {
            charCount.classList.add('limit');
            charBar.classList.add('limit');
        } else if (len > maxLen * 0.65) {
            charCount.classList.add('warn');
            charBar.classList.add('warn');
        }

        // Hard limit
        if (len > maxLen) {
            textarea.value = textarea.value.substring(0, maxLen);
            charCount.textContent = '0 karakter tersisa';
        }
    }

    textarea.addEventListener('input', updateCounter);
    updateCounter(); // init
});


/* ════════════════════════════════════════
   LIVE PREVIEW (create.php)
   ════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', function() {
    const textarea = document.getElementById('message');
    const nickname = document.getElementById('nickname');
    const prevMsg  = document.getElementById('prevMsg');
    const prevNick = document.getElementById('prevNick');

    if (!textarea || !prevMsg) return;

    function updatePreview() {
        const msg  = textarea.value.trim();
        const nick = nickname ? nickname.value.trim() : '';

        if (msg) {
            prevMsg.textContent = msg;
            prevMsg.classList.remove('prev-placeholder');
        } else {
            prevMsg.textContent = 'Pesan kamu akan muncul di sini...';
            prevMsg.classList.add('prev-placeholder');
        }

        if (prevNick) {
            prevNick.textContent = '— ' + (nick || 'Anonim');
        }
    }

    textarea.addEventListener('input', updatePreview);
    if (nickname) nickname.addEventListener('input', updatePreview);
    updatePreview(); // init
});


/* ════════════════════════════════════════
   FORM SUBMIT WITH LOADING STATE
   ════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', function() {
    const form   = document.getElementById('menfesForm');
    const btn    = document.getElementById('submitBtn');
    const msgEl  = document.getElementById('message');

    if (!form || !btn) return;

    form.addEventListener('submit', function(e) {
        // Client-side validation
        const msg = msgEl ? msgEl.value.trim() : '';

        // Clear previous errors
        document.querySelectorAll('.field-error').forEach(el => el.remove());
        document.querySelectorAll('.error-field').forEach(el => el.classList.remove('error-field'));

        if (!msg) {
            e.preventDefault();
            if (msgEl) {
                msgEl.classList.add('error-field');
                const errEl = document.createElement('p');
                errEl.className = 'field-error';
                errEl.innerHTML = '⚠ Pesan tidak boleh kosong!';
                msgEl.parentNode.insertBefore(errEl, msgEl.nextSibling);
                msgEl.focus();
            }
            return;
        }

        // Loading state
        btn.classList.add('loading');
        btn.disabled = true;
        btn.textContent = 'Mengirim...';
    });
});


/* ════════════════════════════════════════
   SCROLL TO TOP
   ════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', function() {
    const fab = document.getElementById('fabTop');
    if (!fab) return;

    window.addEventListener('scroll', function() {
        fab.style.opacity = window.scrollY > 300 ? '1' : '0';
        fab.style.pointerEvents = window.scrollY > 300 ? 'auto' : 'none';
    });

    fab.addEventListener('click', function() {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
});


/* ════════════════════════════════════════
   REFRESH BUTTON ANIMATION
   ════════════════════════════════════════ */

function refreshPage(btn) {
    if (btn) {
        btn.style.transform = 'rotate(360deg)';
        btn.style.transition = 'transform 0.6s ease';
        setTimeout(function() { window.location.reload(); }, 300);
    } else {
        window.location.reload();
    }
}


/* ════════════════════════════════════════
   CARD ENTRANCE ANIMATIONS
   ════════════════════════════════════════ */

document.addEventListener('DOMContentLoaded', function() {
    const cards = document.querySelectorAll('.menfes-card');
    if (!cards.length) return;

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry, i) {
            if (entry.isIntersecting) {
                const delay = (Array.from(cards).indexOf(entry.target) % 6) * 60;
                setTimeout(function() {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }, delay);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    cards.forEach(function(card) {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity 0.35s ease, transform 0.35s ease, box-shadow 0.15s ease';
        observer.observe(card);
    });
});


/* ════════════════════════════════════════
   COPY LINK UTILITY
   ════════════════════════════════════════ */

function copyCreateLink() {
    const base = window.location.href.split('/').slice(0, -1).join('/');
    const url = base + '/create.php';

    navigator.clipboard.writeText(url).then(function() {
        showToast('✓ Link tersalin!', 'success');
    }).catch(function() {
        showToast('Salin manual: ' + url, 'error');
    });
}

function showToast(msg, type) {
    const toast = document.createElement('div');
    toast.className = 'flash ' + (type || 'success');
    toast.innerHTML = '<span class="flash-icon">' + (type === 'success' ? '✓' : '⚠') + '</span>' + msg;
    document.body.appendChild(toast);
    setTimeout(function() {
        toast.style.transition = 'opacity 0.3s';
        toast.style.opacity = '0';
        setTimeout(function() { toast.remove(); }, 300);
    }, 2500);
}
