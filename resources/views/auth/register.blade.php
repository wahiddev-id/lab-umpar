<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Lab Praktikum UMPAR</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: #fff;
            overflow: hidden; /* Prevent scrolling */
            position: relative;
            display: flex;
            align-items: center; /* Center content vertically */
            justify-content: center;
        }

        /* Top Blue Background (Straight) */
        .bg-top {
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 60vh; /* Lowered the blue boundary */
            background: linear-gradient(120deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%); /* Darker Blue Gradient */
            z-index: 0;
            box-shadow: 0 10px 40px rgba(37,99,235,0.1);
            border-bottom-right-radius: 60px; /* Soft Transition */
        }
        
        /* Decorative floating elements */
        .bg-top::before {
            content: ''; position: absolute;
            top: -50px; left: -50px; width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            border-radius: 50%;
        }
        .bg-top::after {
            content: ''; position: absolute;
            bottom: 50px; right: 10%; width: 200px; height: 200px;
            background: radial-gradient(circle, rgba(56,189,248,0.15) 0%, transparent 70%);
            border-radius: 50%;
        }

        /* Main Container */
        .main-container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1100px; /* Slightly constrained width */
            margin: 0 auto;
            height: 100vh;
            display: grid;
            grid-template-columns: 1fr 400px; /* Thinner form column for more space */
            gap: 4rem; /* Increased gap */
            padding: 0 4rem; /* More horizontal breathing room */
            align-items: center;
        }

        /* Left Content - Split into two real containers to match background */
        .left-content {
            display: flex;
            flex-direction: column;
            height: 100vh;
            justify-content: flex-start;
        }
        
        .left-split-top {
            height: 60vh; /* Match new background height */
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-right: 2rem;
            position: relative;
            z-index: 2;
        }

        .left-split-bottom {
            height: 40vh; /* Remaining height */
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding-right: 2rem;
            position: relative;
            z-index: 2;
        }
        


        .back-link {
            display: inline-flex; align-items: center; gap: 8px;
            margin-top: 2rem;
            font-weight: 600; color: #64748b; 
            text-decoration: none; transition: all 0.3s;
        }
        .back-link:hover { color: #2563eb; transform: translateX(-5px); }
        .back-link i { font-size: 1.1rem; }
        
        /* Top Info */
        .top-info { color: #fff; }
        .brand {
            display: flex; align-items: center; gap: 12px;
            margin-bottom: 0.5rem; /* Reduced gap between brand and headline */
            margin-top: 1rem; /* Lowered brand slightly */
            font-size: 1.25rem; font-weight: 700;
        }
        .brand img { height: 42px; width: auto; filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1)); }

        .hero-text h1 {
            font-size: 2.8rem; font-weight: 800; line-height: 1.1; margin-bottom: 1rem; /* More breathing room */
        }
        .hero-text p {
            font-size: 1rem; opacity: 0.9; max-width: 90%; line-height: 1.5;
        }
        .hero-img {
            margin-top: 1.5rem; /* More space for badges */
            display: flex; gap: 0.75rem;
        }
        .floating-badge {
            background: rgba(255,255,255,0.15); backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.25);
            padding: 8px 16px; border-radius: 50px;
            font-size: 0.85rem; color: #fff; display: inline-flex; align-items: center; gap: 6px;
        }

        /* Bottom Info */
        .bottom-info { color: #334155; }
        .info-card {
            background: #fff; border: 1px solid #e2e8f0;
            padding: 1.25rem; border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            max-width: 380px;
            display: flex; align-items: center; gap: 1rem;
        }
        
        /* Right Content (Form) */
        .right-content {
            display: flex;
            justify-content: center;
            perspective: 1000px;
        }

        .register-card {
            background: #ffffff; /* Solid White for better contrast */
            padding: 1.5rem 2.5rem;
            border-radius: 24px;
            /* Stronger shadow to lift it off the white bg */
            box-shadow: 
                0 0 0 1px rgba(37, 99, 235, 0.1), /* Subtle outline */
                0 20px 40px -10px rgba(30, 41, 59, 0.15); /* Deep shadow */
            width: 100%;
            border: 1px solid rgba(37, 99, 235, 0.2); /* Explicit Border */
            animation: slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0; transform: translateY(20px);
        }

        @keyframes slideUp {
            to { opacity: 1; transform: translateY(0); }
        }

        .form-header { margin-bottom: 1rem; text-align: center; }
        .form-header h2 { 
            font-size: 1.5rem; font-weight: 800; color: #1e293b; margin-bottom: 0.2rem;
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .form-header p { font-size: 0.85rem; color: #64748b; }
        .form-header a { color: #2563eb; text-decoration: none; font-weight: 700; transition: .2s; }
        .form-header a:hover { text-decoration: underline; color: #1d4ed8; }

        .form-group { margin-bottom: 0.75rem; } /* Very compact spacing */
        .form-group label {
            display: block; font-size: 0.75rem; font-weight: 700; color: #475569;
            margin-bottom: 0.25rem; margin-left: 4px; letter-spacing: 0.02em;
        }
        .input-group { position: relative; }
        .input-group input {
            width: 100%;
            padding: 0.65rem 1rem 0.65rem 2.25rem; /* Smaller padding */
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-size: 0.9rem;
            color: #1e293b;
            background: #f8fafc;
            transition: all 0.3s;
            font-family: inherit;
        }
        .input-group i {
            position: absolute; left: 14px; top: 50%; transform: translateY(-50%);
            color: #94a3b8; font-size: 0.9rem; transition: 0.3s;
        }
        .input-group input:focus {
            background: #fff; border-color: #3b82f6;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1); outline: none;
        }
        .input-group input:focus + i { color: #3b82f6; } /* Icon text turns blue on focus */
        
        .btn-submit {
            width: 100%; padding: 0.85rem;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #fff; border: none; border-radius: 12px;
            font-size: 0.95rem; font-weight: 700; cursor: pointer;
            box-shadow: 0 10px 20px rgba(37,99,235,0.2);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            margin-top: 0.5rem; letter-spacing: 0.02em;
        }
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(37,99,235,0.35);
        }

        .alert-error {
            background: #fef2f2; border: 1px solid #fee2e2; color: #ef4444;
            padding: 0.75rem; border-radius: 12px; font-size: 0.85rem; margin-bottom: 1.5rem;
        }

        /* Mobile Responsive */
        @media (max-width: 960px) {
            body { overflow-y: auto; background: #f8fafc; }
            .bg-top { display: none; } /* Hide desktop bg */
            
            .main-container {
                display: flex; flex-direction: column;
                width: 100%; padding: 0; margin: 0;
                gap: 0; max-width: 100%;
            }

            .left-content { display: contents; }

            /* 1. Header (Blue Frame) */
            .left-split-top {
                order: 1;
                width: 100%; 
                min-height: auto;
                background: linear-gradient(120deg, #1e3a8a 0%, #1e40af 50%, #2563eb 100%);
                border-bottom-right-radius: 60px;
                border-bottom-left-radius: 0;
                padding: 4rem 1.5rem 6rem 1.5rem; /* Extra padding for overlap */
                justify-content: center; text-align: center;
                color: white;
                position: relative; z-index: 1;
            }

            .brand { justify-content: center; margin-top: 0; margin-bottom: 1.5rem; }
            .hero-text h1 { font-size: 1.8rem; margin: 0 auto 0.5rem auto; }
            .hero-text p { font-size: 0.95rem; margin: 0 auto; max-width: 90%; opacity: 0.95; }
            .hero-img { justify-content: center; margin-top: 1.5rem; }
            
            /* 2. Form (Floating Card) */
            .right-content {
                order: 2;
                width: 100%;
                display: flex; justify-content: center;
                margin-top: -4rem; /* Overlap effect */
                padding: 0 1rem;
                position: relative; z-index: 20;
            }
            .register-card { 
                width: 100%;
                max-width: 480px; /* Optimal reading width on tablets */
                padding: 2rem 1.5rem; 
                margin: 0 auto;
                background: #ffffff;
                box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1);
                border-radius: 20px;
                border: 1px solid rgba(0,0,0,0.05);
            }

            /* Fix Inputs on Mobile */
            .input-group input {
                background: #f8fafc !important; 
                border: 1px solid #e2e8f0 !important;
                padding-left: 2.5rem !important; 
            }
            .input-group i { left: 1rem !important; color: #64748b !important; }

            /* 3. Footer */
            .left-split-bottom {
                order: 3;
                width: 100%; height: auto;
                padding: 2rem 1.5rem 4rem 1.5rem;
                justify-content: center; align-items: center;
                background: transparent;
            }
            
            .info-card { display: none; }
            .back-link { margin-top: 0; width: auto; justify-content: center; }
        }
    </style>
</head>
<body>
    <div class="bg-top"></div>

    <div class="main-container">
        <!-- LEFT SIDE -->
        <div class="left-content">
            <!-- Top Part (Blue Area) -->
            <div class="left-split-top">
                <div class="top-info">
                    <div class="brand">
                        <img src="{{ asset('images/logo-lab.png') }}" alt="Logo"> 
                        <span>Lab<span style="color:#bfdbfe">Informatika</span></span>
                    </div>
                    <div class="hero-text">
                        <h1>Daftar Akun<br>Praktikum Baru</h1>
                        <p>Bergabunglah dengan sistem manajemen laboratorium terpadu untuk kemudahan akses jadwal dan nilai.</p>
                    </div>
                    <div class="hero-img">
                        <div class="floating-badge"><i class="fas fa-user-graduate"></i> Mahasiswa Aktif</div>
                        <div class="floating-badge"><i class="fas fa-shield-alt"></i> Data Aman</div>
                    </div>
                </div>
            </div>

            <!-- Bottom Part (White Area) -->
            <div class="left-split-bottom">
                 <div class="bottom-info">
                    <div class="info-card">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            <h4>Bantuan Pendaftaran</h4>
                            <p>Jika mengalami kendala, hubungi asisten laboratorium atau admin.</p>
                        </div>
                    </div>
                </div>
                
                <a href="{{ url('/') }}" class="back-link">
                    <i class="fas fa-arrow-left"></i> Kembali ke Beranda
                </a>
                

            </div>
        </div>

        <!-- RIGHT SIDE: Form -->
        <div class="right-content">
            <div class="register-card">
                <div class="form-header">
                    <h2>Buat Akun</h2>
                    <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk disini</a></p>
                </div>

                @if($errors->any())
                    <div class="alert-error">
                        <ul style="list-style:none;padding:0;margin:0">
                            @foreach($errors->all() as $error)
                                <li style="margin-bottom:4px"><i class="fas fa-exclamation-circle"></i> {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="form-group">
                        <label>NIM</label>
                        <div class="input-group">
                            <input type="text" name="nim" placeholder="210202..." value="{{ old('nim') }}" required autofocus>
                            <i class="fas fa-id-card"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <div class="input-group">
                            <input type="text" name="nama" placeholder="Nama Lengkap" value="{{ old('nama') }}" required>
                            <i class="fas fa-user"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <div class="input-group">
                            <input type="email" name="email" placeholder="nama@mahasiswa..." value="{{ old('email') }}" required>
                            <i class="fas fa-envelope"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <div class="input-group">
                            <input type="password" name="password" placeholder="Minimal 8 karakter" required>
                            <i class="fas fa-lock"></i>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <div class="input-group">
                            <input type="password" name="password_confirmation" placeholder="Ulangi password" required>
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn-submit">
                        Daftar Sekarang
                    </button>
                    

                </form>
            </div>
        </div>
    </div>
</body>
</html>
