<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Відмітка присутності</title>
    <style>
        :root { color-scheme: dark; --accent: #38bdf8; }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: radial-gradient(circle at top, #1f2937 0%, #111827 45%, #020617 100%);
            font-family: Inter, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #e5e7eb;
            padding: 20px;
        }
        .card {
            width: 100%;
            max-width: 520px;
            background: rgba(17, 24, 39, 0.85);
            border: 1px solid rgba(148, 163, 184, 0.2);
            border-radius: 16px;
            padding: 24px;
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.35);
        }
        h1 { margin: 0 0 8px; font-size: 24px; }
        .subtitle { margin: 0 0 20px; color: #94a3b8; font-size: 14px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; }
        input[type="text"] {
            width: 100%;
            background: #0f172a;
            border: 2px solid #334155;
            color: #f8fafc;
            border-radius: 10px;
            padding: 14px;
            outline: none;
            font-size: 16px;
            transition: border-color .2s ease;
        }
        input[type="text"]:focus { border-color: var(--accent); }
        input[type="text"].loading { opacity: .6; pointer-events: none; }
        .status {
            margin-top: 16px;
            min-height: 48px;
            border-radius: 10px;
            padding: 12px 14px;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
        }
        .status-success {
            background: rgba(34, 197, 94, 0.12);
            border: 1px solid rgba(34, 197, 94, 0.3);
            color: #86efac;
        }
        .status-error {
            background: rgba(248, 113, 113, 0.12);
            border: 1px solid rgba(248, 113, 113, 0.3);
            color: #fca5a5;
        }
        .status-waiting {
            background: rgba(56, 189, 248, 0.08);
            border: 1px solid rgba(56, 189, 248, 0.2);
            color: #7dd3fc;
        }
        .hint { margin-top: 12px; color: #64748b; font-size: 12px; text-align: center; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Відмітка присутності</h1>
        <p class="subtitle">Відскануйте код — система сама визначить прихід чи відхід.</p>

        <label for="token">Код / токен</label>
        <input
            id="token"
            type="text"
            placeholder="Очікування сканування..."
            autocomplete="off"
            autofocus
        >

        <div id="status" class="status status-waiting">Готово до сканування</div>
        <p class="hint">Перше сканування — прихід, наступне — відхід (і навпаки)</p>
    </div>

    <script>
        const tokenInput = document.getElementById('token');
        const statusBox = document.getElementById('status');

        let isSubmitting = false;
        let debounceTimer = null;

        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();

        const playTone = (frequency, duration, type = 'sine', volume = 0.25) => {
            const oscillator = audioCtx.createOscillator();
            const gain = audioCtx.createGain();
            oscillator.type = type;
            oscillator.frequency.value = frequency;
            gain.gain.value = volume;
            oscillator.connect(gain);
            gain.connect(audioCtx.destination);
            oscillator.start();
            oscillator.stop(audioCtx.currentTime + duration);
        };

        const playSuccess = async () => {
            if (audioCtx.state === 'suspended') await audioCtx.resume();
            playTone(523, 0.12);
            setTimeout(() => playTone(659, 0.15), 120);
            setTimeout(() => playTone(784, 0.2), 260);
        };

        const playError = async () => {
            if (audioCtx.state === 'suspended') await audioCtx.resume();
            playTone(180, 0.35, 'square', 0.2);
            setTimeout(() => playTone(140, 0.4, 'square', 0.2), 200);
        };

        const setStatus = (type, message) => {
            statusBox.className = `status status-${type}`;
            statusBox.textContent = message;
        };

        const resetForNextScan = () => {
            tokenInput.value = '';
            tokenInput.classList.remove('loading');
            setStatus('waiting', 'Готово до сканування');
            tokenInput.focus();
        };

        const submitAttendance = async () => {
            const token = tokenInput.value.trim();
            if (!token || isSubmitting) return;

            isSubmitting = true;
            tokenInput.classList.add('loading');
            setStatus('waiting', 'Відправка...');

            try {
                const response = await fetch('/api/attendance', {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Authorization': `Bearer ${token}`,
                    },
                });

                if (response.status === 401) {
                    await playError();
                    setStatus('error', 'Некоректний токен');
                    tokenInput.select();
                    return;
                }

                if (!response.ok) {
                    await playError();
                    setStatus('error', 'Помилка сервера');
                    return;
                }

                const data = await response.json();
                await playSuccess();
                setStatus('success', data.message ?? 'Успішно');

                setTimeout(resetForNextScan, 1500);
            } catch {
                await playError();
                setStatus('error', 'Немає зʼєднання');
            } finally {
                isSubmitting = false;
                tokenInput.classList.remove('loading');
            }
        };

        const scheduleSubmit = () => {
            clearTimeout(debounceTimer);
            debounceTimer = setTimeout(() => {
                if (tokenInput.value.trim().length >= 8) {
                    submitAttendance();
                }
            }, 350);
        };

        tokenInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') {
                event.preventDefault();
                clearTimeout(debounceTimer);
                submitAttendance();
            }
        });

        tokenInput.addEventListener('input', scheduleSubmit);

        document.addEventListener('click', () => {
            if (audioCtx.state === 'suspended') audioCtx.resume();
        }, { once: true });
    </script>
</body>
</html>
