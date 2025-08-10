<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guestly</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: white;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* The container now only centers the main content area */
        .container {
            max-width: 1000px; /* Limits the width of the content inside */
            margin: 0 auto;
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            /* Added for full width */
            width: 100%; /* Make header full width */
            position: sticky; /* Optional: Make header sticky at the top */
            top: 0;
            z-index: 1000; /* Ensure it's above other content */
        }

        /* Header content wrapper to constrain its inner elements */
        .header-content-wrapper {
            max-width: 1000px; /* Match container width */
            margin: 0 auto;
            width: 100%; /* Allow it to take full width of its parent (header) */
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-left {
            display: flex;
            align-items: center;
        }

        .logo-box {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-box img {
            width: 82px;
            height: 72px;
        }

        .logo-text {
            font-size: 30px;
            font-weight: 700;
            color: #333;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px; /* Adjust gap between elements */
        }

        .admin-text {
            color: #333;
            font-size: 24px;
        }

        .profile-icon,
        .info-icon { /* Applied common styles to both profile and info icons */
            width: 45px;
            height: 45px;
            background-color: transparent;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 14px;
            cursor: pointer;
            border: 1px solid #ccc;
            padding: 2px;
        }

        .profile-icon img,
        .info-icon img { /* Applied common styles for images inside these icons */
            width: 100%;
            height: 100%;
            border-radius: 50%; /* For profile icon, keeps it circular. For info icon, not strictly necessary but harmless. */
            object-fit: cover;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 30px;
            justify-items: center;
            padding: 40px 10px;
            margin-bottom: 40px;
        }

        .menu-item {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 50px;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            gap: 15px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            min-width: 380px;
            max-width: 100%;
            height: 150px;
            position: relative;
            overflow: hidden;
        }

        .menu-item img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            margin-left: 20px;
        }

        .menu-text {
            font-size: 28px;
            font-weight: 600;
            color: #333;
            position: relative;
            z-index: 2;
        }

        .menu-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            background: rgba(255, 255, 255, 1);
        }

        .menu-item::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            transition: left 0.5s ease;
            z-index: 1;
        }

        .menu-item:hover::before {
            left: 100%;
        }
        
        /* New CSS for the centered third menu item */
        .menu-grid-3-items {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-wrap: wrap;
            gap: 30px;
            padding: 40px 10px;
            margin-bottom: 40px;
        }

        .footer {
            width: 100%;
            height: auto;
            display: flex;
            justify-content: space-around;
            align-items: center;
            gap: 30px;
            padding: 30px;
            background: #A9B1A0;
            border-radius: 30px 30px 0 0;
            box-shadow: 0 -8px 25px rgba(0, 0, 0, 0.1);
            margin-top: auto;
            color: white;
        }

        .footer-left {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            flex: 1;
            max-width: 300px;
        }
        
        .footer-left .contact-item {
            padding: 0;
        }

        .footer-left .contact-item img {
            width: 20px;
            height: 20px;
        }

        .footer-text-box {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: white;
            font-weight: 600;
        }

        .footer-text-box img {
            width: 20px;
            height: 20px;
            filter: invert(100%) sepia(0%) saturate(7500%) hue-rotate(180deg) brightness(120%) contrast(100%);
        }

        .footer-text-box.email {
            margin-top: 10px;
        }

        .footer-text-box.email img {
            filter: invert(100%) sepia(0%) saturate(7500%) hue-rotate(180deg) brightness(120%) contrast(100%);
        }

        .footer-middle {
            flex: 1;
            min-width: 280px;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .map-container {
            width: 400px;
            height: 200px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            background: #f0f4f8;
            position: relative;
        }

        .map-container iframe {
            width: 100%;
            height: 100%;
            border: 0; /* Add this to remove default iframe border */
        }

        .footer-right {
            display: flex;
            flex-direction: column;
            justify-content: center;
            gap: 10px;
            flex: 1;
            max-width: 300px;
            color: white;
        }

        .footer-right h3 {
            font-size: 18px;
            font-weight: 700;
            color: white;
            margin-bottom: 5px;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 0;
        }

        .contact-item img {
            width: 20px;
            height: 20px;
            object-fit: contain;
            filter: invert(100%) sepia(0%) saturate(7500%) hue-rotate(180deg) brightness(120%) contrast(100%);
        }

        .contact-item span {
            font-size: 14px;
            color: white;
            font-weight: 500;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .container {
                padding: 10px;
            }
            .menu-grid, .menu-grid-3-items {
                grid-template-columns: 1fr;
                flex-direction: column;
                padding: 0;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
                padding: 15px 10px;
            }
            .header-right {
                width: 100%;
                justify-content: flex-end;
            }

            .footer {
                flex-direction: column;
                align-items: center;
                gap: 20px;
                padding: 30px;
                border-radius: 30px 30px 0 0;
                box-shadow: 0 -8px 25px rgba(0, 0, 0, 0.1);
                text-align: center;
            }

            .footer-left,
            .footer-right {
                flex: none;
                width: 100%;
                max-width: 300px;
            }
            .footer-left {
                justify-content: center;
            }
            .footer-text-box {
                text-align: center;
            }
            .footer-left .contact-item {
                justify-content: center;
            }

            .map-container {
                height: 200px;
                width: 100%;
            }
        }

        /* Keyframes untuk animasi */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .menu-item {
            animation: fadeInUp 0.6s ease forwards;
        }

        .menu-item:nth-child(1) { animation-delay: 0.1s; }
        .menu-item:nth-child(2) { animation-delay: 0.2s; }
        .menu-item:nth-child(3) { animation-delay: 0.3s; }
        .menu-item:nth-child(4) { animation-delay: 0.4s; }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content-wrapper">
            <div class="logo-box">
                <img src="{{ asset('images/logo_bogor.svg') }}" alt="Logo Bogor">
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
    <div class="container">
        <div class="menu-grid">
            <div class="menu-item" onclick="navigateTo('agenda')">
                <img src="{{ asset('images/icon.svg') }}" alt="Agenda Icon">
                <div class="menu-text">Agenda dan Kegiatan</div>
            </div>

            <div class="menu-item" onclick="navigateTo('buku_tamu')">
                <img src="{{ asset('images/icon.svg') }}" alt="Buku Tamu Icon">
                <div class="menu-text">Buku Tamu</div>
            </div>

            <div style="grid-column: 1 / 3; display: flex; justify-content: center;">
                <div class="menu-item" onclick="navigateTo('KelolaTataSurat')">
                    <img src="{{ asset('images/icon.svg') }}" alt="Tata Surat Icon">
                    <div class="menu-text">Kelola Tata Surat</div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer">
        <div class="footer-left">
            <div class="contact-item">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23ffffff' viewBox='0 0 24 24'%3E%3Cpath d='M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z'/%3E%3C/svg%3E" alt="Clock Icon">
                <span>07.30 - 15.00</span>
            </div>
            <div class="contact-item">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23ffffff' viewBox='0 0 24 24'%3E%3Cpath d='M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z'/%3E%3C/svg%3E" alt="Email Icon">
                <span>dprdbgr@gmail.com</span>
            </div>
        </div>

        <div class="map-container">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.7845348394947!2d106.79374031477085!3d-6.550579995276635!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c5e8b4e7a339%3A0x6b8f3b0e3e2c3e2e!2sDPRD%20Kota%20Bogor!5e0!3m2!1sen!2sid!4v1678234567890!5m2!1sen!2sid"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

        <div class="footer-right">
            <div class="contact-item">
                <img src="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='%23ffffff' viewBox='0 0 24 24'%3E%3Cpath d='M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z'/%3E%3C/svg%3E" alt="Location Icon">
                <span>Jl. Pemuda No.25-29, RT.01/RW.06, Tanah Sareal, Kec. Tanah Sereal, Kota Bogor, Jawa Barat 16161</span>
            </div>
        </div>
    </div>

    <script>
    function navigateTo(page, event = null) {
        if (event && event.currentTarget) {
            const targetElement = event.currentTarget;
            targetElement.style.transform = 'scale(0.95)';
            setTimeout(() => {
                targetElement.style.transform = '';
                performNavigation(page);
            }, 150);
        } else {
            performNavigation(page);
        }
    }

    function performNavigation(page) {
        const routes = {
            agenda: '{{ route("admin.agenda") }}',
            buku_tamu: '{{ route("admin.buku_tamu") }}',
            KelolaTataSurat: '{{ route("admin.kelola_tata_surat") }}',
            profile: '{{ route("admin.profile") }}', // Assuming a Laravel route for profile
            notifikasi: '{{ route("admin.notifikasi") }}', // THIS IS THE KEY CHANGE
        };
        window.location.href = routes[page] || '/';
    }

    document.querySelectorAll('.menu-item').forEach(item => {
        item.addEventListener('click', function(event) {
            const pageName = this.getAttribute('onclick').match(/navigateTo\('([^']+)'\)/)[1];
            navigateTo(pageName, event);
        });
    });

    document.addEventListener('mousemove', (e) => {
        const items = document.querySelectorAll('.menu-item');
        const x = e.clientX / window.innerWidth;
        const y = e.clientY / window.innerHeight;

        items.forEach((item, index) => {
            const speed = (index + 1) * 0.5;
            const rotateX = (y - 0.5) * speed;
            const rotateY = (x - 0.5) * speed;

            item.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        });
    });

    document.addEventListener('mouseleave', () => {
        const items = document.querySelectorAll('.menu-item');
        items.forEach(item => {
            item.style.transform = '';
        });
    });

    document.addEventListener('DOMContentLoaded', () => {
        const profileIcon = document.querySelector('.profile-icon');
        const infoIcon = document.querySelector('.info-icon');

        if (profileIcon) {
            profileIcon.addEventListener('click', function(e) {
                navigateTo('profile', e);
            });
        }
        if (infoIcon) {
            infoIcon.addEventListener('click', function(e) {
                navigateTo('notifikasi', e); // Ensure this is calling 'notifikasi'
            });
        }
    });
</script>
</body>
</html>