<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SiAbsen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-slate-100">
<main class="min-h-screen grid md:grid-cols-2">
    <section class="hidden md:flex flex-col justify-between bg-slate-950 p-12 text-white">
        <div>
            <div class="text-2xl font-extrabold">SiAbsen</div>
            <div class="text-sm text-slate-400">{{ config('siabsen.nama_sekolah') }}</div>
        </div>
        <div>
            <h1 class="text-5xl font-extrabold leading-tight">Absensi QR dan SPP dalam satu sistem.</h1>
            <p class="mt-5 max-w-lg text-slate-400">Kelola siswa, kelas, scan kehadiran, laporan, dan tagihan bulanan dari dashboard Laravel.</p>
        </div>
        <div class="text-xs text-slate-500">Laravel + MySQL</div>
    </section>
    <section class="flex items-center justify-center p-6">
        <div class="w-full max-w-md rounded-xl bg-white p-7 shadow-sm border border-slate-200">
            <h2 class="text-2xl font-bold">Masuk</h2>
            <p class="mt-1 text-sm text-slate-500">Pilih portal yang sesuai dengan akun Anda.</p>
            @if (session('status'))
                <div class="mt-4 rounded-lg bg-emerald-50 p-3 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="mt-4 rounded-lg bg-rose-50 p-3 text-sm text-rose-700">{{ $errors->first() }}</div>
            @endif

            <div class="mt-6 grid grid-cols-2 gap-2 rounded-lg bg-slate-100 p-1 text-sm font-semibold">
                <button type="button" class="tab rounded-md bg-white px-3 py-2" data-target="staff">Guru/Admin</button>
                <button type="button" class="tab rounded-md px-3 py-2" data-target="student">Siswa</button>
            </div>

            <form id="staff" class="portal mt-5 space-y-4" method="POST" action="{{ route('login.staff') }}">
                @csrf
                <input name="email" type="email" value="{{ old('email') }}" placeholder="admin@siabsen.sch.id" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                <input name="password" type="password" placeholder="Password" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                <button class="w-full rounded-lg bg-blue-600 px-4 py-2.5 font-bold text-white">Masuk Staff</button>
                <p class="text-xs text-slate-400">Demo: admin@siabsen.sch.id / admin123</p>
            </form>

            <form id="student" class="portal mt-5 hidden space-y-4" method="POST" action="{{ route('login.siswa') }}">
                @csrf
                <input name="nis" type="text" value="{{ old('nis') }}" placeholder="NIS, contoh 2024001" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                <input name="tanggal_lahir" type="date" class="w-full rounded-lg border border-slate-300 px-3 py-2" required>
                <button class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 font-bold text-white">Masuk Siswa</button>
                <p class="text-xs text-slate-400">Demo: 2024001 / 2008-04-15</p>
            </form>
        </div>
    </section>
</main>
<script>
document.querySelectorAll('.tab').forEach((btn) => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.tab').forEach((b) => b.classList.remove('bg-white'));
        document.querySelectorAll('.portal').forEach((form) => form.classList.add('hidden'));
        btn.classList.add('bg-white');
        document.getElementById(btn.dataset.target === 'staff' ? 'staff' : 'student').classList.remove('hidden');
    });
});
</script>
</body>
</html>
