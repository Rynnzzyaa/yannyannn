<?php
session_start();
$config = json_decode(file_get_contents(__DIR__ . '/hermes_config.json'), true) ?: [
    'yan_name' => 'Riyan',
    'nada_name' => 'Nada',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Untuk <?= htmlspecialchars($config['nada_name']) ?>, Dari Riyan 🕊️</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="style.css?v=4.0">
</head>
<body>
    <!-- Verification Gate (Birthday Check) -->
    <div id="auth-gate" class="auth-gate-overlay">
        <div class="auth-gate-card glass-panel">
            <div class="auth-gate-icon">
                <i class="fa-solid fa-envelope-open-text"></i>
            </div>
            <h2 class="auth-gate-title">Sebentar ya, <?= htmlspecialchars($config['nada_name']) ?>... 🕊️</h2>
            <p class="auth-gate-desc">Ada pesan terakhir yang cuma ditujukan buat kamu. Jawab pertanyaan singkat ini dulu ya:</p>
            <div class="auth-question-box">
                <span>Tanggal &amp; bulan berapa <strong>Riyan</strong> lahir? 🎂</span>
            </div>
            <form id="auth-gate-form" class="auth-gate-form">
                <input type="text" id="auth-answer" class="auth-input" placeholder="Ketik jawaban, misal: 12 Mei" autocomplete="off" required>
                <div id="auth-error" class="auth-error hidden"></div>
                <button type="submit" class="auth-btn">
                    <span>Buka Pesan Ini</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Ambient Background Lighting -->
    <div class="bg-glow bg-glow-1"></div>
    <div class="bg-glow bg-glow-2"></div>
    <div class="bg-glow bg-glow-3"></div>
    <div id="heart-particles"></div>

    <div class="app-container letter-layout">
        <!-- Top Status Bar -->
        <header class="status-bar">
            <div class="status-pill">
                <span class="live-dot live-dot-soft"></span>
                <span>Pesan Terakhir: <strong>Untuk <?= htmlspecialchars($config['nada_name']) ?></strong> 🕊️</span>
            </div>

            <div class="header-actions">
                <button id="btn-ambient-sound" class="btn-icon" title="Suasana Hujan Tenang">
                    <i class="fa-solid fa-cloud-rain"></i>
                </button>
                <div class="receiver-pill">
                    Dari: <strong>Riyan</strong>
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <section class="hero-sanctuary letter-hero">
            <div class="sanctuary-badge">
                <i class="fa-solid fa-feather-pointed"></i> SEBELUM KITA BENAR-BENAR BERJALAN SENDIRI
            </div>
            <h1 class="sanctuary-title letter-headline">Hai Nad, Tolong Baca Ini Sebentar Ya... 🤍</h1>
            <p class="sanctuary-desc">
                Ada beberapa hal yang nggak sempat tersampaikan secara utuh, dan mungkin lewat halaman ini kamu bisa baca semuanya dengan tenang.
            </p>
        </section>

        <!-- Main Farewell & Love Letter Card -->
        <main class="letter-card glass-panel">
            <div class="letter-top-meta">
                <span><i class="fa-regular fa-heart"></i> Untuk: <?= htmlspecialchars($config['nada_name']) ?></span>
                <span>Dari hati yang paling tulus</span>
            </div>

            <article class="letter-body">
                <p class="letter-salutation">Hai Nad,</p>

                <p class="letter-para">
                    Saat kamu buka halaman ini, mungkin kamu udah nggak bisa ngomong apa pun ke Riyan lagi. Mungkin pesan kamu udah nggak masuk, mungkin kita udah sama-sama sepakat buat berhenti, atau mungkin jarak yang sekarang ada di antara kita udah terlalu jauh buat disambung kayak dulu lagi.
                </p>

                <p class="letter-para">
                    Jujur, nggak pernah gampang buat nulis kalimat ini. Ruang ini dulunya kubuat karena aku pengen kamu selalu punya tempat pulang kalau lagi capek, pengen kamu nggak pernah ngerasa sendirian di hari-hari beratmu. Sekarang semuanya memang udah berubah, tapi semua cerita, tawa, recehnya obrolan kita, sampai hal-hal kecil yang pernah kita lewati bareng—nggak ada satu pun yang pernah kulupain.
                </p>

                <p class="letter-para">
                    Maaf ya, kalau selama ini aku masih banyak kurangnya. Maaf kalau ada sikap, ucapan, atau ego aku yang tanpa sadar pernah bikin kamu capek, kecewa, atau terluka. Aku nggak pernah berniat bikin hari-harimu terasa berat. Terima kasih banyak sudah pernah hadir, sudah pernah sabar, dan sudah pernah jadi alasan aku tersenyum sejauh ini.
                </p>

                <blockquote class="letter-confession">
                    <i class="fa-solid fa-quote-left"></i>
                    <p>
                        “Dan kalau kamu tanya apa yang sebenarnya masih ada di hati aku sampai detik ini—jujur, Nad... <strong>aku masih sayang banget sama kamu</strong>. Perasaan itu nggak pernah hilang dalam semalam cuma karena status kita berakhir. Bahkan kalau nanti aku harus belajar terbiasa tanpa kabarmu, di sudut paling tenang dalam doa-doaku, aku masih sayang sama kamu dan masih selalu pengen kamu baik-baik aja.”
                    </p>
                </blockquote>

                <p class="letter-para">
                    Sekarang jalan kita mungkin memang harus berbeda, dan aku harus belajar ikhlas ngebiarin kamu melangkah maju tanpa aku di sampingmu lagi. Jangan lupa jaga kesehatan ya, Nad. Jangan sering telat makan, jangan terlalu keras sama diri sendiri kalau lagi capek atau overthinking, dan tetap jadi Nada yang hangat dan hebat seperti yang selalu aku kenal.
                </p>

                <p class="letter-para">
                    Kalau suatu saat kamu rindu masa-masa kita dulu, atau ngerasa dunia lagi nggak ramah sama kamu—ingat baik-baik kalau pernah ada seseorang bernama Riyan yang tulus banget sayang sama kamu, bangga ngelihat kamu bertahan sampai hari ini, dan nggak pernah sekalipun menyesal pernah mengenal kamu.
                </p>

                <p class="letter-para">
                    Terima kasih untuk semuanya ya, Nad. Selamat melanjutkan perjalananmu. Bahagia selalu di sana. 🕊️
                </p>
            </article>

            <div class="letter-footer-sign">
                <div class="letter-sign-text">
                    <span>Dengan rasa sayang yang nggak pernah bohong,</span>
                    <h3>Riyan 🤍</h3>
                </div>
                <button id="btn-send-wish" class="btn-wish" type="button">
                    <i class="fa-solid fa-heart"></i>
                    <span>Kirim Doa Baik</span>
                </button>
            </div>
        </main>

        <!-- Nostalgic Polaroid Section -->
        <section class="letter-memory-section">
            <div class="corner-card glass-panel polaroid-card-box letter-polaroid">
                <div class="washi-tape">🕊️ Kenangan</div>
                <div class="polaroid-img-wrapper" id="polaroid-toggle" title="Ketuk untuk kenangan">
                    <img src="images/yan-3.jpg" alt="Foto Riyan" id="yan-photo" class="polaroid-photo">
                    <span class="photo-index" id="photo-index">🤍</span>
                </div>
                <div class="polaroid-caption">
                    <p id="polaroid-quote">"Terima kasih pernah jadi bagian terindah di hidupku."</p>
                    <small>Take care always, Nad.</small>
                </div>
            </div>
        </section>

        <!-- Footer -->
        <footer class="app-footer">
            <p>Ditulis dengan tulus oleh <strong>Riyan</strong> untuk <strong><?= htmlspecialchars($config['nada_name']) ?></strong>.</p>
            <p class="copyright">&copy; 2026 — Terima kasih untuk setiap kenangan yang pernah ada.</p>
        </footer>
    </div>

    <!-- Scripts -->
    <script src="script.js?v=4.0"></script>
</body>
</html>
