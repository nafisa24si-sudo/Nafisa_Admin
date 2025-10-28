<!DOCTYPE html>
<html>
<head>
    <title>Berhasil Login</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #e3f2fd;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .welcome-box {
            background: white;
            padding: 40px 50px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            text-align: center;
            max-width: 400px;
        }
        h1 {
            color: #1976D2;
        }
        p {
            color: #555;
        }
        form button {
            margin-top: 20px;
            background: #D32F2F;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
        }
        form button:hover {
            background: #B71C1C;
        }
    </style>
</head>
<body>
    <div class="welcome-box">
        <h1>Selamat Datang 🎉</h1>
        <p>Halo, <strong>{{ $username ?? session('username') }}</strong>! Anda berhasil login ke sistem Profil Desa.</p>

        <form action="{{ route('auth.logout') }}" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </div>
</body>
</html>
