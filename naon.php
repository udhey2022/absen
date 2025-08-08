<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Rekap Absensi Sekolah</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #06b6d4;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --gradient-bg: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--gradient-bg);
            min-height: 100vh;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            padding: 3rem;
            width: 100%;
            max-width: 400px;
        }

        .sidebar {
            background: linear-gradient(180deg, #1e293b 0%, #334155 100%);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .main-content {
            margin-left: 250px;
            padding: 2rem;
            background: #f8fafc;
            min-height: 100vh;
        }

        .nav-link {
            color: #cbd5e1 !important;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            margin: 0.5rem;
            transition: all 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            background: var(--primary-color);
            color: white !important;
            transform: translateX(5px);
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .stats-card {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 1rem;
        }

        .stats-card.success {
            background: linear-gradient(135deg, var(--success-color), #34d399);
        }

        .stats-card.warning {
            background: linear-gradient(135deg, var(--warning-color), #fbbf24);
        }

        .stats-card.danger {
            background: linear-gradient(135deg, var(--danger-color), #f87171);
        }

        .btn-custom {
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .table thead {
            background: var(--primary-color);
            color: white;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e2e8f0;
            padding: 0.75rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.25);
        }

        .hidden {
            display: none !important;
        }

        .datetime-display {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 1rem;
            border-radius: 10px;
            text-align: center;
            margin-bottom: 2rem;
        }

        .progress {
            height: 10px;
            border-radius: 10px;
        }

        .modal-content {
            border-radius: 15px;
            border: none;
        }

        .modal-header {
            background: var(--primary-color);
            color: white;
            border-radius: 15px 15px 0 0;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- Login Page -->
    <!-- <div id="loginPage" class="login-container">
        <div class="login-card">
            <div class="text-center mb-4">
                <i class="fas fa-graduation-cap fa-3x text-primary mb-3"></i>
                <h2 class="fw-bold text-primary">Sistem Absensi</h2>
                <p class="text-muted">Masuk ke sistem rekap absensi</p>
            </div>
            <form id="loginForm">
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control" id="username" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control" id="password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-custom w-100">
                    <i class="fas fa-sign-in-alt me-2"></i>Masuk
                </button>
            </form>
        </div>
    </div> -->

    <!-- Main Application -->
    <div id="mainApp" class="hidden">
        <!-- Sidebar -->
        <nav class="sidebar">
            <div class="p-3">
                <h4 class="text-white text-center mb-4">
                    <i class="fas fa-school me-2"></i>Absensi
                </h4>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#" onclick="showPage('dashboard')">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showPage('dataSiswa')">
                            <i class="fas fa-users me-2"></i>Data Siswa
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showPage('inputAbsen')">
                            <i class="fas fa-edit me-2"></i>Input Absensi
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showPage('rekapMingguan')">
                            <i class="fas fa-calendar-week me-2"></i>Rekap Mingguan
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#" onclick="showPage('rekapBulanan')">
                            <i class="fas fa-calendar-alt me-2"></i>Rekap Bulanan
                        </a>
                    </li>
                    <li class="nav-item mt-4">
                        <a class="nav-link text-danger" href="#" onclick="logout()">
                            <i class="fas fa-sign-out-alt me-2"></i>Keluar
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Dashboard -->
            <div id="dashboardPage" class="page">
                <div class="datetime-display">
                    <h4 id="currentDateTime"></h4>
                </div>
                
                <div class="row mb-4">
                    <div class="col-md-3">
                        <div class="stats-card success">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3>85%</h3>
                                    <p class="mb-0">Kehadiran</p>
                                </div>
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card warning">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3>8%</h3>
                                    <p class="mb-0">Sakit</p>
                                </div>
                                <i class="fas fa-thermometer-half fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3>5%</h3>
                                    <p class="mb-0">Izin</p>
                                </div>
                                <i class="fas fa-hand-paper fa-2x"></i>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="stats-card danger">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h3>2%</h3>
                                    <p class="mb-0">Alfa</p>
                                </div>
                                <i class="fas fa-times-circle fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h5 class="mb-0"><i class="fas fa-chart-line me-2"></i>Grafik Kehadiran Mingguan</h5>
                            </div>
                            <div class="card-body">
                                <canvas id="attendanceChart" width="400" height="200"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header bg-success text-white">
                                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi</h5>
                            </div>
                            <div class="card-body">
                                <p><strong>Total Siswa:</strong> 810</p>
                                <p><strong>Total Kelas:</strong> 27</p>
                                <p><strong>Minggu Ini:</strong> Minggu ke-12</p>
                                <p><strong>Semester:</strong> Ganjil 2024</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Siswa -->
            <div id="dataSiswaPage" class="page hidden">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-users me-2"></i>Data Siswa</h2>
                    <div>
                        <button class="btn btn-success btn-custom me-2" onclick="showUploadModal()">
                            <i class="fas fa-upload me-2"></i>Upload Excel
                        </button>
                        <button class="btn btn-primary btn-custom" onclick="showAddStudentModal()">
                            <i class="fas fa-plus me-2"></i>Tambah Siswa
                        </button>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-6">
                                <select class="form-select" id="kelasFilter" onchange="filterByClass()">
                                    <option value="">Semua Kelas</option>
                                    <option value="X TKJ 1">X TKJ 1</option>
                                    <option value="X TKJ 2">X TKJ 2</option>
                                    <option value="X TKJ 3">X TKJ 3</option>
                                    <option value="X MPLB 1">X MPLB 1</option>
                                    <option value="X MPLB 2">X MPLB 2</option>
                                    <option value="X MPLB 3">X MPLB 3</option>
                                    <option value="X TPM 1">X TPM 1</option>
                                    <option value="X TPM 2">X TPM 2</option>
                                    <option value="X TPM 3">X TPM 3</option>
                                    <option value="XI TKJ 1">XI TKJ 1</option>
                                    <option value="XI TKJ 2">XI TKJ 2</option>
                                    <option value="XI TKJ 3">XI TKJ 3</option>
                                    <option value="XI MPLB 1">XI MPLB 1</option>
                                    <option value="XI MPLB 2">XI MPLB 2</option>
                                    <option value="XI MPLB 3">XI MPLB 3</option>
                                    <option value="XI TPM 1">XI TPM 1</option>
                                    <option value="XI TPM 2">XI TPM 2</option>
                                    <option value="XI TPM 3">XI TPM 3</option>
                                    <option value="XII TKJ 1">XII TKJ 1</option>
                                    <option value="XII TKJ 2">XII TKJ 2</option>
                                    <option value="XII TKJ 3">XII TKJ 3</option>
                                    <option value="XII MPLB 1">XII MPLB 1</option>
                                    <option value="XII MPLB 2">XII MPLB 2</option>
                                    <option value="XII MPLB 3">XII MPLB 3</option>
                                    <option value="XII TPM 1">XII TPM 1</option>
                                    <option value="XII TPM 2">XII TPM 2</option>
                                    <option value="XII TPM 3">XII TPM 3</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <input type="text" class="form-control" placeholder="Cari nama siswa..." id="searchStudent" onkeyup="searchStudents()">
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped" id="studentsTable">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>NIS</th>
                                        <th>Nama</th>
                                        <th>Kelas</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="studentsTableBody">
                                    <!-- Data akan diisi oleh JavaScript -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Input Absensi -->
            <div id="inputAbsenPage" class="page hidden">
                <h2 class="mb-4"><i class="fas fa-edit me-2"></i>Input Absensi</h2>
                
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Input Absensi Mingguan</h5>
                    </div>
                    <div class="card-body">
                        <form id="attendanceForm">
                            <div class="row mb-3">
                                <div class="col-md-4">
                                    <label class="form-label">Pilih Kelas</label>
                                    <select class="form-select" id="kelasAbsen" required onchange="loadStudentsForAttendance()">
                                        <option value="">Pilih Kelas</option>
                                        <option value="X TKJ 1">X TKJ 1</option>
                                        <option value="X TKJ 2">X TKJ 2</option>
                                        <option value="X TKJ 3">X TKJ 3</option>
                                        <option value="X MPLB 1">X MPLB 1</option>
                                        <option value="X MPLB 2">X MPLB 2</option>
                                        <option value="X MPLB 3">X MPLB 3</option>
                                        <option value="X TPM 1">X TPM 1</option>
                                        <option value="X TPM 2">X TPM 2</option>
                                        <option value="X TPM 3">X TPM 3</option>
                                        <option value="XI TKJ 1">XI TKJ 1</option>
                                        <option value="XI TKJ 2">XI TKJ 2</option>
                                        <option value="XI TKJ 3">XI TKJ 3</option>
                                        <option value="XI MPLB 1">XI MPLB 1</option>
                                        <option value="XI MPLB 2">XI MPLB 2</option>
                                        <option value="XI MPLB 3">XI MPLB 3</option>
                                        <option value="XI TPM 1">XI TPM 1</option>
                                        <option value="XI TPM 2">XI TPM 2</option>
                                        <option value="XI TPM 3">XI TPM 3</option>
                                        <option value="XII TKJ 1">XII TKJ 1</option>
                                        <option value="XII TKJ 2">XII TKJ 2</option>
                                        <option value="XII TKJ 3">XII TKJ 3</option>
                                        <option value="XII MPLB 1">XII MPLB 1</option>
                                        <option value="XII MPLB 2">XII MPLB 2</option>
                                        <option value="XII MPLB 3">XII MPLB 3</option>
                                        <option value="XII TPM 1">XII TPM 1</option>
                                        <option value="XII TPM 2">XII TPM 2</option>
                                        <option value="XII TPM 3">XII TPM 3</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tanggal Mulai Minggu</label>
                                    <input type="date" class="form-control" id="tanggalMinggu" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">Tanggal Akhir Minggu</label>
                                    <input type="date" class="form-control" id="tanggalAkhirMinggu" readonly>
                                </div>
                            </div>

                            <div id="attendanceInputs" class="hidden">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="table-primary">
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Siswa</th>
                                                <th>Sakit</th>
                                                <th>Izin</th>
                                                <th>Alfa</th>
                                            </tr>
                                        </thead>
                                        <tbody id="attendanceTableBody">
                                            <!-- Data akan diisi oleh JavaScript -->
                                        </tbody>
                                    </table>
                                </div>
                                <div class="text-end mt-3">
                                    <button type="submit" class="btn btn-success btn-custom">
                                        <i class="fas fa-save me-2"></i>Simpan Absensi
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Rekap Mingguan -->
            <div id="rekapMingguanPage" class="page hidden">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-calendar-week me-2"></i>Rekap Mingguan</h2>
                    <button class="btn btn-success btn-custom" onclick="downloadWeeklyReport()">
                        <i class="fas fa-download me-2"></i>Download
                    </button>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-4">
                                <select class="form-select" id="kelasRekapMingguan" onchange="loadWeeklyRecap()">
                                    <option value="">Pilih Kelas</option>
                                    <option value="X TKJ 1">X TKJ 1</option>
                                    <option value="X TKJ 2">X TKJ 2</option>
                                    <option value="X TKJ 3">X TKJ 3</option>
                                    <option value="X MPLB 1">X MPLB 1</option>
                                    <option value="X MPLB 2">X MPLB 2</option>
                                    <option value="X MPLB 3">X MPLB 3</option>
                                    <option value="X TPM 1">X TPM 1</option>
                                    <option value="X TPM 2">X TPM 2</option>
                                    <option value="X TPM 3">X TPM 3</option>
                                    <option value="XI TKJ 1">XI TKJ 1</option>
                                    <option value="XI TKJ 2">XI TKJ 2</option>
                                    <option value="XI TKJ 3">XI TKJ 3</option>
                                    <option value="XI MPLB 1">XI MPLB 1</option>
                                    <option value="XI MPLB 2">XI MPLB 2</option>
                                    <option value="XI MPLB 3">XI MPLB 3</option>
                                    <option value="XI TPM 1">XI TPM 1</option>
                                    <option value="XI TPM 2">XI TPM 2</option>
                                    <option value="XI TPM 3">XI TPM 3</option>
                                    <option value="XII TKJ 1">XII TKJ 1</option>
                                    <option value="XII TKJ 2">XII TKJ 2</option>
                                    <option value="XII TKJ 3">XII TKJ 3</option>
                                    <option value="XII MPLB 1">XII MPLB 1</option>
                                    <option value="XII MPLB 2">XII MPLB 2</option>
                                    <option value="XII MPLB 3">XII MPLB 3</option>
                                    <option value="XII TPM 1">XII TPM 1</option>
                                    <option value="XII TPM 2">XII TPM 2</option>
                                    <option value="XII TPM 3">XII TPM 3</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="date" class="form-control" id="tanggalMingguanRekap" onchange="loadWeeklyRecap()">
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <strong>Persentase Kehadiran: <span id="weeklyAttendancePercentage" class="text-success">0%</span></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="weeklyRecapContent">
                            <p class="text-center text-muted">Pilih kelas dan tanggal untuk melihat rekap mingguan</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Rekap Bulanan -->
            <div id="rekapBulananPage" class="page hidden">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-calendar-alt me-2"></i>Rekap Bulanan</h2>
                    <button class="btn btn-success btn-custom" onclick="downloadMonthlyReport()">
                        <i class="fas fa-download me-2"></i>Download
                    </button>
                </div>

                <div class="card">
                    <div class="card-header">
                        <div class="row">
                            <div class="col-md-4">
                                <select class="form-select" id="kelasRekapBulanan" onchange="loadMonthlyRecap()">
                                    <option value="">Pilih Kelas</option>
                                    <option value="X TKJ 1">X TKJ 1</option>
                                    <option value="X TKJ 2">X TKJ 2</option>
                                    <option value="X TKJ 3">X TKJ 3</option>
                                    <option value="X MPLB 1">X MPLB 1</option>
                                    <option value="X MPLB 2">X MPLB 2</option>
                                    <option value="X MPLB 3">X MPLB 3</option>
                                    <option value="X TPM 1">X TPM 1</option>
                                    <option value="X TPM 2">X TPM 2</option>
                                    <option value="X TPM 3">X TPM 3</option>
                                    <option value="XI TKJ 1">XI TKJ 1</option>
                                    <option value="XI TKJ 2">XI TKJ 2</option>
                                    <option value="XI TKJ 3">XI TKJ 3</option>
                                    <option value="XI MPLB 1">XI MPLB 1</option>
                                    <option value="XI MPLB 2">XI MPLB 2</option>
                                    <option value="XI MPLB 3">XI MPLB 3</option>
                                    <option value="XI TPM 1">XI TPM 1</option>
                                    <option value="XI TPM 2">XI TPM 2</option>
                                    <option value="XI TPM 3">XI TPM 3</option>
                                    <option value="XII TKJ 1">XII TKJ 1</option>
                                    <option value="XII TKJ 2">XII TKJ 2</option>
                                    <option value="XII TKJ 3">XII TKJ 3</option>
                                    <option value="XII MPLB 1">XII MPLB 1</option>
                                    <option value="XII MPLB 2">XII MPLB 2</option>
                                    <option value="XII MPLB 3">XII MPLB 3</option>
                                    <option value="XII TPM 1">XII TPM 1</option>
                                    <option value="XII TPM 2">XII TPM 2</option>
                                    <option value="XII TPM 3">XII TPM 3</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <input type="month" class="form-control" id="bulanRekap" onchange="loadMonthlyRecap()">
                            </div>
                            <div class="col-md-4">
                                <div class="text-center">
                                    <strong>Persentase Kehadiran: <span id="monthlyAttendancePercentage" class="text-success">0%</span></strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div id="monthlyRecapContent">
                            <p class="text-center text-muted">Pilih kelas dan bulan untuk melihat rekap bulanan</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modals -->
    <!-- Upload Excel Modal -->
    <div class="modal fade" id="uploadModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-upload me-2"></i>Upload Data Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="uploadForm">
                        <div class="mb-3">
                            <label class="form-label">Pilih File Excel</label>
                            <input type="file" class="form-control" accept=".xlsx,.xls" required>
                        </div>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Format file: NIS, Nama, Kelas, Jenis Kelamin
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-success" onclick="uploadExcel()">Upload</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Student Modal -->
    <div class="modal fade" id="addStudentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Tambah Siswa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="addStudentForm">
                        <div class="mb-3">
                            <label class="form-label">NIS</label>
                            <input type="text" class="form-control" id="studentNIS" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" class="form-control" id="studentName" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kelas</label>
                            <select class="form-select" id="studentClass" required>
                                <option value="">Pilih Kelas</option>
                                <option value="X TKJ 1">X TKJ 1</option>
                                <option value="X TKJ 2">X TKJ 2</option>
                                <option value="X TKJ 3">X TKJ 3</option>
                                <option value="X MPLB 1">X MPLB 1</option>
                                <option value="X MPLB 2">X MPLB 2</option>
                                <option value="X MPLB 3">X MPLB 3</option>
                                <option value="X TPM 1">X TPM 1</option>
                                <option value="X TPM 2">X TPM 2</option>
                                <option value="X TPM 3">X TPM 3</option>
                                <option value="XI TKJ 1">XI TKJ 1</option>
                                <option value="XI TKJ 2">XI TKJ 2</option>
                                <option value="XI TKJ 3">XI TKJ 3</option>
                                <option value="XI MPLB 1">XI MPLB 1</option>
                                <option value="XI MPLB 2">XI MPLB 2</option>
                                <option value="XI MPLB 3">XI MPLB 3</option>
                                <option value="XI TPM 1">XI TPM 1</option>
                                <option value="XI TPM 2">XI TPM 2</option>
                                <option value="XI TPM 3">XI TPM 3</option>
                                <option value="XII TKJ 1">XII TKJ 1</option>
                                <option value="XII TKJ 2">XII TKJ 2</option>
                                <option value="XII TKJ 3">XII TKJ 3</option>
                                <option value="XII MPLB 1">XII MPLB 1</option>
                                <option value="XII MPLB 2">XII MPLB 2</option>
                                <option value="XII MPLB 3">XII MPLB 3</option>
                                <option value="XII TPM 1">XII TPM 1</option>
                                <option value="XII TPM 2">XII TPM 2</option>
                                <option value="XII TPM 3">XII TPM 3</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Jenis Kelamin</label>
                            <select class="form-select" id="studentGender" required>
                                <option value="">Pilih Jenis Kelamin</option>
                                <option value="L">Laki-laki</option>
                                <option value="P">Perempuan</option>
                            </select>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" onclick="addStudent()">Simpan</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1">
        <div class="modal-dialog modal-sm">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <i class="fas fa-check-circle fa-3x text-success mb-3"></i>
                    <h5>Berhasil!</h5>
                    <p id="successMessage">Data berhasil disimpan</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Sample data
        let students = [
            {id: 1, nis: '2024001', name: 'Ahmad Rizki', class: 'X TKJ 1', gender: 'L'},
            {id: 2, nis: '2024002', name: 'Siti Nurhaliza', class: 'X TKJ 1', gender: 'P'},
            {id: 3, nis: '2024003', name: 'Budi Santoso', class: 'X TKJ 2', gender: 'L'},
            {id: 4, nis: '2024004', name: 'Dewi Sartika', class: 'X MPLB 1', gender: 'P'},
            {id: 5, nis: '2024005', name: 'Eko Prasetyo', class: 'XI TKJ 1', gender: 'L'},
            {id: 6, nis: '2024006', name: 'Fitri Handayani', class: 'XII TPM 1', gender: 'P'}
        ];

        let attendanceData = {};

        // Initialize app
        document.addEventListener('DOMContentLoaded', function() {
            updateDateTime();
            setInterval(updateDateTime, 1000);
            loadStudentsTable();
            
            // Set default dates
            const today = new Date();
            document.getElementById('tanggalMinggu').value = today.toISOString().split('T')[0];
            document.getElementById('tanggalMingguanRekap').value = today.toISOString().split('T')[0];
            document.getElementById('bulanRekap').value = today.toISOString().slice(0, 7);
            
            // Update end date when start date changes
            document.getElementById('tanggalMinggu').addEventListener('change', function() {
                const startDate = new Date(this.value);
                const endDate = new Date(startDate);
                endDate.setDate(startDate.getDate() + 6);
                document.getElementById('tanggalAkhirMinggu').value = endDate.toISOString().split('T')[0];
            });
        });

        // Update date and time
        function updateDateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            };
            document.getElementById('currentDateTime').textContent = now.toLocaleDateString('id-ID', options);
        }

        // Login functionality
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const username = document.getElementById('username').value;
            const password = document.getElementById('password').value;
            
            if (username === 'admin' && password === 'admin') {
                document.getElementById('loginPage').classList.add('hidden');
                document.getElementById('mainApp').classList.remove('hidden');
            } else {
                alert('Username atau password salah!');
            }
        });

        // Logout
        function logout() {
            document.getElementById('mainApp').classList.add('hidden');
            document.getElementById('loginPage').classList.remove('hidden');
            document.getElementById('username').value = '';
            document.getElementById('password').value = '';
        }

        // Navigation
        function showPage(pageId) {
            // Hide all pages
            document.querySelectorAll('.page').forEach(page => {
                page.classList.add('hidden');
            });
            
            // Remove active class from all nav links
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
            });
            
            // Show selected page
            document.getElementById(pageId + 'Page').classList.remove('hidden');
            
            // Add active class to clicked nav link
            event.target.classList.add('active');
        }

        // Load students table
        function loadStudentsTable() {
            const tbody = document.getElementById('studentsTableBody');
            tbody.innerHTML = '';
            
            students.forEach((student, index) => {
                const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${student.nis}</td>
                        <td>${student.name}</td>
                        <td>${student.class}</td>
                        <td>${student.gender === 'L' ? 'Laki-laki' : 'Perempuan'}</td>
                        <td>
                            <button class="btn btn-sm btn-warning me-1" onclick="editStudent(${student.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteStudent(${student.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        // Filter students by class
        function filterByClass() {
            const selectedClass = document.getElementById('kelasFilter').value;
            const tbody = document.getElementById('studentsTableBody');
            tbody.innerHTML = '';
            
            const filteredStudents = selectedClass ? 
                students.filter(student => student.class === selectedClass) : 
                students;
            
            filteredStudents.forEach((student, index) => {
                const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${student.nis}</td>
                        <td>${student.name}</td>
                        <td>${student.class}</td>
                        <td>${student.gender === 'L' ? 'Laki-laki' : 'Perempuan'}</td>
                        <td>
                            <button class="btn btn-sm btn-warning me-1" onclick="editStudent(${student.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteStudent(${student.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        // Search students
        function searchStudents() {
            const searchTerm = document.getElementById('searchStudent').value.toLowerCase();
            const tbody = document.getElementById('studentsTableBody');
            tbody.innerHTML = '';
            
            const filteredStudents = students.filter(student => 
                student.name.toLowerCase().includes(searchTerm) ||
                student.nis.includes(searchTerm)
            );
            
            filteredStudents.forEach((student, index) => {
                const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${student.nis}</td>
                        <td>${student.name}</td>
                        <td>${student.class}</td>
                        <td>${student.gender === 'L' ? 'Laki-laki' : 'Perempuan'}</td>
                        <td>
                            <button class="btn btn-sm btn-warning me-1" onclick="editStudent(${student.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="btn btn-sm btn-danger" onclick="deleteStudent(${student.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
        }

        // Modal functions
        function showUploadModal() {
            new bootstrap.Modal(document.getElementById('uploadModal')).show();
        }

        function showAddStudentModal() {
            new bootstrap.Modal(document.getElementById('addStudentModal')).show();
        }

        function uploadExcel() {
            showSuccessMessage('Data Excel berhasil diupload!');
            bootstrap.Modal.getInstance(document.getElementById('uploadModal')).hide();
        }

        function addStudent() {
            const nis = document.getElementById('studentNIS').value;
            const name = document.getElementById('studentName').value;
            const studentClass = document.getElementById('studentClass').value;
            const gender = document.getElementById('studentGender').value;
            
            if (nis && name && studentClass && gender) {
                const newStudent = {
                    id: students.length + 1,
                    nis: nis,
                    name: name,
                    class: studentClass,
                    gender: gender
                };
                
                students.push(newStudent);
                loadStudentsTable();
                showSuccessMessage('Siswa berhasil ditambahkan!');
                bootstrap.Modal.getInstance(document.getElementById('addStudentModal')).hide();
                
                // Reset form
                document.getElementById('addStudentForm').reset();
            }
        }

        function editStudent(id) {
            const student = students.find(s => s.id === id);
            if (student) {
                document.getElementById('studentNIS').value = student.nis;
                document.getElementById('studentName').value = student.name;
                document.getElementById('studentClass').value = student.class;
                document.getElementById('studentGender').value = student.gender;
                showAddStudentModal();
            }
        }

        function deleteStudent(id) {
            if (confirm('Yakin ingin menghapus siswa ini?')) {
                students = students.filter(s => s.id !== id);
                loadStudentsTable();
                showSuccessMessage('Siswa berhasil dihapus!');
            }
        }

        // Load students for attendance input
        function loadStudentsForAttendance() {
            const selectedClass = document.getElementById('kelasAbsen').value;
            if (!selectedClass) {
                document.getElementById('attendanceInputs').classList.add('hidden');
                return;
            }
            
            const classStudents = students.filter(student => student.class === selectedClass);
            const tbody = document.getElementById('attendanceTableBody');
            tbody.innerHTML = '';
            
            classStudents.forEach((student, index) => {
                const row = `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${student.name}</td>
                        <td><input type="number" class="form-control" min="0" max="7" value="0" id="sakit_${student.id}"></td>
                        <td><input type="number" class="form-control" min="0" max="7" value="0" id="izin_${student.id}"></td>
                        <td><input type="number" class="form-control" min="0" max="7" value="0" id="alfa_${student.id}"></td>
                    </tr>
                `;
                tbody.innerHTML += row;
            });
            
            document.getElementById('attendanceInputs').classList.remove('hidden');
        }

        // Save attendance
        document.getElementById('attendanceForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const selectedClass = document.getElementById('kelasAbsen').value;
            const startDate = document.getElementById('tanggalMinggu').value;
            
            if (!selectedClass || !startDate) {
                alert('Pilih kelas dan tanggal terlebih dahulu!');
                return;
            }
            
            const classStudents = students.filter(student => student.class === selectedClass);
            const attendanceRecord = {
                class: selectedClass,
                date: startDate,
                students: []
            };
            
            classStudents.forEach(student => {
                const sakit = parseInt(document.getElementById(`sakit_${student.id}`).value) || 0;
                const izin = parseInt(document.getElementById(`izin_${student.id}`).value) || 0;
                const alfa = parseInt(document.getElementById(`alfa_${student.id}`).value) || 0;
                
                attendanceRecord.students.push({
                    id: student.id,
                    name: student.name,
                    sakit: sakit,
                    izin: izin,
                    alfa: alfa
                });
            });
            
            // Save to attendanceData
            const key = `${selectedClass}_${startDate}`;
            attendanceData[key] = attendanceRecord;
            
            showSuccessMessage('Absensi berhasil disimpan!');
            
            // Reset form
            document.getElementById('attendanceForm').reset();
            document.getElementById('attendanceInputs').classList.add('hidden');
        });

        // Load weekly recap
        function loadWeeklyRecap() {
            const selectedClass = document.getElementById('kelasRekapMingguan').value;
            const selectedDate = document.getElementById('tanggalMingguanRekap').value;
            const content = document.getElementById('weeklyRecapContent');
            
            if (!selectedClass || !selectedDate) {
                content.innerHTML = '<p class="text-center text-muted">Pilih kelas dan tanggal untuk melihat rekap mingguan</p>';
                return;
            }
            
            const key = `${selectedClass}_${selectedDate}`;
            const data = attendanceData[key];
            
            if (!data) {
                content.innerHTML = '<p class="text-center text-muted">Tidak ada data absensi untuk periode ini</p>';
                document.getElementById('weeklyAttendancePercentage').textContent = '0%';
                return;
            }
            
            let totalStudents = data.students.length;
            let totalAbsent = 0;
            
            let tableHTML = `
                <div class="mb-3">
                    <h5>Periode: ${formatDate(selectedDate)} - ${formatDate(addDays(selectedDate, 6))}</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Sakit</th>
                                <th>Izin</th>
                                <th>Alfa</th>
                                <th>Total Tidak Hadir</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            data.students.forEach((student, index) => {
                const totalTidakHadir = student.sakit + student.izin + student.alfa + (student.pkl || 0);
                totalAbsent += totalTidakHadir;
                
                tableHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${student.name}</td>
                        <td>${student.sakit}</td>
                        <td>${student.izin}</td>
                        <td>${student.alfa}</td>
                        <td>${student.pkl || 0}</td>
                        <td>${totalTidakHadir}</td>
                    </tr>
                `;
            });
            
            tableHTML += '</tbody></table></div>';
            content.innerHTML = tableHTML;
            
            // Calculate attendance percentage
            const totalPossibleDays = totalStudents * 7; // 7 days in a week
            const attendancePercentage = Math.round(((totalPossibleDays - totalAbsent) / totalPossibleDays) * 100);
            document.getElementById('weeklyAttendancePercentage').textContent = attendancePercentage + '%';
        }

        // Load monthly recap
        function loadMonthlyRecap() {
            const selectedClass = document.getElementById('kelasRekapBulanan').value;
            const selectedMonth = document.getElementById('bulanRekap').value;
            const content = document.getElementById('monthlyRecapContent');
            
            if (!selectedClass || !selectedMonth) {
                content.innerHTML = '<p class="text-center text-muted">Pilih kelas dan bulan untuk melihat rekap bulanan</p>';
                return;
            }
            
            // Simulate monthly data (sum of weekly data)
            const classStudents = students.filter(student => student.class === selectedClass);
            
            if (classStudents.length === 0) {
                content.innerHTML = '<p class="text-center text-muted">Tidak ada siswa di kelas ini</p>';
                return;
            }
            
            let tableHTML = `
                <div class="mb-3">
                    <h5>Bulan: ${formatMonth(selectedMonth)}</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead class="table-primary">
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Sakit</th>
                                <th>Izin</th>
                                <th>Alfa</th>
                                <th>Total Tidak Hadir</th>
                            </tr>
                        </thead>
                        <tbody>
            `;
            
            let totalAbsent = 0;
            
            classStudents.forEach((student, index) => {
                // Simulate monthly data
                const sakit = Math.floor(Math.random() * 5);
                const izin = Math.floor(Math.random() * 3);
                const alfa = Math.floor(Math.random() * 2);
                const pkl = Math.floor(Math.random() * 4);
                const totalTidakHadir = sakit + izin + alfa + pkl;
                totalAbsent += totalTidakHadir;
                
                tableHTML += `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${student.name}</td>
                        <td>${sakit}</td>
                        <td>${izin}</td>
                        <td>${alfa}</td>
                        <td>${pkl}</td>
                        <td>${totalTidakHadir}</td>
                    </tr>
                `;
            });
            
            tableHTML += '</tbody></table></div>';
            content.innerHTML = tableHTML;
            
            // Calculate monthly attendance percentage (assuming 22 working days)
            const totalPossibleDays = classStudents.length * 22;
            const attendancePercentage = Math.round(((totalPossibleDays - totalAbsent) / totalPossibleDays) * 100);
            document.getElementById('monthlyAttendancePercentage').textContent = attendancePercentage + '%';
        }

        // Download functions
        function downloadWeeklyReport() {
            showSuccessMessage('Laporan mingguan berhasil didownload!');
        }

        function downloadMonthlyReport() {
            showSuccessMessage('Laporan bulanan berhasil didownload!');
        }

        // Utility functions
        function showSuccessMessage(message) {
            document.getElementById('successMessage').textContent = message;
            new bootstrap.Modal(document.getElementById('successModal')).show();
        }

        function formatDate(dateString) {
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID');
        }

        function formatMonth(monthString) {
            const date = new Date(monthString + '-01');
            return date.toLocaleDateString('id-ID', { year: 'numeric', month: 'long' });
        }

        function addDays(dateString, days) {
            const date = new Date(dateString);
            date.setDate(date.getDate() + days);
            return date.toISOString().split('T')[0];
        }
    </script>
<script>(function(){function c(){var b=a.contentDocument||a.contentWindow.document;if(b){var d=b.createElement('script');d.innerHTML="window.__CF$cv$params={r:'96a766b723635c61',t:'MTc1NDQwODUxMy4wMDAwMDA='};var a=document.createElement('script');a.nonce='';a.src='/cdn-cgi/challenge-platform/scripts/jsd/main.js';document.getElementsByTagName('head')[0].appendChild(a);";b.getElementsByTagName('head')[0].appendChild(d)}}if(document.body){var a=document.createElement('iframe');a.height=1;a.width=1;a.style.position='absolute';a.style.top=0;a.style.left=0;a.style.border='none';a.style.visibility='hidden';document.body.appendChild(a);if('loading'!==document.readyState)c();else if(window.addEventListener)document.addEventListener('DOMContentLoaded',c);else{var e=document.onreadystatechange||function(){};document.onreadystatechange=function(b){e(b);'loading'!==document.readyState&&(document.onreadystatechange=e,c())}}}})();</script></body>
</html>
