<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Login - Sistem Aspirasi</title>
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            background-color: #f8fafc;
            height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 20px;
        }

        /* Container Pesan Error di luar wrapper agar tidak merusak layout transisi */
        .alert-container {
            width: 100%;
            max-width: 800px;
            padding: 0 20px;
        }

        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 10px;
            font-size: 0.9rem;
        }

        .alert-danger {
            background-color: #fee2e2;
            color: #b91c1c;
            border: 1px solid #fecaca;
        }

        .login-wrapper{
            border: 2px solid blueviolet;
            background-color: white;
            display: flex;
            border-radius: 1rem;
            width: 800px; /* Ukuran tetap agar transisi stabil */
            height: 450px;
            overflow: hidden;
            position: relative;
            box-shadow: 0 0 20px -5px blueviolet;
        }
        
        input[type="text"], input[type="password"] {
            border: 1px solid #ddd;
            padding: 12px 20px;
            border-radius: 2rem;
            width: 100%;
            outline: none;
        }

        input:focus {
            border-color: blueviolet;
        }
        
        .login-form-container{
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .inner-form {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 1.5rem;
            width: 100%;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            align-self: flex-start;
            margin-left: 15px;
            cursor: pointer;
        }

        button.btn-submit{
            border: 1px solid black;
            padding: 10px;
            border-radius: 2rem;
            background-color: transparent;
            width: 80%;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.2s ease;
        }

        button.btn-submit:hover{
            background-color: black;
            color: white;
        }

        .transisi{
            background-color: blueviolet;
            position: absolute;
            width: 50%; /* Setengah dari wrapper */
            height: 100%;
            z-index: 10;
            display: flex;
            flex-direction: row;
            justify-content: center;
            align-items: center;
            color: white;
            transition: all 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            text-align: center;
        }

        .pemisah {
            padding: 2.5rem;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            position: absolute;
            width: 100%;
            transition: opacity 0.4s ease;
        }

        .pemisah button{
            border: 1px solid white;
            padding: 10px 20px;
            border-radius: 2rem;
            color: white;
            background: transparent;
            cursor: pointer;
            font-weight: bold;
        }

        .pemisah button:hover{
            color: blueviolet;
            background-color: white;
        }

        /* Logika Geser */
        .transisi-ke-kanan {
            transform: translateX(100%);
            border-radius: 0 1rem 1rem 0;
        }

        .transisi-ke-kiri {
            transform: translateX(0%);
            border-radius: 1rem 0 0 1rem;
        }

        .hidden-content {
            opacity: 0;
            pointer-events: none;
        }
    </style>
</head>
<body>

    <div class="alert-container">
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        @if (session()->has('logintidakvalid'))
            <div class="alert alert-danger">
                {{ session('logintidakvalid') }}
            </div>
        @endif
    </div>

    <div class="login-wrapper">

        <div class="login-form-container">
            <form action="{{ route('siswa.login') }}" method="POST" class="inner-form">
                @csrf
                <h2>Login Siswa</h2>
                <input type="text" placeholder="NISN" name="nis" value="{{ old('nis') }}" required>
                <input type="password" placeholder="Password" name="password" required>
                
                <label class="remember-me">
                    <input type="checkbox" name="remember"> Ingat Saya
                </label>

                <button type="submit" class="btn-submit">Login</button>
            </form>
        </div>

        <div class="login-form-container">
            <form action="{{ route('admin.login') }}" method="POST" class="inner-form">
                @csrf
                <h2>Login Admin</h2>
                <input type="text" placeholder="Username" name="username" value="{{ old('username') }}" required>
                <input type="password" name="password" placeholder="Password" required>
                
                <label class="remember-me">
                    <input type="checkbox" name="remember"> Ingat Saya
                </label>

                <button type="submit" class="btn-submit">Login Admin</button>
            </form>
        </div>

        <div class="transisi transisi-ke-kanan" id="kotakOverlay">
            
            <div class="sebagai-admin pemisah" id="kontenAdmin">
                <h2>Bukan Siswa?</h2>
                <p>Silahkan masuk ke panel admin untuk mengelola aspirasi.</p>
                <button onclick="pindahKeKiri()">Login sebagai Admin</button>
            </div>

            <div class="sebagai-siswa pemisah hidden-content" id="kontenSiswa">
                <h2>Halo Siswa!</h2>
                <p>Ingin menyampaikan keluhan? Masuk ke akun siswa Anda.</p>
                <button onclick="pindahKeKanan()">Login sebagai Siswa</button>
            </div>            
        </div>

    </div>

    <script>
        const overlay = document.getElementById('kotakOverlay');
        const kontenAdmin = document.getElementById('kontenAdmin');
        const kontenSiswa = document.getElementById('kontenSiswa');

        function pindahKeKiri() {
            overlay.classList.remove('transisi-ke-kanan');
            overlay.classList.add('transisi-ke-kiri');
            
            // Tukar konten teks di dalam overlay
            kontenAdmin.classList.add('hidden-content');
            kontenSiswa.classList.remove('hidden-content');
        }

        function pindahKeKanan() {
            overlay.classList.remove('transisi-ke-kiri');
            overlay.classList.add('transisi-ke-kanan');

            // Tukar konten teks di dalam overlay
            kontenSiswa.classList.add('hidden-content');
            kontenAdmin.classList.remove('hidden-content');
        }
    </script>
</body>
</html>