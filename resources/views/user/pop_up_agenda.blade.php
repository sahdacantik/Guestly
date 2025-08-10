<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Agenda dan Kegiatan</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: linear-gradient(135deg, #c8d6c0, #a8b8a0);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
        }

        .back-btn {
            position: fixed;
            top: 30px;
            left: 30px;
            background: linear-gradient(45deg, #9db090, #8ca67f);
            border: none;
            width: 50px;
            height: 50px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: white;
            box-shadow: 0 6px 20px rgba(157, 176, 144, 0.3);
            z-index: 1000;
        }

        .back-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(157, 176, 144, 0.4);
            background: linear-gradient(45deg, #8ca67f, #7b956e);
        }

        .back-btn:active {
            transform: translateY(-1px);
        }

        .back-btn svg {
            width: 24px;
            height: 24px;
        }

        .demo-content {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 50px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
            max-width: 550px;
            width: 100%;
            text-align: center;
            animation: pageFadeIn 0.5s ease-out;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .demo-title {
            font-size: 32px;
            color: #4a5d3a;
            margin-bottom: 25px;
            font-weight: 600;
            letter-spacing: -0.5px;
        }

        .demo-description {
            font-size: 16px;
            color: #6b7c5b;
            line-height: 1.7;
            margin-bottom: 35px;
            font-weight: 400;
        }

        .show-modal-btn {
            background: linear-gradient(135deg, #9db090, #8ca67f);
            color: white;
            border: none;
            padding: 16px 40px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            box-shadow: 0 8px 25px rgba(157, 176, 144, 0.4);
        }

        .show-modal-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 35px rgba(157, 176, 144, 0.5);
            background: linear-gradient(135deg, #8ca67f, #7b956e);
        }

        .show-modal-btn:active {
            transform: translateY(-1px);
        }

        @keyframes pageFadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .back-btn {
                top: 20px;
                left: 20px;
                width: 45px;
                height: 45px;
            }

            .demo-content {
                margin: 20px;
                padding: 40px 30px;
            }

            .demo-title {
                font-size: 28px;
            }

            .demo-description {
                font-size: 15px;
            }
        }
    </style>
</head>
<body>
    <button class="back-btn" onclick="goBack()">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
            <path d="M19 12H5M12 19L5 12L12 5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>

    <div class="demo-content" id="demoContent">
        <h1 class="demo-title">Selamat Datang di Halaman Agenda dan Kegiatan</h1>
        <p class="demo-description">
            Silakan tambahkan agenda kegiatan dengan mengisi form berikut secara lengkap. 
            Pastikan tanggal, waktu, dan lokasi sesuai jadwal kegiatan Anda.
        </p>
        <a href="user.tambah_jadwal_agenda_4" class="show-modal-btn">
            Okay!
        </a>
    </div>

    <script>
        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                // Fallback if no history
                window.location.href = '/';
            }
        }
    </script>
</body>
</html>