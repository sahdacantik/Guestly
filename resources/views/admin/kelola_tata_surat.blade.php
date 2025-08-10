<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Tata Surat</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: whitesmoke;
            color: #333;
            min-height: 100vh;
        }

        .header {
            background: white;
            padding: 12px 24px;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            width: 100%;
            height: 60px;
            display: flex;
            align-items: center;
        }

        .header-content-wrapper {
            max-width: 1200px;
            margin: 0 auto;
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .back-btn {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #333;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: color 0.3s ease;
            border-radius: 4px;
        }

        .back-btn:hover {
            background-color: #f0f0f0;
        }

        .logo-box {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .logo-box img {
            width: 36px;
            height: 36px;
            border-radius: 6px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .admin-text {
            color: #333;
            font-size: 16px;
            font-weight: 500;
        }

        .profile-icon,
        .info-icon {
            width: 36px;
            height: 36px;
            background-color: transparent;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            border: 1px solid #e0e0e0;
            transition: all 0.2s ease;
        }

        .profile-icon:hover,
        .info-icon:hover {
            background-color: #f5f5f5;
            border-color: #d0d0d0;
        }

        .profile-icon img,
        .info-icon img {
            width: 20px;
            height: 20px;
            opacity: 0.7;
        }

        .main-content {
            padding: 140px 30px 40px 30px; /* Added top padding for fixed header */
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }

        .page-title {
            font-size: 36px;
            font-weight: 400;
            margin-bottom: 15px;
            color: #333;
            position: relative;
            display: inline-block;
        }

        .page-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: #333;
        }

        .menu-container {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 80px;
            flex-wrap: wrap;
        }

        .menu-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 30px;
            width: 400px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .menu-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            border-color: #007bff;
        }

        .card-header {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            margin-bottom: 15px;
        }

        .card-icon {
            width: 80px;
            height: 80px;
            flex-shrink: 0;
            position: relative;
        }

        .document-stack {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .document {
            position: absolute;
            width: 50px;
            height: 60px;
            background: #3498db;
            border-radius: 4px;
            border: 2px solid #2980b9;
        }

        .document-1 {
            top: 0;
            left: 0;
            z-index: 3;
        }

        .document-2 {
            top: 8px;
            left: 8px;
            z-index: 2;
            background: #e67e22;
            border-color: #d35400;
        }

        .document-3 {
            top: 16px;
            left: 16px;
            z-index: 1;
            background: #95a5a6;
            border-color: #7f8c8d;
        }

        .document::before {
            content: '';
            position: absolute;
            top: 8px;
            left: 6px;
            right: 6px;
            height: 2px;
            background: rgba(255,255,255,0.7);
            border-radius: 1px;
        }

        .document::after {
            content: '';
            position: absolute;
            top: 16px;
            left: 6px;
            right: 10px;
            height: 2px;
            background: rgba(255,255,255,0.5);
            border-radius: 1px;
        }

        .checkmark {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 24px;
            height: 24px;
            background: #27ae60;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 4;
        }

        .checkmark::before {
            content: '✓';
            color: white;
            font-size: 14px;
            font-weight: bold;
        }

        .card-content {
            text-align: left;
            flex: 1;
        }

        .card-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
            margin-bottom: 12px;
        }

        .card-description {
            font-size: 15px;
            color: #666;
            line-height: 1.5;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                padding: 10px 15px;
            }
            
            .main-content {
                padding: 120px 20px 30px 20px; /* Adjusted for mobile */
            }
            
            .menu-container {
                flex-direction: column;
                align-items: center;
                gap: 20px;
            }

            .menu-card {
                width: 90%;
                max-width: 400px;
            }

            .page-title {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .card-header {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .card-content {
                text-align: center;
            }

            .card-icon {
                width: 60px;
                height: 60px;
            }

            .document {
                width: 40px;
                height: 48px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content-wrapper">
            <div class="header-left">
                <button class="back-btn" onclick="goBack()">←</button> 
                <div class="logo-box">
                    <img src="{{ asset('images/logo_bogor.svg') }}" alt="Logo Bogor">
                </div>
            </div>
            <div class="header-right">
                <span class="admin-text">Admin</span>
                <div class="profile-icon" onclick="navigateTo('profile')">
                    <img src="{{ asset('images/profile.svg') }}" alt="Profil Pengguna">
                </div>
                <div class="info-icon" onclick="navigateTo('notifikasi')">
                    <img src="{{ asset('images/icon_detail.svg') }}" alt="Informasi">
                </div>
            </div>
        </div>
    </div>

    <main class="main-content">
        <h1 class="page-title">Kelola Tata Surat</h1>
        <div class="menu-container">
            <div class="menu-card" onclick="handleCardClick('undangan_dikirim')">
                <div class="card-header">
                    <div class="card-icon">
                        <div class="document-stack">
                            <div class="document document-3"></div>
                            <div class="document document-2"></div>
                            <div class="document document-1"></div>
                            <div class="checkmark"></div>
                        </div>
                    </div>
                    <div class="card-content">
                        <h2 class="card-title">Undangan Dikirim</h2>
                        <p class="card-description">
                            Untuk mengelola surat keluar berupa undangan kepada pihak eksternal
                        </p>
                    </div>
                </div>
            </div>

            <div class="menu-card" onclick="handleCardClick('balasan')">
                <div class="card-header">
                    <div class="card-icon">
                        <div class="document-stack">
                            <div class="document document-3"></div>
                            <div class="document document-2"></div>
                            <div class="document document-1"></div>
                            <div class="checkmark"></div>
                        </div>
                    </div>
                    <div class="card-content">
                        <h2 class="card-title">Surat Balasan Masuk</h2>
                        <p class="card-description">
                            Untuk mencatat dan mengelola surat masuk berupa balasan atau respon dari undangan yang telah dikirim, apakah mereka akan hadir atau tidak hadir
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        // NEW: Function to go back in browser history
        function goBack() {
            window.history.back();
        }

        function handleCardClick(type) {
            console.log(`Navigating to ${type} page`);
            
            // Add visual feedback
            event.currentTarget.style.transform = 'scale(0.98)';
            setTimeout(() => {
                event.currentTarget.style.transform = '';
            }, 150);

            // Ubah bagian ini untuk navigasi sebenarnya
            switch(type) {
                case 'undangan_dikirim':
                    window.location.href = 'admin.undangan_dikirim'; // Ini akan mengarahkan ke URL /undangan_dikirim
                    break;
                case 'balasan':
                    window.location.href = 'admin.surat_balasan'; // Ini akan mengarahkan ke URL /surat_balasan
                    break;
            }
        }

        // Add keyboard navigation
        document.addEventListener('keydown', function(e) {
            const cards = document.querySelectorAll('.menu-card');
            const focusedElement = document.activeElement;
            
            if (e.key === 'Enter' && focusedElement.classList.contains('menu-card')) {
                focusedElement.click();
            }
        });

        // Make cards focusable for accessibility
        document.querySelectorAll('.menu-card').forEach(card => {
            card.setAttribute('tabindex', '0');
            card.setAttribute('role', 'button');
        });

        // Add loading animation on page load
        window.addEventListener('load', function() {
            const cards = document.querySelectorAll('.menu-card');
            cards.forEach((card, index) => {
                card.style.opacity = '0';
                card.style.transform = 'translateY(20px)';
                
                setTimeout(() => {
                    card.style.transition = 'all 0.5s ease';
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 200);
            });
        });

        // Existing navigateTo function (ensure it's still defined if needed elsewhere)
        function navigateTo(page) {
            const routes = {
                profile: '/profile', // Example static route
                notifikasi: '/notifikasi' // Example static route
            };
            window.location.href = routes[page] || '/'; // Fallback to root if route not found
        }
    </script>
</body>
</html>