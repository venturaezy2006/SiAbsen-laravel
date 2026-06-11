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
    <div><div class="font-extrabold">SiAbsen Kiosk</div><div class="text-xs text-slate-500">Terlambat bila scan &gt; {{ config('siabsen.toleransi_terlambat') }} menit setelah jam mulai</div></div>
    <a href="{{ route('dashboard') }}" class="text-sm text-blue-300">Dashboard</a>
</header>
<main class="mx-auto flex max-w-xl flex-col items-center p-6">
    <div id="reader" class="w-full overflow-hidden rounded-xl bg-white"></div>
    <div id="result" class="mt-5 hidden w-full rounded-xl p-4 text-center font-semibold"></div>
</main>
<script>
const result = document.getElementById('result');
let busy = false;
function show(ok, text) {
    result.className = 'mt-5 w-full rounded-xl p-4 text-center font-semibold ' + (ok ? 'bg-emerald-500 text-white' : 'bg-rose-500 text-white');
    result.textContent = text;
}
function onScanSuccess(decodedText) {
    if (busy) return;
    busy = true;
    show(true, 'Memproses ' + decodedText + '...');
    fetch('{{ route('scan.process') }}', {
        method: 'POST',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content},
        body: JSON.stringify({nis: decodedText})
    }).then(r => r.json().then(j => ({ok: r.ok, body: j}))).then(({ok, body}) => {
        show(ok && body.success, body.success ? `${body.nama} (${body.kelas}) • ${body.mapel} • ${body.status.toUpperCase()} • ${body.jam}` : (body.message || 'Gagal mencatat absensi'));
        setTimeout(() => busy = false, 2500);
    }).catch(() => {
        show(false, 'Gagal menghubungi server');
        setTimeout(() => busy = false, 2500);
    });
}
new Html5QrcodeScanner('reader', { fps: 10, qrbox: { width: 250, height: 250 } }, false).render(onScanSuccess);
</script>
</body>
</html>
