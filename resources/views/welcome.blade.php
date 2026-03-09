<body>
    <h1>Welcome</h1>

    @if (Auth::guard('admin')->check() || Auth::guard('siswa')->check())
        <a href="{{ route('login') }}">Kembali ke dashboard</a>
    @else
        <a href="{{ route('login') }}">login</a>
    @endif
</body>