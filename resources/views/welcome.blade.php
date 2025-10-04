{{-- Halaman ini sekarang untuk dashboard absensi --}}
<!DOCTYPE html>
<html lang="id">
<head>
    {{-- Bagian <head> sama persis seperti sebelumnya, tidak perlu diubah --}}
    <meta charset="UTF-8"> <meta name="viewport" content="width=device-width, initial-scale=1.0"> <title>Absensi Seru!</title> <link rel="preconnect" href="https://fonts.googleapis.com"> <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin> <link href="https://fonts.googleapis.com/css2?family=Gochi+Hand&display=swap" rel="stylesheet"> <style> :root { --bg-color: #fef9e7; --main-color: #2c3e50; --accent-color: #3498db; --button-color: #e67e22; --logout-color: #e74c3c; --shadow-color: #000000; --success-color: #2ecc71; --error-color: #e74c3c; } body { font-family: 'Gochi Hand', cursive; background-color: var(--bg-color); color: var(--main-color); display: flex; justify-content: center; align-items: center; min-height: 100vh; padding: 2rem; font-size: 1.2rem; } .container { width: 100%; max-width: 500px; text-align: center; } .card { background-color: #ffffff; padding: 2.5rem; border-radius: 15px; border: 3px solid var(--main-color); box-shadow: 8px 8px 0px var(--shadow-color); margin-bottom: 2rem; transition: all 0.2s ease; position: relative; } .card h1 { font-size: 3rem; margin-top: 0; margin-bottom: 0.5rem; color: var(--accent-color); } #jam { font-size: 1.5rem; background-color: var(--bg-color); padding: 0.2rem 0.8rem; border-radius: 8px; display: inline-block; border: 2px dashed var(--main-color); } form { margin-top: 1.5rem; } button { font-family: 'Gochi Hand', cursive; font-size: 1.5rem; background-color: var(--button-color); color: white; padding: 1rem 2rem; border-radius: 12px; border: 3px solid var(--main-color); box-shadow: 5px 5px 0px var(--shadow-color); cursor: pointer; transition: all 0.1s ease-in-out; } button:hover { transform: translateY(-3px) translateX(-3px); box-shadow: 8px 8px 0px var(--shadow-color); } button:active { transform: translateY(2px) translateX(2px); box-shadow: 3px 3px 0px var(--shadow-color); } .logout-button { background-color: var(--logout-color); font-size: 1rem; padding: 0.5rem 1rem; position: absolute; top: 1rem; right: 1rem; } .riwayat-card { background: #fff; padding: 1.5rem; border-radius: 15px; border: 3px solid var(--main-color); } table { width: 100%; border-collapse: collapse; margin-top: 1rem; } th, td { padding: 0.8rem; text-align: left; border-bottom: 2px dashed var(--main-color); } th { color: var(--accent-color); } tbody tr:last-child td { border-bottom: none; } .message { margin-top: 1.5rem; padding: 1rem; border-radius: 10px; font-size: 1.2rem; border: 3px solid var(--main-color); } .message.success { background-color: #d1f7e0; color: var(--success-color); border-color: var(--success-color); } .message.error { background-color: #fadbd8; color: var(--error-color); border-color: var(--error-color); } </style>
</head>
<body>
    <main class="container">
        <div class="card">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-button">Keluar</button>
            </form>

            <h1>Halo, {{ Auth::guard('student')->user()->nama }}!</h1>
            <p>Waktu saat ini: <strong id="jam"></strong></p>

            @if (session('success')) <div class="message success">{{ session('success') }}</div> @endif
            @if (session('error')) <div class="message error">{{ session('error') }}</div> @endif

            @if ($sedangAktif)
                <p style="margin-top: 1.5rem;">Kamu sudah masuk jam <strong>{{ $sedangAktif->waktu_masuk }}</strong>. Semangat!</p>
                <form action="{{ route('checkout') }}" method="POST">
                    @csrf
                    <button type="submit">Pamit Pulang</button>
                </form>
            @else
                <form action="{{ route('checkin') }}" method="POST" style="margin-top:2rem;">
                    @csrf
                    <button type="submit">Hadir!</button>
                </form>
            @endif
        </div>

        <div class="riwayat-card">
             <h2>Riwayat Absensimu</h2>
             <table>
                <thead><tr><th>Tanggal</th><th>Masuk</th><th>Pulang</th></tr></thead>
                <tbody>
                    @forelse ($riwayatAbsensi as $absensi)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($absensi->tanggal)->isoFormat('dddd, D MMM') }}</td>
                        <td>{{ \Carbon\Carbon::parse($absensi->waktu_masuk)->format('H:i') }}</td>
                        <td>{{ $absensi->waktu_pulang ? \Carbon\Carbon::parse($absensi->waktu_pulang)->format('H:i') : '🚀' }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="3" style="text-align: center;">Belum ada riwayat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </main>
    <script> function updateClock() { const jamElement = document.getElementById('jam'); if (jamElement) { const now = new Date(); jamElement.textContent = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit'}); } } setInterval(updateClock, 1000); updateClock(); </script>
</body>
</html>