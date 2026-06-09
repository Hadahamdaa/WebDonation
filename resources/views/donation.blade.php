<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mulai Donasi - WebDonation</title>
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
        
        /* Header Banner */
        .header-banner {
            background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
            color: white;
            padding: 60px 0 100px;
            text-align: center;
            border-radius: 0 0 30px 30px;
            margin-bottom: -60px;
        }
        .header-title {
            font-weight: 700;
            font-size: 2.5rem;
            margin-bottom: 15px;
        }
        .header-subtitle {
            font-weight: 300;
            color: #cbd5e1;
            font-size: 1.1rem;
        }

        /* Form Container */
        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            padding: 40px;
            margin-bottom: 60px;
            position: relative;
            z-index: 10;
        }
        
        /* Form Styling */
        .form-group label {
            font-weight: 600;
            color: #475569;
            margin-bottom: 8px;
            font-size: 0.95rem;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px 15px;
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            background-color: #f8fafc;
            color: #334155;
            height: auto;
        }
        .form-control:focus {
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2);
            border-color: #3b82f6;
            background-color: #ffffff;
        }
        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 16px 12px;
        }
        
        /* Amount Buttons */
        .amount-presets {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 15px;
        }
        @media (max-width: 576px) {
            .amount-presets { grid-template-columns: repeat(2, 1fr); }
        }
        .btn-amount {
            background-color: #f1f5f9;
            color: #475569;
            border: 2px solid transparent;
            border-radius: 10px;
            padding: 10px 5px;
            font-weight: 600;
            transition: all 0.2s;
        }
        .btn-amount:hover {
            background-color: #e2e8f0;
        }
        .btn-amount.active {
            background-color: #eff6ff;
            color: #3b82f6;
            border-color: #3b82f6;
        }
        
        /* Input Addon */
        .input-group-text {
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            border-right: none;
            border-radius: 10px 0 0 10px;
            font-weight: 600;
            color: #64748b;
        }
        .input-group .form-control {
            border-radius: 0 10px 10px 0;
            border-left: none;
        }

        /* Submit Button */
        .btn-submit {
            background-color: #3b82f6;
            color: white;
            font-weight: 600;
            padding: 15px;
            border-radius: 10px;
            border: none;
            width: 100%;
            font-size: 1.1rem;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.3);
        }
        .btn-submit:hover {
            background-color: #2563eb;
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.4);
        }
        .btn-submit:disabled {
            background-color: #94a3b8;
            cursor: not-allowed;
            transform: none;
        }
        
        /* Spinner */
        .spinner-border {
            width: 1.5rem;
            height: 1.5rem;
            display: none;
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
            <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ml-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link" href="/">Home</a>
                    </li>
                    <li class="nav-item active">
                        <a class="nav-link" href="/donation">Mulai Donasi</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Header -->
    <div class="header-banner">
        <div class="container">
            <h1 class="header-title">Formulir Donasi</h1>
            <p class="header-subtitle">Lengkapi formulir di bawah ini untuk memulai kebaikan Anda.</p>
        </div>
    </div>

    <!-- Form Container -->
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-md-10">
                <div class="form-card">
                    <form action="#" id="donation_form">
                        
                        <h4 class="font-weight-bold mb-4 border-bottom pb-3"><i class="fa-regular fa-id-card mr-2 text-primary"></i> Data Donatur</h4>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="donatur_name">Nama Lengkap</label>
                                    <input type="text" name="donor_name" class="form-control" id="donatur_name" placeholder="Contoh: Budi Santoso" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="donatur_email">Alamat E-Mail</label>
                                    <input type="email" name="donor_email" class="form-control" id="donatur_email" placeholder="contoh@email.com" required>
                                </div>
                            </div>
                        </div>

                        <h4 class="font-weight-bold mb-4 mt-5 border-bottom pb-3"><i class="fa-solid fa-hand-holding-heart mr-2 text-primary"></i> Detail Donasi</h4>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group mb-4">
                                    <label for="donation_type">Pilih Program / Jenis Donasi</label>
                                    <select name="donation_type" class="form-control" id="donation_type">
                                      <option value="medis_kesehatan">🩺 Medis & Kesehatan</option>
                                      <option value="kemanusiaan">🤝 Kemanusiaan</option>
                                      <option value="bencana_alam">🌋 Bencana Alam</option>
                                      <option value="rumah_ibadah">🕌 Rumah Ibadah</option>
                                      <option value="beasiswa_pendidikan">🎓 Beasiswa & Pendidikan</option>
                                      <option value="sarana_infrastruktur">🏗️ Sarana & Infrastruktur</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label>Pilih Nominal Donasi</label>
                            <div class="amount-presets">
                                <button type="button" class="btn btn-amount" data-amount="10000">Rp 10.000</button>
                                <button type="button" class="btn btn-amount" data-amount="50000">Rp 50.000</button>
                                <button type="button" class="btn btn-amount" data-amount="100000">Rp 100.000</button>
                                <button type="button" class="btn btn-amount" data-amount="200000">Rp 200.000</button>
                                <button type="button" class="btn btn-amount" data-amount="500000">Rp 500.000</button>
                                <button type="button" class="btn btn-amount" data-amount="1000000">Rp 1.000.000</button>
                            </div>
                            
                            <label for="amount" class="mt-2">Atau masukkan nominal lainnya</label>
                            <div class="input-group">
                                <div class="input-group-prepend">
                                    <span class="input-group-text">Rp</span>
                                </div>
                                <input type="number" name="amount" class="form-control" id="amount" placeholder="0" min="10000" required>
                            </div>
                            <small class="form-text text-muted">Minimal donasi Rp 10.000</small>
                        </div>

                        <div class="form-group mb-5">
                            <label for="note">Pesan / Doa (Opsional)</label>
                            <textarea name="note" cols="30" rows="3" class="form-control" id="note" placeholder="Tuliskan pesan atau doa Anda di sini..."></textarea>
                        </div>

                        <button class="btn btn-submit" type="submit" id="btn-submit">
                            <span>Lanjutkan Pembayaran <i class="fa-solid fa-arrow-right ml-1"></i></span>
                            <div class="spinner-border text-light" role="status" id="spinner">
                                <span class="sr-only">Loading...</span>
                            </div>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Amount Preset Logic
            $('.btn-amount').click(function() {
                $('.btn-amount').removeClass('active');
                $(this).addClass('active');
                $('#amount').val($(this).data('amount'));
            });

            // If manual input is used, clear preset selection
            $('#amount').on('input', function() {
                $('.btn-amount').removeClass('active');
            });

            // Form Submit Logic
            $("#donation_form").submit(function(event) {
                event.preventDefault();
                
                // Show loading state
                const btnSubmit = $('#btn-submit');
                const spinner = $('#spinner');
                
                btnSubmit.prop('disabled', true);
                btnSubmit.find('span').hide();
                spinner.show();

                $.post("/api/donation", {
                    _method: 'POST',
                    _token: '{{ csrf_token() }}',
                    donatur_name: $('input#donatur_name').val(),
                    donatur_email: $('input#donatur_email').val(),
                    donation_type: $('select#donation_type').val(),
                    amount: $('input#amount').val(),
                    note: $('textarea#note').val(),
                })
                .done(function(data) {
                    // Redirect ke halaman pembayaran Xendit
                    if (data.invoice_url) {
                        window.location.href = data.invoice_url;
                    } else {
                        alert("Gagal membuat pembayaran. Silakan coba lagi.");
                        resetButton();
                    }
                })
                .fail(function(xhr) {
                    alert("Terjadi kesalahan pada server. Pastikan API key Xendit valid dan coba lagi.");
                    resetButton();
                });
                
                function resetButton() {
                    btnSubmit.prop('disabled', false);
                    btnSubmit.find('span').show();
                    spinner.hide();
                }
            });
        });
    </script>
</body>
</html>