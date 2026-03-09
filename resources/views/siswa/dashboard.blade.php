<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Aspirasi Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-hover: #4338ca;
            --bg-light: #f8fafc;
            --text-dark: #1e293b;
            --text-muted: #64748b;
            --border: #e2e8f0;
            --white: #ffffff;
            --danger: #ef4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
            display: flex;
            flex-direction: column;
            height: 100vh;
            overflow: hidden;
        }

        /* Navbar */
        .navbar {
            background-color: var(--white);
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            z-index: 100;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--primary);
            font-size: 1.25rem;
            letter-spacing: -0.025em;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .btn-logout {
            background: #fff5f5;
            border: 1px solid #feb2b2;
            color: var(--danger);
            padding: 5px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Main Layout */
        .main-wrapper {
            display: flex;
            flex: 1;
            overflow: hidden;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            background-color: var(--white);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            padding: 1.5rem 1rem;
        }

        .sidebar-menu {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 0.5rem;
        }

        .nav-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 12px 15px;
            border: none;
            background: none;
            border-radius: 8px;
            color: var(--text-muted);
            font-weight: 600;
            cursor: pointer;
            text-align: left;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .nav-btn:hover {
            background-color: #f1f5f9;
            color: var(--text-dark);
        }

        .nav-btn.active {
            background-color: var(--primary);
            color: var(--white);
        }

        /* Content Area */
        .content-area {
            flex: 1;
            padding: 1.5rem;
            overflow-y: auto;
        }

        .tab-content {
            display: none;
            max-width: 1100px;
            margin: 0 auto;
            animation: fadeIn 0.3s ease;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        /* Card & Filter */
        .card {
            background: var(--white);
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--border);
            margin-bottom: 1.5rem;
        }

        .card h3 {
            margin-bottom: 1.25rem;
            font-size: 1.1rem;
        }

        /* Filter Form */
        .filter-form {
            background: #f8fafc;
            padding: 15px;
            border-radius: 10px;
            border: 1px solid var(--border);
            margin-bottom: 20px;
        }

        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            align-items: flex-end;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .filter-group label {
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--text-muted);
            text-transform: uppercase;
        }

        .filter-input {
            padding: 8px 10px;
            border: 1px solid var(--border);
            border-radius: 6px;
            font-size: 0.85rem;
            width: 100%;
        }

        .btn-filter {
            background: var(--primary);
            color: white;
            border: none;
            padding: 9px 15px;
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.85rem;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-filter:hover {
            background: var(--primary-hover);
        }

        /* Table UI */
        .table-responsive {
            width: 100%;
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table th {
            background: #f8fafc;
            text-align: left;
            padding: 12px;
            font-size: 0.8rem;
            color: var(--text-muted);
            border-bottom: 2px solid var(--border);
        }

        .table td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            font-size: 0.9rem;
        }

        .status-pill {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-pill.dalam-antrean {
            background: #fef3c7;
            color: #92400e;
        }

        .status-pill.menunggu {
            background: #ffea96;
            color: #d35e1b;
        }

        .status-pill.proses {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-pill.selesai {
            background: #dcfce7;
            color: #166534;
        }

        .btn-detail {
            background: var(--primary);
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.8rem;
        }

        /* Form Controls */
        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 5px;
            font-size: 0.85rem;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-family: inherit;
            font-size: 0.9rem;
        }

        .status-pill.dalam_antrean {
            background: #fef3c7;
            color: #92400e;
        }

        .status-pill.menunggu {
            background: #ffea96;
            color: #d35e1b;
        }

        .status-pill.proses {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-pill.selesai {
            background: #dcfce7;
            color: #166534;
        }

        .status-pill.ditolak {
            background: #fcdcdc;
            color: #973232;
        }

        .btn-submit {
            width: 100%;
            background: var(--primary);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }

        .modal-content {
            background: white;
            position: absolute;
            width: 90%;
            max-width: 500px;
            border-radius: 12px;
            overflow: hidden;
        }

        .modal-header {
            padding: 15px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
        }

        .modal-body {
            padding: 20px;
        }
    </style>
</head>

<body>

    <nav class="navbar">
        <div class="navbar-brand">AspirasiSiswa</div>
        <form class="navbar-user" method="POST" action="{{ route('siswa.logout') }}">
            @csrf
            <span style="font-size: 0.85rem;">Halo, <strong>{{ Auth::guard('siswa')->user()->nis }}</strong></span>
            <button class="btn-logout" type="submit">Logout</button>
        </form>
    </nav>

    <div class="main-wrapper">
        <aside class="sidebar">
            <div class="sidebar-menu">
                <button class="nav-btn active" onclick="openTab(event, 'riwayat')">
                    <span>📋</span> Daftar Aspirasi
                </button>
                <button class="nav-btn" onclick="openTab(event, 'form')">
                    <span>✍️</span> Tambah Aspirasi
                </button>
            </div>
        </aside>

        <main class="content-area">
            <div id="riwayat" class="tab-content active">
                @livewire('search')
            </div>

            <div id="form" class="tab-content">
                <div class="card">
                    <h3>Buat Aspirasi Baru</h3>
                    @livewire('berikan-aspirasi')
                </div>
            </div>
        </main>
    </div>

    <script>
        function openTab(evt, tabName) {
            let i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
                tabcontent[i].classList.remove("active");
            }
            tablinks = document.getElementsByClassName("nav-btn");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].classList.remove("active");
            }
            document.getElementById(tabName).style.display = "block";
            document.getElementById(tabName).classList.add("active");
            evt.currentTarget.classList.add("active");
        }
    </script>

    @livewireScripts

</body>

</html>
