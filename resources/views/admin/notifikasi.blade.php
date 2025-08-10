<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifikasi</title>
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
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 140px 30px 40px 30px;
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }

        .notification-icon {
            width: 120px;
            height: 120px;
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .bell-icon {
            width: 100px;
            height: 100px;
            background: #8b9c7a;
            border-radius: 50% 50% 50% 50% / 60% 60% 40% 40%;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .bell-icon::before {
            content: '';
            position: absolute;
            top: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 20px;
            height: 15px;
            background: #8b9c7a;
            border-radius: 10px 10px 0 0;
        }

        .bell-icon::after {
            content: '';
            position: absolute;
            bottom: -12px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 8px;
            background: #8b9c7a;
            border-radius: 50%;
        }

        .notification-title {
            font-size: 2.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
        }

        .notification-subtitle {
            font-size: 1.2rem;
            color: #7f8c8d;
            font-weight: 400;
            line-height: 1.6;
            max-width: 600px;
        }

        /* Animation */
        .bell-icon {
            animation: bellSway 3s infinite ease-in-out;
        }

        @keyframes bellSway {
            0%, 100% {
                transform: rotate(0deg);
            }
            25% {
                transform: rotate(-10deg);
            }
            75% {
                transform: rotate(10deg);
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header {
                padding: 15px 20px;
            }

            .header-content-wrapper {
                flex-direction: row;
                justify-content: space-between;
            }

            .admin-text {
                font-size: 20px;
            }

            .main-content {
                padding: 30px 20px;
            }

            .notification-title {
                font-size: 1.8rem;
            }

            .notification-subtitle {
                font-size: 1.1rem;
            }

            .notification-icon {
                width: 100px;
                height: 100px;
                margin-bottom: 25px;
            }

            .bell-icon {
                width: 80px;
                height: 80px;
            }
        }

        @media (max-width: 480px) {
            .notification-title {
                font-size: 1.5rem;
            }

            .notification-subtitle {
                font-size: 1rem;
            }

            .header-right {
                gap: 10px;
            }

            .profile-icon,
            .info-icon {
                width: 40px;
                height: 40px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content-wrapper">
            <div class="header-left">
                <button class="back-btn" onclick="window.history.back()">&#x2190;</button> 
                <div class="logo-box">
                    <img src="{{ asset('images/logo_bogor.svg') }}" alt="Logo Bogor">
                </div>
            </div>
            <div class="header-right">
                <span class="admin-text">Admin</span>
                <div class="profile-icon" onclick="navigateTo('profile')">
                    <img src="{{ asset('images/profile.svg') }}" alt="Profil Pengguna">
                </div>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="notification-icon">
            <div class="bell-icon"></div>
        </div>
        
        <h1 class="notification-title">Belum Ada Notifikasi</h1>
        <p class="notification-subtitle">Kami akan memberi tahu Anda jika ada informasi terbaru!</p>
    </div>

    <script>
        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                // Fallback jika tidak ada history
                window.location.href = '/dashboard'; // atau halaman utama
            }
        }

        function navigateTo(page) {
            switch(page) {
                case 'profile':
                    window.location.href = '/profile';
                    break;
                case 'info':
                    alert('Navigasi ke halaman informasi');
                    // window.location.href = '/info';
                    break;
                default:
                    console.log('Navigasi tidak dikenali:', page);
            }
        }

        // Optional: Add some interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Add click effect to bell icon
            const bellIcon = document.querySelector('.bell-icon');
            
            bellIcon.addEventListener('click', function() {
                this.style.animation = 'none';
                setTimeout(() => {
                    this.style.animation = 'bellSway 1s ease-in-out';
                }, 100);
            });

            // Resume normal animation after manual click
            setTimeout(() => {
                bellIcon.style.animation = 'bellSway 3s infinite ease-in-out';
            }, 1100);
        });
    </script>
</body>
</html>