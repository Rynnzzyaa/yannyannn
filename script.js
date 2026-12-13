/**
 * UNTUK NADA, DARI RIYAN - FAREWELL LETTER EDITION (v4.0)
 */

document.addEventListener('DOMContentLoaded', () => {
    // -------------------------------------------------------------------------
    // 0. VERIFICATION GATE (31 Oktober)
    // -------------------------------------------------------------------------
    const authGate = document.getElementById('auth-gate');
    const authGateForm = document.getElementById('auth-gate-form');
    const authAnswer = document.getElementById('auth-answer');
    const authError = document.getElementById('auth-error');

    if (authGate) {
        if (localStorage.getItem('yan_nada_verified_1031') === 'true') {
            authGate.classList.add('unlocked');
        }

        if (authGateForm && authAnswer) {
            authGateForm.addEventListener('submit', (e) => {
                e.preventDefault();
                const raw = authAnswer.value.trim().toLowerCase();
                const normalized = raw.replace(/\s+/g, ' ').replace(/[-/.]/g, ' ').trim();

                const validAnswers = [
                    '31 oktober',
                    '31 october',
                    '31 okt',
                    '31 oct',
                    '31 10',
                    '3110',
                    '10 31',
                ];

                const isMatch = validAnswers.includes(normalized) ||
                    (/^0?31\s+(oktober|october|okt|oct|10)$/.test(normalized));

                if (isMatch) {
                    localStorage.setItem('yan_nada_verified_1031', 'true');
                    authGate.classList.add('unlocked');
                    spawnParticles(12);
                } else {
                    if (authError) {
                        authError.textContent = 'Jawabannya belum tepat nih, Nad... Coba diingat lagi tanggal lahir Riyan ya.';
                        authError.classList.remove('hidden');
                    }
                    authAnswer.focus();
                }
            });
        }
    }

    // -------------------------------------------------------------------------
    // 1. RAIN AMBIENCE SYNTH (Web Audio API - No external mp3 needed)
    // -------------------------------------------------------------------------
    const btnAmbient = document.getElementById('btn-ambient-sound');
    let audioCtx = null;
    let rainSource = null;
    let rainGain = null;
    let isSoundPlaying = false;

    function toggleRainAmbience() {
        if (!isSoundPlaying) {
            try {
                const AudioContext = window.AudioContext || window.webkitAudioContext;
                if (!audioCtx) audioCtx = new AudioContext();
                if (audioCtx.state === 'suspended') audioCtx.resume();

                const bufferSize = 2 * audioCtx.sampleRate;
                const noiseBuffer = audioCtx.createBuffer(1, bufferSize, audioCtx.sampleRate);
                const output = noiseBuffer.getChannelData(0);
                let b0 = 0, b1 = 0, b2 = 0, b3 = 0, b4 = 0, b5 = 0, b6 = 0;

                for (let i = 0; i < bufferSize; i++) {
                    const white = Math.random() * 2 - 1;
                    b0 = 0.99886 * b0 + white * 0.0555179;
                    b1 = 0.99332 * b1 + white * 0.0750759;
                    b2 = 0.96900 * b2 + white * 0.1538520;
                    b3 = 0.86650 * b3 + white * 0.3104856;
                    b4 = 0.55000 * b4 + white * 0.5329522;
                    b5 = -0.7616 * b5 - white * 0.0168980;
                    output[i] = (b0 + b1 + b2 + b3 + b4 + b5 + b6 + white * 0.5362) * 0.03;
                    b6 = white * 0.115926;
                }

                rainSource = audioCtx.createBufferSource();
                rainSource.buffer = noiseBuffer;
                rainSource.loop = true;

                const filter = audioCtx.createBiquadFilter();
                filter.type = 'lowpass';
                filter.frequency.value = 650;

                rainGain = audioCtx.createGain();
                rainGain.gain.setValueAtTime(0.01, audioCtx.currentTime);
                rainGain.gain.exponentialRampToValueAtTime(0.35, audioCtx.currentTime + 1.5);

                rainSource.connect(filter);
                filter.connect(rainGain);
                rainGain.connect(audioCtx.destination);

                rainSource.start();
                isSoundPlaying = true;
                if (btnAmbient) {
                    btnAmbient.classList.add('active');
                    btnAmbient.innerHTML = '<i class="fa-solid fa-volume-high"></i>';
                }
            } catch (e) {
                console.warn('AudioContext unavailable:', e);
            }
        } else {
            if (rainGain && audioCtx) {
                rainGain.gain.exponentialRampToValueAtTime(0.001, audioCtx.currentTime + 0.5);
                setTimeout(() => {
                    if (rainSource) rainSource.stop();
                    isSoundPlaying = false;
                }, 500);
            }
            if (btnAmbient) {
                btnAmbient.classList.remove('active');
                btnAmbient.innerHTML = '<i class="fa-solid fa-cloud-rain"></i>';
            }
        }
    }

    if (btnAmbient) {
        btnAmbient.addEventListener('click', toggleRainAmbience);
    }

    // -------------------------------------------------------------------------
    // 2. FLOATING PARTICLES & WISH BUTTON
    // -------------------------------------------------------------------------
    const particleContainer = document.getElementById('heart-particles');
    const symbols = ['🕊️', '🤍', '✨', '🌙'];

    function spawnParticles(count = 8) {
        if (!particleContainer) return;
        for (let i = 0; i < count; i++) {
            setTimeout(() => {
                const el = document.createElement('span');
                el.className = 'floating-heart-particle';
                el.textContent = symbols[Math.floor(Math.random() * symbols.length)];
                el.style.left = `${Math.random() * 92 + 4}%`;
                el.style.bottom = '-20px';
                el.style.fontSize = `${14 + Math.random() * 14}px`;
                particleContainer.appendChild(el);
                setTimeout(() => el.remove(), 4600);
            }, i * 140);
        }
    }

    const btnWish = document.getElementById('btn-send-wish');
    if (btnWish) {
        btnWish.addEventListener('click', () => {
            spawnParticles(14);
            btnWish.innerHTML = '<i class="fa-solid fa-check"></i><span>Semoga Kamu Selalu Bahagia 🤍</span>';
        });
    }

    const polaroidToggle = document.getElementById('polaroid-toggle');
    if (polaroidToggle) {
        polaroidToggle.addEventListener('click', () => spawnParticles(6));
    }
});
