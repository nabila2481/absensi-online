{{-- resources/views/auth/login.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Siswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Gochi+Hand&display=swap" rel="stylesheet">
    <style>
    :root {
        --bg-color: #fef9e7;
        --main-color: #2c3e50;
        --accent-color: #3498db;
        --button-color: #e67e22;
        --shadow-color: #000000;
        --error-color: #e74c3c;
    }

    body {
        font-family: 'Gochi Hand', cursive;
        background-color: var(--bg-color);
        color: var(--main-color);
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        padding: 2rem;
        font-size: 1.2rem;
    }

    .container {
        width: 100%;
        max-width: 400px;
        text-align: center;
    }

    .card {
        background-color: #ffffff;
        padding: 2.5rem;
        border-radius: 15px;
        border: 3px solid var(--main-color);
        box-shadow: 8px 8px 0px var(--shadow-color);
        
        /* --- PERBAIKAN UTAMA DI SINI --- */
        display: flex;
        flex-direction: column;
        align-items: center; /* Membuat semua item di dalamnya center secara horizontal */
    }

    .card h1 {
        font-size: 2.5rem;
        margin-top: 0;
        margin-bottom: 0;
        color: var(--accent-color);
    }
    .card p {
        margin-bottom: 1.5rem;
    }

    form {
        width: 100%; /* Membuat form mengisi lebar card */
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    input[type="text"],
    input[type="password"] {
        font-family: 'Gochi Hand', cursive;
        font-size: 1.2rem;
        padding: 1rem;
        width: 100%;
        border-radius: 10px;
        border: 3px solid var(--main-color);
        margin-bottom: 1rem;
        text-align: center;
        box-sizing: border-box; /* Mencegah padding 'merusak' lebar */
    }

    button {
        font-family: 'Gochi Hand', cursive;
        font-size: 1.5rem;
        background-color: var(--button-color);
        color: white;
        padding: 1rem 2rem;
        border-radius: 12px;
        border: 3px solid var(--main-color);
        box-shadow: 5px 5px 0px var(--shadow-color);
        cursor: pointer;
        transition: all 0.1s ease-in-out;
        width: 100%;
        box-sizing: border-box;
    }

    button:hover {
        transform: translateY(-3px) translateX(-3px);
        box-shadow: 8px 8px 0px var(--shadow-color);
    }

    button:active {
        transform: translateY(2px) translateX(2px);
        box-shadow: 3px 3px 0px var(--shadow-color);
    }

    .error-message {
        width: 100%;
        margin-top: 1rem;
        padding: 1rem;
        border-radius: 10px;
        font-size: 1.1rem;
        background-color: #fadbd8;
        color: var(--error-color);
        border: 3px solid var(--error-color);
        box-sizing: border-box;
        order: 3; /* Memastikan pesan error selalu di bawah input */
    }

    button {
        order: 4; /* Tombol di paling bawah */
    }

</style>
</head>
<body>
    <main class="container">
        <div class="card">
            <h1>Login Siswa</h1>
            <p>Silakan masuk untuk absen</p>

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <input type="text" id="nis" name="nis" placeholder="Masukkan NIS" value="{{ old('nis') }}" required>
                <input type="password" id="password" name="password" placeholder="Masukkan Password" required>

                @error('nis')
                <div class="error-message">
                    {{ $message }}
                </div>
                @enderror

                <button type="submit" style="margin-top: 1rem;">Masuk!</button>
            </form>
        </div>
    </main>
</body>
</html>