<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>WebDonation - Platform Donasi Sosial</title>
    <!-- Use Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css">
    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }

        /* Custom Navbar */
        .navbar-custom {
            background-color: #ffffff;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            padding: 15px 0;
            transition: all 0.3s ease;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #3b82f6 !important;
            letter-spacing: -0.5px;
        }
        .nav-link {
            font-weight: 500;
            color: #475569 !important;
            transition: color 0.2s ease;
        }
        .nav-link:hover {
            color: #3b82f6 !important;
        }
        
        /* Hero Section */
        .hero-section {
            background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%);
            color: white;
            padding: 80px 0;
            border-radius: 0 0 40px 40px;
            margin-bottom: -50px;
            box-shadow: 0 10px 25px -5px rgba(59, 130, 246, 0.4);
            position: relative;
            z-index: 1;
        }
        .hero-title {
            font-weight: 700;
            font-size: 3rem;
            margin-bottom: 20px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .hero-subtitle {
            font-weight: 300;
            font-size: 1.25rem;
            opacity: 0.9;
            margin-bottom: 30px;
        }
        .btn-donate-hero {
            background-color: #f59e0b;
            color: white;
            font-weight: 600;
            padding: 12px 30px;
            border-radius: 50px;
            border: none;
            box-shadow: 0 4px 14px 0 rgba(245, 158, 11, 0.39);
            transition: all 0.3s ease;
            font-size: 1.1rem;
        }
        .btn-donate-hero:hover {
            background-color: #d97706;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
        }

        /* Recent Donations Section */
        .donations-container {
            position: relative;
            z-index: 2;
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.08);
            margin-bottom: 60px;
        }
        .section-title {
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Table Styling */
        .table-custom {
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        .table-custom thead th {
            border: none;
            background-color: #f1f5f9;
            color: #475569;
            font-weight: 600;
            padding: 15px;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .table-custom thead th:first-child { border-radius: 10px 0 0 10px; }
        .table-custom thead th:last-child { border-radius: 0 10px 10px 0; }
        
        .table-custom tbody tr {
            box-shadow: 0 2px 5px rgba(0,0,0,0.02);
            transition: all 0.2s ease;
        }
        .table-custom tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }
        .table-custom tbody td {
            border: none;
            padding: 20px 15px;
            vertical-align: middle;
            background: #ffffff;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
        }
        .table-custom tbody td:first-child { 
            border-left: 1px solid #f1f5f9;
            border-radius: 10px 0 0 10px; 
        }
        .table-custom tbody td:last-child { 
            border-right: 1px solid #f1f5f9;
            border-radius: 0 10px 10px 0; 
        }
        
        /* Status Badges */
        .badge-status {
            padding: 8px 15px;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.85rem;
        }
        .bg-success-soft { background-color: #dcfce7; color: #166534; }
        .bg-warning-soft { background-color: #fef3c7; color: #92400e; }
        .bg-danger-soft { background-color: #fee2e2; color: #b91c1c; }
        .bg-secondary-soft { background-color: #f1f5f9; color: #475569; }

        /* Animation */
        .fade-in-up {
            animation: fadeInUp 0.8s cubic-bezier(0.165, 0.84, 0.44, 1) forwards;
            opacity: 0;
            transform: translateY(20px);
        }
        @keyframes fadeInUp {
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light navbar-custom sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fa-solid fa-hands-holding-circle mr-2"></i>WebDonation
            </a>
            <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item active">
                        <a class="nav-link" href="/">Home <span class="sr-only">(current)</span></a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/donation">Mulai Donasi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section text-center">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 fade-in-up">
                    <h1 class="hero-title">Bantu Mereka yang Membutuhkan</h1>
                    <p class="hero-subtitle">Setiap rupiah yang Anda donasikan membawa harapan baru bagi mereka. Mari bersama-sama menciptakan perubahan positif hari ini.</p>
                    <a href="/donation" class="btn btn-donate-hero mt-3">
                        <i class="fa-solid fa-heart mr-2"></i>Donasi Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container">
        <div class="donations-container fade-in-up" style="animation-delay: 0.2s;">
            <h3 class="section-title">
                <i class="fa-solid fa-clock-rotate-left text-primary"></i> Donasi Terbaru
            </h3>
            
            @if($donations->count() > 0)
            <div class="table-responsive">
                <table class="table table-custom">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Donatur</th>
                            <th>Jenis Donasi</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($donations as $key => $donation)
                        <tr>
                            <td class="font-weight-bold text-muted">{{ $donations->firstItem() + $key }}</td>
                            <td>
                                <div class="font-weight-bold">{{ $donation->donatur_name ?? 'Hamba Allah' }}</div>
                            </td>
                            <td>
                                <span class="text-capitalize">{{ str_replace('_', ' ', $donation->donation_type) }}</span>
                            </td>
                            <td>
                                <span class="font-weight-bold text-success">Rp {{ number_format($donation->amount, 0, ',', '.') }}</span>
                            </td>
                            <td>
                                @if($donation->status_payment == 'success')
                                    <span class="badge badge-status bg-success-soft">Berhasil</span>
                                @elseif($donation->status_payment == 'pending')
                                    <span class="badge badge-status bg-warning-soft">Tertunda</span>
                                @elseif($donation->status_payment == 'failed' || $donation->status_payment == 'expired')
                                    <span class="badge badge-status bg-danger-soft">Gagal/Expired</span>
                                @else
                                    <span class="badge badge-status bg-secondary-soft">{{ ucfirst($donation->status_payment) }}</span>
                                @endif
                            </td>
                            <td>
                                <div class="text-muted small">
                                    <i class="fa-regular fa-calendar-alt mr-1"></i>
                                    {{ $donation->created_at->format('d M Y') }}
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $donations->links('pagination::bootstrap-4') }}
            </div>
            
            @else
            <div class="text-center py-5">
                <div class="mb-3 text-muted">
                    <i class="fa-solid fa-box-open fa-3x"></i>
                </div>
                <h5 class="font-weight-bold text-muted">Belum Ada Donasi</h5>
                <p class="text-muted">Jadilah orang pertama yang membantu saudara kita.</p>
                <a href="/donation" class="btn btn-primary mt-2 rounded-pill px-4">Donasi Sekarang</a>
            </div>
            @endif
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</body>
</html>
