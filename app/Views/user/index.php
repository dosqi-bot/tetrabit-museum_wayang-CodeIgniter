<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Museum Wayang - Mahakarya Warisan Budaya</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        .modern-footer {
            background: linear-gradient(180deg, #222 0%, #111 100%);
            color: #ccc;
            padding: 50px 0 20px;
            position: relative;
            border-top: 3px solid #dd4814;
            margin-top: auto;
        }

        .modern-footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, #dd4814, transparent);
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            position: relative;
        }

        .footer-main {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 50px;
            margin-bottom: 40px;
        }

        .footer-brand {
            display: flex;
            flex-direction: column;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
        }

        .logo-container i {
            font-size: 2.5rem;
            color: #dd4814;
            background: rgba(221, 72, 20, 0.1);
            padding: 15px;
            border-radius: 12px;
        }

        .logo-text {
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            letter-spacing: 0.5px;
        }

        .footer-description {
            font-size: 0.95rem;
            line-height: 1.6;
            color: #aaa;
            margin-bottom: 25px;
        }

        .social-links {
            display: flex;
            gap: 15px;
        }

        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ccc;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-link:hover {
            background: #dd4814;
            color: white;
            transform: translateY(-3px);
        }

        .footer-links {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .link-group {
            display: flex;
            flex-direction: column;
        }

        .link-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: white;
            margin-bottom: 20px;
            position: relative;
            padding-bottom: 10px;
        }

        .link-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 40px;
            height: 2px;
            background: #dd4814;
        }

        .footer-link {
            color: #bbb;
            text-decoration: none;
            font-size: 0.9rem;
            padding: 8px 0;
            transition: all 0.3s ease;
            position: relative;
            padding-left: 0;
        }

        .footer-link:hover {
            color: #dd4814;
            padding-left: 10px;
        }

        .footer-link::before {
            content: '→';
            position: absolute;
            left: -15px;
            opacity: 0;
            transition: all 0.3s ease;
            color: #dd4814;
        }

        .footer-link:hover::before {
            left: 0;
            opacity: 1;
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 25px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            flex-wrap: wrap;
            gap: 20px;
        }

        .copyright {
            font-size: 0.85rem;
            color: #888;
        }

        .footer-extra {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .extra-link {
            color: #aaa;
            text-decoration: none;
            font-size: 0.8rem;
            transition: color 0.3s ease;
        }

        .extra-link:hover {
            color: #dd4814;
        }

        .separator {
            color: #666;
            font-size: 0.8rem;
        }

        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #dd4814;
            color: white;
            border: none;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            visibility: hidden;
            transform: translateY(20px);
            transition: all 0.4s ease;
            box-shadow: 0 5px 20px rgba(221, 72, 20, 0.3);
            z-index: 1000;
        }

        .back-to-top.visible {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .back-to-top:hover {
            background: #ff6b35;
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(221, 72, 20, 0.4);
        }

        /* Responsive Design */
        @media (max-width: 992px) {
            .footer-main {
                grid-template-columns: 1fr;
                gap: 40px;
            }

            .footer-links {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .footer-links {
                grid-template-columns: 1fr;
                gap: 30px;
            }

            .footer-bottom {
                flex-direction: column;
                text-align: center;
            }

            .back-to-top {
                bottom: 20px;
                right: 20px;
                width: 45px;
                height: 45px;
            }
        }

        @media (max-width: 480px) {
            .footer-container {
                padding: 0 15px;
            }

            .logo-container i {
                font-size: 2rem;
                padding: 12px;
            }

            .logo-text {
                font-size: 1.2rem;
            }
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
        }

        .font-serif {
            font-family: 'Playfair Display', serif;
        }

        /* Smooth Scroll */
        html {
            scroll-behavior: smooth;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }

        ::-webkit-scrollbar-thumb {
            background: #dd4814;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-gray-50">

    <nav class="sticky top-0 z-50 bg-white shadow-md border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="bg-[#dd4814] p-2 rounded-lg text-white">
                    <i class="fas fa-theater-masks text-xl"></i>
                </div>
                <span class="text-xl font-bold text-gray-800 tracking-tight">Museum Wayang</span>
            </div>
            <div class="hidden md:flex items-center gap-8">
                <a href="<?= base_url('/') ?>" class="text-[#dd4814] font-semibold border-b-2 border-[#dd4814] pb-1">Beranda</a>
                <a href="#eksplorasi" class="text-gray-600 hover:text-[#dd4814] transition">Kategori</a>
                <a href="#koleksi" class="text-gray-600 hover:text-[#dd4814] transition">Koleksi</a>
                <a href="<?= base_url('login') ?>" class="bg-[#dd4814] text-white px-6 py-2 rounded-full font-semibold hover:bg-orange-700 transition shadow-lg shadow-orange-200">Admin Login</a>
            </div>
        </div>
    </nav>

    <div class="relative h-[550px] flex items-center justify-center text-center text-white overflow-hidden shadow-2xl">
        <img src="https://images.unsplash.com/photo-1583244532610-2ca22477182b?q=80&w=2070" class="absolute inset-0 w-full h-full object-cover" alt="Hero Wayang">
        <div class="absolute inset-0 bg-gradient-to-b from-black/70 via-black/40 to-[#dd4814]/40"></div>
        <div class="relative z-10 px-6">
            <h1 class="font-serif text-5xl md:text-7xl text-[#c5a059] mb-6 drop-shadow-lg">Mahakarya Warisan Budaya</h1>
            <p class="text-lg md:text-2xl max-w-3xl mx-auto font-light mb-10 leading-relaxed">Jelajahi keajaiban karakter wayang dan rasakan pengalaman filosofis di jantung Jakarta.</p>
            <a href="#eksplorasi" class="inline-block bg-[#dd4814] hover:bg-orange-700 text-white px-10 py-4 rounded-full font-bold text-lg transition transform hover:scale-105 shadow-xl">Mulai Eksplorasi</a>
        </div>
    </div>

    <div class="container mx-auto px-4 lg:px-6 py-12">
        <div class="flex flex-col lg:flex-row gap-12">

            <div class="flex-1">
                <h2 class="font-serif text-3xl text-gray-800 mb-8 border-l-4 border-[#dd4814] pl-5" id="eksplorasi">Jenis & Kategori Wayang</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6" id="category-list-container">
                    <div class="animate-pulse bg-white h-32 rounded-2xl shadow-sm"></div>
                    <div class="animate-pulse bg-white h-32 rounded-2xl shadow-sm"></div>
                </div>
            </div>

            <div class="lg:w-1/3 space-y-10">
                <div class="bg-white p-8 rounded-3xl shadow-sm border border-gray-100 border-t-4 border-[#dd4814]">
                    <h3 class="font-serif text-2xl text-gray-800 mb-6 flex items-center">
                        <span class="mr-4 text-[#dd4814]"><i class="fas fa-clock"></i></span> Jam Operasional
                    </h3>
                    <div id="sidebar-ops-container" class="space-y-4">
                    </div>
                </div>

                <div class="bg-[#dd4814] p-8 rounded-3xl shadow-xl text-white relative overflow-hidden">
                    <div class="absolute -right-10 -top-10 w-32 h-32 bg-white/10 rounded-full"></div>
                    <h3 class="font-serif text-2xl mb-6 flex items-center">
                        <span class="mr-4"><i class="fas fa-ticket-alt"></i></span> Harga Tiket Masuk
                    </h3>
                    <div id="sidebar-ticket-container" class="space-y-4">
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-24" id="koleksi">
            <header class="text-center mb-16">
                <h2 class="font-serif text-4xl text-gray-800 mb-4">Eksplorasi Koleksi Wayang</h2>
                <div class="w-24 h-1 bg-[#dd4814] mx-auto mb-4"></div>
                <p class="text-gray-500 text-lg">Daftar lengkap koleksi museum yang dikelola secara digital</p>
            </header>

            <div id="collection-grid-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            </div>
        </div>
    </div>

    <footer class="modern-footer">
        <div class="footer-container">
            <div class="footer-main">
                <div class="footer-brand">
                    <div class="logo-container">
                        <i class="fas fa-theater-masks"></i>
                        <span class="logo-text">Museum Wayang</span>
                    </div>
                    <p class="footer-description">
                        Melestarikan warisan budaya wayang Indonesia melalui teknologi modern.
                    </p>
                    <div class="social-links">
                        <a href="#" class="social-link" aria-label="Facebook">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Instagram">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="Twitter">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="#" class="social-link" aria-label="YouTube">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>

                <div class="footer-links">
                    <div class="link-group">
                        <h4 class="link-title">Navigasi</h4>
                        <a href="<?= base_url('/') ?>" class="footer-link">Beranda</a>
                        <a href="<?= base_url('koleksi') ?>" class="footer-link">Koleksi</a>
                        <a href="<?= base_url('kunjungan') ?>" class="footer-link">Kunjungan</a>
                        <a href="<?= base_url('tentang') ?>" class="footer-link">Tentang Kami</a>
                    </div>

                    <div class="link-group">
                        <h4 class="link-title">Kategori Wayang</h4>
                        <a href="#" class="footer-link">Wayang Kulit</a>
                        <a href="#" class="footer-link">Wayang Golek</a>
                        <a href="#" class="footer-link">Wayang Orang</a>
                        <a href="#" class="footer-link">Wayang Beber</a>
                    </div>

                    <div class="link-group">
                        <h4 class="link-title">Layanan</h4>
                        <a href="#" class="footer-link">Pemesanan Tiket</a>
                        <a href="#" class="footer-link">Tur Virtual</a>
                        <a href="#" class="footer-link">Edukasi</a>
                        <a href="#" class="footer-link">Kontak</a>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="copyright">
                    &copy; <?= date('Y') ?> Museum Wayang. Semua hak dilindungi.
                </div>
                <div class="footer-extra">
                    <a href="#" class="extra-link">Kebijakan Privasi</a>
                    <span class="separator">•</span>
                    <a href="#" class="extra-link">Syarat & Ketentuan</a>
                    <span class="separator">•</span>
                    <a href="#" class="extra-link">Peta Situs</a>
                </div>
            </div>

            <!-- Back to Top Button -->
            <button class="back-to-top" id="backToTop" aria-label="Kembali ke atas">
                <i class="fas fa-chevron-up"></i>
            </button>
        </div>
    </footer>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const backToTopBtn = document.getElementById('backToTop');

            // Show/hide back to top button
            window.addEventListener('scroll', function() {
                if (window.pageYOffset > 300) {
                    backToTopBtn.classList.add('visible');
                } else {
                    backToTopBtn.classList.remove('visible');
                }
            });

            // Back to top functionality
            backToTopBtn.addEventListener('click', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Current year for copyright
            const yearSpan = document.getElementById('currentYear');
            if (yearSpan) {
                yearSpan.textContent = new Date().getFullYear();
            }
        });
        async function renderLandingPage() {
            const baseUrl = '<?= base_url() ?>';

            // 1. Render Jam Operasional
            try {
                const resOps = await fetch(`${baseUrl}/api/operational-hours`);
                const opsData = await resOps.json();
                if (opsData.status) {
                    document.getElementById('sidebar-ops-container').innerHTML = opsData.data.map(i => `
                        <div class="flex justify-between items-center border-b border-gray-50 pb-3">
                            <span class="text-sm font-semibold text-gray-700">${i.start_day} - ${i.end_day}</span>
                            <span class="text-[#dd4814] font-bold text-sm bg-orange-50 px-3 py-1 rounded-lg">${i.time_open.substring(0,5)} - ${i.time_close.substring(0,5)} WIB</span>
                        </div>
                    `).join('');
                }
            } catch (e) {
                console.error("Error Jam Ops:", e);
            }

            // 2. Render Kategori
            try {
                const resCat = await fetch(`${baseUrl}/api/categories`);
                const catData = await resCat.json();
                if (catData.status) {
                    document.getElementById('category-list-container').innerHTML = catData.data.map(cat => `
                        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex items-center group hover:border-[#dd4814] transition-all hover:-translate-y-1">
                            <div class="bg-orange-50 text-[#dd4814] w-12 h-12 flex items-center justify-center rounded-xl mr-4 group-hover:bg-[#dd4814] group-hover:text-white transition text-xl">📁</div>
                            <div>
                                <h4 class="font-bold text-gray-900 group-hover:text-[#dd4814]">${cat.name}</h4>
                                <p class="text-xs text-gray-400">Jelajahi jenis wayang ${cat.name}</p>
                            </div>
                        </div>
                    `).join('');
                }
            } catch (e) {
                console.error("Error Kategori:", e);
            }

            // 3. Render Harga Tiket
            try {
                const resTix = await fetch(`${baseUrl}/api/ticket-prices`);
                const tixData = await resTix.json();
                if (tixData.status) {
                    document.getElementById('sidebar-ticket-container').innerHTML = tixData.data.map(t => `
                        <div class="bg-white/10 p-4 rounded-2xl flex justify-between items-center backdrop-blur-md border border-white/20 shadow-lg">
                            <div>
                                <span class="block text-xs uppercase font-black tracking-widest opacity-80">${t.visitor_category_name}</span>
                                <span class="text-[10px] italic opacity-60">${t.start_day} - ${t.end_day}</span>
                            </div>
                            <span class="font-black text-lg">Rp ${parseInt(t.price).toLocaleString('id-ID')}</span>
                        </div>
                    `).join('');
                }
            } catch (e) {
                console.error("Error Tiket:", e);
            }

            // 4. Render Koleksi Lengkap
            try {
                const resCol = await fetch(`${baseUrl}/api/collections`);
                const colData = await resCol.json();
                if (colData.status) {
                    document.getElementById('collection-grid-container').innerHTML = colData.data.map(v => `
                        <div class="bg-white rounded-3xl shadow-sm border border-gray-100 overflow-hidden flex flex-col group hover:shadow-2xl transition duration-500">
                            <div class="relative h-56 overflow-hidden">
                                <img src="${baseUrl}/uploads/collections/${v.image}" class="w-full h-full object-cover group-hover:scale-110 transition duration-700">
                                ${v.video_url ? `
                                    <a href="${v.video_url}" target="_blank" class="absolute inset-0 bg-black/40 flex items-center justify-center opacity-0 group-hover:opacity-100 transition duration-300">
                                        <span class="bg-white/90 p-5 rounded-full text-[#dd4814] shadow-xl transform scale-75 group-hover:scale-100 transition duration-500">▶️</span>
                                    </a>
                                ` : ''}
                                <div class="absolute top-4 left-4">
                                    <span class="bg-white/90 backdrop-blur px-3 py-1 rounded-full text-[10px] font-bold text-[#dd4814] uppercase shadow-sm">${v.category_name}</span>
                                </div>
                            </div>
                            <div class="p-7 flex-1 flex flex-col">
                                <h4 class="font-serif text-xl text-gray-900 mb-3 group-hover:text-[#dd4814] transition">${v.name}</h4>
                                <p class="text-sm text-gray-500 line-clamp-3 mb-6 leading-relaxed">${v.desc}</p>
                                <div class="pt-5 border-t border-gray-50 mt-auto">
                                    <a href="${v.video_url || '#'}" target="_blank" class="text-[#dd4814] text-xs font-black tracking-widest flex items-center hover:translate-x-2 transition duration-300 uppercase">
                                        ${v.video_url ? 'Tonton Edukasi' : 'Pelajari Detail'} 
                                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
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
    </script>

</body>

</html>