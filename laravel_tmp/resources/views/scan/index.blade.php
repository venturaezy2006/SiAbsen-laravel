<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Scan Kiosk - SiAbsen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
</head>
<body class="min-h-screen bg-slate-950 text-white">
<header class="flex items-center justify-between border-b border-slate-800 px-6 py-4">
    <div>
        <div class="font-extrabold">SiAbsen Kiosk</div>
        <div class="text-xs text-slate-500">Terlambat bila scan &gt; {{ config('siabsen.toleransi_terlambat') }} menit setelah jam mulai</div>
    </div>
    <a href="{{ route('dashboard') }}" class="text-sm text-blue-300">Dashboard</a>
</header>
<main class="mx-auto flex max-w-xl flex-col items-center p-6">
    <div class="w-full rounded-2xl border border-slate-800 bg-slate-900 p-4 shadow-2xl">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <div class="text-sm font-semibold text-white">Kamera scan absensi</div>
                <div id="status" class="text-xs text-slate-400">Klik tombol mulai untuk membuka kamera.</div>
            </div>
            <div class="flex gap-2">
                <button id="startBtn" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-500">Mulai Kamera</button>
                <button id="stopBtn" class="hidden rounded-lg bg-slate-700 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-600">Hentikan</button>
            </div>
        </div>
        <div id="reader" class="mt-4 w-full overflow-hidden rounded-xl bg-white"></div>
    </div>
    <div id="result" class="mt-5 hidden w-full rounded-xl p-4 text-center font-semibold"></div>
</main>
<script>
const result = document.getElementById('result');
const statusEl = document.getElementById('status');
const startBtn = document.getElementById('startBtn');
const stopBtn = document.getElementById('stopBtn');

let busy = false;
let scanner = null;
let cameraActive = false;

function show(ok, text, foto) {
    result.className = 'mt-5 w-full rounded-xl p-4 text-center font-semibold ' + (ok ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white');
    result.classList.remove('hidden');

    if (foto) {
        const img = document.createElement('img');
        img.src = foto;
        img.className = 'mx-auto mb-3 h-20 w-20 rounded-full object-cover ring-2 ring-white';
        result.replaceChildren(img, document.createTextNode(text));
        return;
    }

    result.textContent = text;
}

function setStatus(text, tone = 'text-slate-400') {
    statusEl.className = 'text-xs ' + tone;
    statusEl.textContent = text;
}

function parsePayload(decodedText) {
    return decodedText.trim();
}

function onScanSuccess(decodedText) {
    if (busy) return;

    const nis = parsePayload(decodedText);
    if (!nis) {
        show(false, 'QR tidak valid.');
        return;
    }

    busy = true;
    show(true, 'Memproses ' + nis + '...');

    fetch('{{ route('scan.process') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ nis }),
    })
        .then(r => r.json().then(j => ({ ok: r.ok, body: j })))
        .then(({ ok, body }) => {
            show(
                ok && body.success,
                body.success
                    ? `${body.nama} (${body.kelas}) | ${body.mapel} | ${body.status.toUpperCase()} | ${body.jam}`
                    : (body.message || 'Gagal mencatat absensi'),
                body.success ? body.foto : null
            );
            setTimeout(() => busy = false, 2500);
        })
        .catch(() => {
            show(false, 'Gagal menghubungi server');
            setTimeout(() => busy = false, 2500);
        });
}

async function startScanner() {
    if (cameraActive) return;

    if (!window.isSecureContext && location.hostname !== 'localhost' && location.hostname !== '127.0.0.1') {
        setStatus('Kamera butuh HTTPS atau localhost.', 'text-amber-400');
        show(false, 'Kamera tidak bisa dibuka pada koneksi yang tidak aman.');
        return;
    }

    if (typeof Html5Qrcode === 'undefined') {
        setStatus('Library scanner gagal dimuat.', 'text-amber-400');
        show(false, 'Script scanner tidak tersedia. Periksa koneksi internet/CDN.');
        return;
    }

    scanner = new Html5Qrcode('reader');

    try {
        setStatus('Meminta izin kamera...', 'text-blue-300');
        await scanner.start(
            { facingMode: 'environment' },
            {
                fps: 10,
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.0,
            },
            onScanSuccess,
            () => {},
        );

        cameraActive = true;
        startBtn.classList.add('hidden');
        stopBtn.classList.remove('hidden');
        setStatus('Kamera aktif. Arahkan QR ke kotak pemindaian.', 'text-emerald-300');
    } catch (error) {
        console.error(error);
        setStatus('Izin kamera ditolak atau perangkat kamera tidak tersedia.', 'text-amber-400');
        show(false, 'Kamera gagal dibuka. Pastikan izin kamera di browser sudah diaktifkan.');

        if (scanner) {
            try {
                await scanner.clear();
            } catch (e) {
                console.error(e);
            }
            scanner = null;
        }
    }
}

async function stopScanner() {
    if (!scanner || !cameraActive) return;

    try {
        await scanner.stop();
        await scanner.clear();
    } catch (error) {
        console.error(error);
    }

    scanner = null;
    cameraActive = false;
    startBtn.classList.remove('hidden');
    stopBtn.classList.add('hidden');
    setStatus('Kamera dihentikan.', 'text-slate-400');
}

startBtn.addEventListener('click', startScanner);
stopBtn.addEventListener('click', stopScanner);
</script>
</body>
</html>
