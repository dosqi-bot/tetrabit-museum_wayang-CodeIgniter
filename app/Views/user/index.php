<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Museum Wayang - Mahakarya Warisan Budaya</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800;900&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">

    <style>
        :root {
            --primary: #C53030;
            --primary-dark: #9B2C2C;
            --secondary: #D69E2E;
            --accent: #2D3748;
            --light: #F7FAFC;
            --dark: #1A202C;
            --gradient-primary: linear-gradient(135deg, #C53030 0%, #DD6B20 100%);
            --gradient-secondary: linear-gradient(135deg, #2D3748 0%, #4A5568 100%);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #fdf6e3 0%, #fffaf0 100%);
            background-attachment: fixed;
            min-height: 100vh;
            position: relative;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(circle at 20% 80%, rgba(197, 48, 48, 0.05) 0%, transparent 50%),
                radial-gradient(circle at 80% 20%, rgba(214, 158, 46, 0.05) 0%, transparent 50%);
            pointer-events: none;
            z-index: -1;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        .wayang-pattern {
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23C53030' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
        }

        /* Modern Navigation */
        .nav-glass {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid rgba(221, 72, 20, 0.1);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.08);
        }

        .nav-logo {
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent;
            position: relative;
            display: inline-block;
        }

        .nav-logo::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--gradient-primary);
            border-radius: 2px;
        }

        /* Hero Section */
        .hero-section {
            position: relative;
            overflow: hidden;
            min-height: 90vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-overlay {
            background: linear-gradient(135deg, rgba(29, 29, 29, 0.9) 0%, rgba(29, 29, 29, 0.7) 50%, rgba(221, 72, 20, 0.3) 100%);
        }

        .hero-title {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
            position: relative;
            display: inline-block;
        }

        .hero-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: var(--secondary);
            border-radius: 2px;
        }

        /* Cards */
        .card-hover {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(221, 72, 20, 0.1);
            position: relative;
            overflow: hidden;
        }

        .card-hover::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s;
        }

        .card-hover:hover::before {
            left: 100%;
        }

        .card-hover:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(221, 72, 20, 0.15);
            border-color: rgba(221, 72, 20, 0.3);
        }

        .category-card {
            background: linear-gradient(145deg, #ffffff, #f5f5f5);
            border-radius: 24px;
            position: relative;
            overflow: hidden;
        }

        .category-icon {
            background: var(--gradient-primary);
            color: white;
            border-radius: 16px;
            transition: all 0.3s ease;
        }

        .category-card:hover .category-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 10px 20px rgba(197, 48, 48, 0.3);
        }

        /* Collection Cards */
        .collection-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            position: relative;
            isolation: isolate;
        }

        .collection-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(45deg, transparent 40%, rgba(221, 72, 20, 0.05) 100%);
            z-index: 1;
            pointer-events: none;
        }

        .collection-image {
            height: 280px;
            object-fit: cover;
            transition: transform 1s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .collection-card:hover .collection-image {
            transform: scale(1.08);
        }

        .collection-overlay {
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, transparent 40%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .collection-card:hover .collection-overlay {
            opacity: 1;
        }

        /* Sidebar Cards */
        .info-card {
            background: linear-gradient(145deg, #ffffff, #f8f9fa);
            border-radius: 24px;
            border: 1px solid rgba(221, 72, 20, 0.1);
            position: relative;
            overflow: hidden;
        }

        .info-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--gradient-primary);
        }

        .ticket-card {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 24px;
            position: relative;
            overflow: hidden;
        }

        .ticket-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.1) 0%, transparent 70%);
            animation: rotate 20s linear infinite;
        }

        @keyframes rotate {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Modern Footer */
        .modern-footer {
            background: var(--gradient-secondary);
            position: relative;
            overflow: hidden;
        }

        .modern-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--secondary), transparent);
        }

        .footer-wave {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            overflow: hidden;
            line-height: 0;
        }

        .footer-wave svg {
            position: relative;
            display: block;
            width: calc(100% + 1.3px);
            height: 40px;
        }

        .footer-wave .shape-fill {
            fill: #FFFFFF;
        }

        /* Animations */
        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }
        }

        @keyframes pulse-glow {

            0%,
            100% {
                box-shadow: 0 0 20px rgba(221, 72, 20, 0.3);
            }

            50% {
                box-shadow: 0 0 40px rgba(221, 72, 20, 0.6);
            }
        }

        .float-animation {
            animation: float 6s ease-in-out infinite;
        }

        .pulse-glow {
            animation: pulse-glow 2s ease-in-out infinite;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 10px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: var(--gradient-primary);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }

        /* Loading States */
        .loading-shimmer {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: shimmer 1.5s infinite;
        }

        @keyframes shimmer {
            0% {
                background-position: -200% 0;
            }

            100% {
                background-position: 200% 0;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .hero-section {
                min-height: 70vh;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .collection-image {
                height: 200px;
            }
        }

        /* Section Dividers */
        .section-divider {
            position: relative;
            height: 60px;
            background: linear-gradient(to right, transparent, var(--primary), transparent);
            opacity: 0.1;
            margin: 4rem 0;
        }

        /* Interactive Elements */
        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            border: none;
            border-radius: 50px;
            padding: 15px 40px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(197, 48, 48, 0.4);
        }

        /* Tooltip Styles */
        .tooltip {
            position: relative;
        }

        .tooltip:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: var(--dark);
            color: white;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 12px;
            white-space: nowrap;
            z-index: 1000;
            margin-bottom: 8px;
        }

        .tooltip:hover::before {
            content: '';
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            border: 6px solid transparent;
            border-top-color: var(--dark);
            margin-bottom: 2px;
            z-index: 1000;
        }
    </style>
</head>

<body class="wayang-pattern">

    <!-- Navigation -->
    <nav class="sticky top-0 z-50 nav-glass">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center space-x-3">
                    <div class="relative">
                        <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-red-600 to-orange-500 flex items-center justify-center shadow-lg">
                            <i class="fas fa-theater-masks text-white text-xl"></i>
                            <div class="absolute -inset-1 rounded-2xl bg-gradient-to-br from-red-600 to-orange-500 opacity-20 blur-sm"></div>
                        </div>
                    </div>
                    <div>
                        <h1 class="nav-logo text-2xl font-bold tracking-tight">Museum Wayang</h1>
                        <p class="text-xs text-gray-500 mt-0.5">Warisan Budaya Nusantara</p>
                    </div>
                </div>

                <div class="hidden md:flex items-center space-x-8">
                    <a href="<?= base_url('/') ?>" class="relative group">
                        <span class="text-gray-700 group-hover:text-red-600 font-semibold transition-colors">Beranda</span>
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-red-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="#eksplorasi" class="relative group">
                        <span class="text-gray-700 group-hover:text-red-600 font-semibold transition-colors">Kategori</span>
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-red-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="#koleksi" class="relative group">
                        <span class="text-gray-700 group-hover:text-red-600 font-semibold transition-colors">Koleksi</span>
                        <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-red-600 group-hover:w-full transition-all duration-300"></span>
                    </a>
                    <a href="<?= base_url('login') ?>" class="btn-primary px-6 py-3 text-sm shadow-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>Admin Login
                    </a>
                </div>

                <!-- Mobile menu button -->
                <button class="md:hidden p-2 rounded-lg bg-gray-100" onclick="toggleMobileMenu()">
                    <i class="fas fa-bars text-gray-700"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="md:hidden hidden px-4 pb-4 bg-white border-t">
            <div class="flex flex-col space-y-4 pt-4">
                <a href="<?= base_url('/') ?>" class="text-gray-700 hover:text-red-600 font-semibold py-2 border-b">Beranda</a>
                <a href="#eksplorasi" class="text-gray-700 hover:text-red-600 font-semibold py-2 border-b">Kategori</a>
                <a href="#koleksi" class="text-gray-700 hover:text-red-600 font-semibold py-2 border-b">Koleksi</a>
                <a href="<?= base_url('login') ?>" class="btn-primary py-3 text-center mt-4">Admin Login</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="hero-section relative">
        <!-- Animated Background Elements -->
        <div class="absolute inset-0 overflow-hidden">
            <div class="absolute top-1/4 left-1/4 w-64 h-64 bg-red-500/5 rounded-full blur-3xl"></div>
            <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-orange-500/5 rounded-full blur-3xl"></div>
            <!-- Wayang Silhouettes -->
            <div class="absolute top-10 right-10 opacity-10">
                <i class="fas fa-user text-9xl"></i>
            </div>
            <div class="absolute bottom-10 left-10 opacity-10">
                <i class="fas fa-mask text-9xl"></i>
            </div>
        </div>

        <!-- Background Image -->
        <img src="<?= base_url('assets/4420440.jpg') ?>"
            class="absolute inset-0 w-full h-400px object-cover"
            alt="Wayang Performance"
            loading="lazy">

        <div class="absolute inset-0 hero-overlay"></div>

        <div class="relative z-10 container mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center">
                <div class="mb-8">
                    <span class="inline-block px-4 py-2 bg-red-600/20 backdrop-blur-sm rounded-full text-red-200 text-sm font-semibold mb-6 border border-red-500/30">
                        <i class="fas fa-star mr-2"></i>Warisan Budaya Dunia UNESCO
                    </span>
                </div>

                <h1 class="hero-title font-serif text-5xl md:text-7xl lg:text-8xl text-white font-black mb-6 animate__animated animate__fadeInUp">
                    Mahakarya Wayang Nusantara
                </h1>

                <p class="text-xl md:text-2xl text-gray-200 mb-12 max-w-3xl mx-auto leading-relaxed animate__animated animate__fadeInUp animate__delay-1s">
                    Menyelami filosofi kehidupan melalui seni pewayangan tradisional Indonesia yang telah diakui dunia
                </p>

                <div class="flex flex-col sm:flex-row gap-6 justify-center animate__animated animate__fadeInUp animate__delay-2s">
                    <a href="#eksplorasi" class="btn-primary group">
                        <i class="fas fa-compass mr-3 group-hover:rotate-180 transition-transform"></i>
                        Mulai Eksplorasi
                    </a>
                    <a href="#koleksi" class="px-8 py-4 bg-white/10 backdrop-blur-sm border border-white/30 rounded-full text-white font-semibold hover:bg-white/20 transition-all group">
                        <i class="fas fa-images mr-3 group-hover:scale-110 transition-transform"></i>
                        Lihat Koleksi
                    </a>
                </div>

                <!-- Stats Bar -->
                <div class="mt-10 mb-10 grid grid-cols-2 md:grid-cols-2 gap-6 animate__animated animate__fadeInUp animate__delay-3s">
                    <div class="text-center p-6 bg-white/5 backdrop-blur-sm rounded-2xl border border-white/10">
                        <div id="stat-count-category" class="text-3xl font-bold text-white mb-2">0</div>
                        <div class="text-sm text-gray-300">Kategori Wayang</div>
                    </div>
                    <div class="text-center p-6 bg-white/5 backdrop-blur-sm rounded-2xl border border-white/10">
                        <div id="stat-count-collection" class="text-3xl font-bold text-white mb-2">0</div>
                        <div class="text-sm text-gray-300">Koleksi</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Scroll Indicator -->
        <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
            <a href="#eksplorasi" class="text-white text-2xl">
                <i class="fas fa-chevron-down"></i>
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="container mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24">
        <!-- Section Divider -->
        <div class="section-divider"></div>

        <div class="flex flex-col lg:flex-row gap-12">
            <!-- Main Content - Categories -->
            <div class="flex-1">
                <div class="text-center mb-12">
                    <h2 class="font-serif text-4xl md:text-5xl text-gray-900 mb-4" id="eksplorasi">
                        Kategori <span class="text-red-600"> Wayang</span>
                    </h2>
                    <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                        Temukan kekayaan budaya melalui berbagai kategori wayang tradisional Indonesia
                    </p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8" id="category-list-container">
                    <!-- Loading States -->
                    <div class="category-card p-6 loading-shimmer h-32 rounded-2xl"></div>
                    <div class="category-card p-6 loading-shimmer h-32 rounded-2xl"></div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="lg:w-1/3 space-y-8">
                <!-- Operating Hours -->
                <div class="info-card p-8 shadow-xl">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 rounded-xl bg-gradient-to-br from-red-100 to-red-50 flex items-center justify-center mr-4">
                            <i class="fas fa-clock text-2xl text-red-600"></i>
                        </div>
                        <h3 class="font-serif text-2xl text-gray-900">Jam Operasional</h3>
                    </div>
                    <div id="sidebar-ops-container" class="space-y-6">
                        <!-- Data will be loaded here -->
                    </div>
                    <div class="mt-8 pt-6 border-t border-gray-100">
                        <p class="text-sm text-gray-500 flex items-center">
                            <i class="fas fa-info-circle mr-2 text-red-500"></i>
                            *Tutup pada hari libur nasional
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section Divider -->
        <div class="section-divider"></div>

        <!-- Collections Section -->
        <div class="mt-24" id="koleksi">
            <div class="text-center mb-16">
                <h2 class="font-serif text-4xl md:text-5xl text-gray-900 mb-4">
                    Galeri <span class="text-red-600">Koleksi Wayang</span>
                </h2>
                <div class="w-24 h-1 bg-gradient-to-r from-red-600 to-orange-500 mx-auto mb-6 rounded-full"></div>
                <p class="text-gray-600 text-lg max-w-3xl mx-auto">
                    Jelajahi koleksi museum yang telah didigitalisasi untuk pelestarian budaya
                </p>

            </div>

            <div id="collection-grid-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Collections will be loaded here -->
            </div>

            <!-- Load More Button -->
            <!-- <div class="text-center mt-12">
                <button class="px-8 py-3 border-2 border-red-600 text-red-600 rounded-full font-semibold hover:bg-red-50 transition-colors">
                    <i class="fas fa-sync-alt mr-2"></i>
                    Muat Lebih Banyak
                </button>
            </div> -->
        </div>

        <!-- Ticket Prices -->
        <div class="ticket-card p-8 mt-10 shadow-2xl relative z-10">
            <div class="relative z-20">
                <div class="flex items-center mb-8">
                    <div class="w-12 h-12 rounded-xl bg-white/20 backdrop-blur-sm flex items-center justify-center mr-4 border border-white/30">
                        <i class="fas fa-ticket-alt text-2xl text-white"></i>
                    </div>
                    <h3 class="font-serif text-2xl text-white">Harga Tiket</h3>
                </div>
                <div id="sidebar-ticket-container" class="space-y-4">
                </div>
                <!-- <div class="mt-8 pt-6 border-t border-white/20">
                    <a href="#" class="inline-flex items-center text-white/80 hover:text-white text-sm transition-colors">
                        <i class="fas fa-shopping-cart mr-2"></i>
                        Pesan Tiket Online
                        <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                </div> -->
            </div>
        </div>
    </div>

    <!-- Footer Wave -->
    <div class="footer-wave">
        <svg data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120" preserveAspectRatio="none">
            <path d="M321.39,56.44c58-10.79,114.16-30.13,172-41.86,82.39-16.72,168.19-17.73,250.45-.39C823.78,31,906.67,72,985.66,92.83c70.05,18.48,146.53,26.09,214.34,3V0H0V27.35A600.21,600.21,0,0,0,321.39,56.44Z" class="shape-fill"></path>
        </svg>
    </div>

    <!-- Footer -->
    <footer class="modern-footer pt-20 pb-8 relative">
        <div class="container mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 mb-12">

                <div>
                    <div class="flex items-center mb-8">
                        <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-red-600 to-orange-500 flex items-center justify-center shadow-xl mr-6">
                            <i class="fas fa-theater-masks text-white text-2xl"></i>
                        </div>
                        <div>
                            <h3 class="text-3xl font-bold text-white mb-1">Museum Wayang</h3>
                            <p class="text-gray-400">Indonesia Heritage</p>
                        </div>
                    </div>
                    <p class="text-gray-400 mb-8 max-w-md leading-relaxed">
                        Museum Wayang adalah institusi budaya yang didedikasikan untuk melestarikan, mempelajari, dan mempromosikan seni pewayangan tradisional Indonesia sebagai warisan budaya dunia.
                    </p>


                    <div class="flex space-x-4">
                        <a href="#" class="w-12 h-12 rounded-xl bg-gray-800 hover:bg-red-600 flex items-center justify-center text-white transition-all hover:-translate-y-1">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="w-12 h-12 rounded-xl bg-gray-800 hover:bg-red-600 flex items-center justify-center text-white transition-all hover:-translate-y-1">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="w-12 h-12 rounded-xl bg-gray-800 hover:bg-red-600 flex items-center justify-center text-white transition-all hover:-translate-y-1">
                            <i class="fab fa-youtube"></i>
                        </a>
                        <a href="#" class="w-12 h-12 rounded-xl bg-gray-800 hover:bg-red-600 flex items-center justify-center text-white transition-all hover:-translate-y-1">
                            <i class="fab fa-tiktok"></i>
                        </a>
                    </div>
                </div>


                <div class="grid grid-cols-1 sm:grid-cols-3 gap-8">

                    <div>
                        <h4 class="text-white font-bold text-lg mb-6 pb-2 border-b border-gray-700">Navigasi</h4>
                        <ul class="space-y-3">
                            <li><a href="<?= base_url('/') ?>" class="text-gray-400 hover:text-white transition-colors flex items-center group">
                                    <i class="fas fa-home mr-3 text-red-500 group-hover:translate-x-1 transition-transform"></i>
                                    Beranda
                                </a></li>
                            <li><a href="<?= base_url('koleksi') ?>" class="text-gray-400 hover:text-white transition-colors flex items-center group">
                                    <i class="fas fa-images mr-3 text-red-500 group-hover:translate-x-1 transition-transform"></i>
                                    Koleksi
                                </a></li>
                            <li><a href="<?= base_url('kunjungan') ?>" class="text-gray-400 hover:text-white transition-colors flex items-center group">
                                    <i class="fas fa-calendar-alt mr-3 text-red-500 group-hover:translate-x-1 transition-transform"></i>
                                    Kunjungan
                                </a></li>
                            <li><a href="<?= base_url('tentang') ?>" class="text-gray-400 hover:text-white transition-colors flex items-center group">
                                    <i class="fas fa-info-circle mr-3 text-red-500 group-hover:translate-x-1 transition-transform"></i>
                                    Tentang Kami
                                </a></li>
                        </ul>
                    </div>


                    <div>
                        <h4 class="text-white font-bold text-lg mb-6 pb-2 border-b border-gray-700">Kategori</h4>
                        <ul class="space-y-3">
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Wayang Kulit</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Wayang Golek</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Wayang Orang</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Wayang Beber</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Wayang Klitik</a></li>
                        </ul>
                    </div>


                    <div>
                        <h4 class="text-white font-bold text-lg mb-6 pb-2 border-b border-gray-700">Layanan</h4>
                        <ul class="space-y-3">
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Pemesanan Tiket</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Tur Virtual 360°</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Program Edukasi</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Penelitian & Studi</a></li>
                            <li><a href="#" class="text-gray-400 hover:text-white transition-colors">Konservasi Wayang</a></li>
                        </ul>
                    </div>
                </div>
            </div>


            <div class="pt-8 border-t border-gray-800">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="text-gray-500 text-sm mb-4 md:mb-0">
                        &copy; <?= date('Y') ?> Museum Wayang. Semua hak dilindungi undang-undang.
                    </div>
                    <div class="flex items-center space-x-6">
                        <a href="#" class="text-gray-500 hover:text-white text-sm transition-colors">Kebijakan Privasi</a>
                        <span class="text-gray-700">•</span>
                        <a href="#" class="text-gray-500 hover:text-white text-sm transition-colors">Syarat & Ketentuan</a>
                        <span class="text-gray-700">•</span>
                        <a href="#" class="text-gray-500 hover:text-white text-sm transition-colors">Peta Situs</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>


    <button class="back-to-top" id="backToTop" aria-label="Kembali ke atas">
        <i class="fas fa-chevron-up"></i>
    </button>


    <script>
        function toggleMobileMenu() {
            const menu = document.getElementById('mobileMenu');
            menu.classList.toggle('hidden');
        }
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const backToTopBtn = document.getElementById('backToTop');


            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopBtn.classList.add('visible');
                } else {
                    backToTopBtn.classList.remove('visible');
                }
            });


            backToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });
        });

        async function renderLandingPage() {
            const baseUrl = '<?= base_url() ?>';
            try {
                const resOps = await fetch(`${baseUrl}/api/operational-hours`);
                const opsData = await resOps.json();
                if (opsData.status) {
                    document.getElementById('sidebar-ops-container').innerHTML = opsData.data.map(i => `
                        <div class="flex justify-between items-center p-4 bg-gray-50 rounded-xl hover:bg-white transition-colors border border-gray-100">
                            <div>
                                <span class="font-semibold text-gray-800 block">${i.start_day} - ${i.end_day}</span>
                                <span class="text-xs text-gray-500">Buka untuk umum</span>
                            </div>
                            <div class="text-right">
                                <span class="block text-lg font-bold text-red-600">${i.time_open.substring(0,5)}</span>
                                <span class="text-xs text-gray-500">sampai</span>
                                <span class="block text-lg font-bold text-red-600">${i.time_close.substring(0,5)}</span>
                            </div>
                        </div>
                    `).join('');
                }
            } catch (e) {
                console.error("Error Jam Ops:", e);
                document.getElementById('sidebar-ops-container').innerHTML = `
                    <div class="text-center p-4 bg-gray-50 rounded-xl">
                        <i class="fas fa-exclamation-circle text-red-500 text-2xl mb-2"></i>
                        <p class="text-gray-600">Data tidak tersedia</p>
                    </div>
                `;
            }


            try {
                const resCat = await fetch(`${baseUrl}/api/categories`);
                const catData = await resCat.json();
                if (catData.status) {

                    const statCat = document.getElementById('stat-count-category');
                    if (statCat) statCat.innerText = catData.data.length + "+";
                    document.getElementById('category-list-container').innerHTML = catData.data.map(cat => `
                <div class="category-card card-hover p-6 group">
                    <div class="flex items-center">
                        <div class="category-icon w-14 h-14 flex items-center justify-center mr-4">
                            <i class="fas fa-mask text-xl"></i>
                        </div>
                        <div class="flex-1">
                            <h4 class="font-bold text-xl text-gray-900 group-hover:text-red-600 transition-colors">${cat.name}</h4>
                            <p class="text-sm text-gray-600 mt-1">Eksplorasi koleksi ${cat.name}</p>
                        </div>
                        <div class="opacity-0 group-hover:opacity-100 transition-opacity">
                            <i class="fas fa-arrow-right text-red-600 text-xl"></i>
                        </div>
                    </div>
                </div>
            `).join('');
                }
            } catch (e) {
                console.error("Error Kategori:", e);
            }


            try {
                const resTix = await fetch(`${baseUrl}/api/ticket-prices`);
                const tixData = await resTix.json();
                if (tixData.status) {
                    document.getElementById('sidebar-ticket-container').innerHTML = tixData.data.map(t => `
                        <div class="bg-white/10 backdrop-blur-sm p-4 rounded-xl border border-white/20 hover:bg-white/20 transition-colors">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-white font-semibold">${t.visitor_category_name}</span>
                                <span class="text-xs text-white/70">${t.start_day} - ${t.end_day}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-white/80 text-sm">Tiket Masuk</span>
                                <span class="text-2xl font-bold text-white">
                                    Rp${parseInt(t.price).toLocaleString('id-ID')}
                                </span>
                            </div>
                        </div>
                    `).join('');
                }
            } catch (e) {
                console.error("Error Tiket:", e);
            }


            try {
                const resCol = await fetch(`${baseUrl}/api/collections`);
                const colData = await resCol.json();
                if (colData.status) {
                    const statCol = document.getElementById('stat-count-collection');
                    if (statCol) statCol.innerText = colData.data.length;
                    document.getElementById('collection-grid-container').innerHTML = colData.data.map(v => `
                <div class="collection-card card-hover group h-full flex flex-col bg-white rounded-3xl overflow-hidden shadow-sm border border-gray-100">
                    <div class="relative overflow-hidden aspect-[4/3]">
                        <img src="${baseUrl}/uploads/collections/${v.image}" 
                            class="collection-image w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                        
                        <div class="collection-overlay absolute inset-0 flex items-end p-6 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <div class="translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                <span class="inline-block px-3 py-1 bg-red-600 text-white text-[10px] font-bold rounded-full mb-2 uppercase tracking-wider">
                                    ${v.category_name}
                                </span>
                                <h4 class="text-white text-xl font-bold font-serif">${v.name}</h4>
                            </div>
                        </div>
                        
                        ${v.video_url ? `
                            <button onclick="openVideoModal('${v.video_url}')" 
                            class="absolute top-4 right-4 w-12 h-12 bg-white/90 backdrop-blur-sm rounded-full flex items-center justify-center text-red-600 shadow-lg transform scale-0 group-hover:scale-100 transition-all duration-300 hover:bg-red-600 hover:text-white">
                                <i class="fas fa-play ml-1"></i>
                            </button>
                        ` : ''}
                    </div>
                    
                    <div class="p-6 flex-1 flex flex-col text-left">
                        <h4 class="font-bold text-xl text-gray-900 mb-3 group-hover:text-red-600 transition-colors">${v.name}</h4>
                        <p class="text-gray-500 text-sm line-clamp-3 mb-6 leading-relaxed flex-1">${v.desc}</p>
                        
                        <div class="flex items-center justify-between pt-4 border-t border-gray-50">
                            <span class="text-xs font-semibold text-gray-400 flex items-center italic">
                                <i class="fas fa-tag mr-2 text-red-500"></i>
                                ${v.category_name}
                            </span>
                            ${v.video_url ? `
                                <button onclick="openVideoModal('${v.video_url}')" 
                                class="text-red-600 font-bold text-xs uppercase tracking-widest hover:text-red-700 transition-colors flex items-center">
                                    Tonton Video <i class="fas fa-arrow-right ml-2 text-[10px]"></i>
                                </button>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `).join('');
                }
            } catch (e) {
                console.error("Error Koleksi:", e);
            }
        }

        document.addEventListener('DOMContentLoaded', renderLandingPage);


        const backToTopBtn = document.getElementById('backToTop');
        if (backToTopBtn) {
            backToTopBtn.classList.add('visible');
            backToTopBtn.style.opacity = '0';
            backToTopBtn.style.visibility = 'hidden';
            backToTopBtn.style.transform = 'translateY(20px)';
            backToTopBtn.style.transition = 'all 0.4s ease';
        }


        function getYoutubeId(url) {
            const regExp = /^.*(youtu.be\/|v\/|u\/\w\/|embed\/|watch\?v=|\&v=)([^#\&\?]*).*/;
            const match = url.match(regExp);
            return (match && match[2].length === 11) ? match[2] : null;
        }


        function openVideoModal(url) {
            const videoId = getYoutubeId(url);
            if (videoId) {
                const modal = document.getElementById('videoModal');
                const player = document.getElementById('youtubePlayer');
                const content = document.getElementById('modalContent');


                player.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`;


                modal.classList.remove('hidden');
                modal.classList.add('flex');


                setTimeout(() => {
                    content.classList.remove('scale-95');
                    content.classList.add('scale-100');
                }, 10);


                document.body.style.overflow = 'hidden';
            } else {
                alert("Link video tidak valid atau bukan YouTube.");
            }
        }

        function closeVideoModal() {
            const modal = document.getElementById('videoModal');
            const player = document.getElementById('youtubePlayer');
            const content = document.getElementById('modalContent');
            content.classList.remove('scale-100');
            content.classList.add('scale-95');

            setTimeout(() => {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
                player.src = "";
                document.body.style.overflow = 'auto';
            }, 200);
        }


        document.getElementById('videoModal').addEventListener('click', function(e) {
            if (e.target === this) closeVideoModal();
        });
    </script>
    <div id="videoModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/90 p-4 backdrop-blur-sm transition-all duration-300">
        <button onclick="closeVideoModal()" class="absolute top-6 right-6 text-white/70 hover:text-white transition-colors">
            <i class="fas fa-times text-4xl"></i>
        </button>

        <div class="w-full max-w-4xl aspect-video bg-black rounded-2xl overflow-hidden shadow-2xl scale-95 transition-transform duration-300" id="modalContent">
            <iframe id="youtubePlayer" class="w-full h-full" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
        </div>
    </div>
</body>

</html>