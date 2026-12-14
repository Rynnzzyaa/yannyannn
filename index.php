<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sedang Dikunci 🔒</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <link rel="stylesheet" href="style.css?v=4.1">
</head>
<body>
    <!-- Ambient Background Lighting -->
    <div class="bg-glow bg-glow-1"></div>
    <div class="bg-glow bg-glow-2"></div>

    <!-- Full Lock Screen -->
    <div id="auth-gate" class="auth-gate-overlay">
        <div class="auth-gate-card glass-panel">
            <div class="auth-gate-icon">
                <i class="fa-solid fa-lock"></i>
            </div>
            <h2 class="auth-gate-title">Halaman Ini Sedang Dikunci 🔒</h2>
            <p class="auth-gate-desc">
                Ruang ini sementara ditutup dan sedang dirapikan ulang. Terima kasih sudah mampir ya! ✨
            </p>
        </div>
    </div>

    <script src="script.js?v=4.1"></script>
</body>
</html>
