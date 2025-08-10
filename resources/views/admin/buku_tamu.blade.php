<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: whitesmoke;
            min-height: 100vh;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: white;
            padding: 15px 30px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            width: 100%;
        }

        .header-content-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            max-width: 1400px;
            margin: 0 auto;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .back-btn {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            color: #333;
            padding: 5px;
            border-radius: 4px;
            transition: background-color 0.2s;
        }

        .back-btn:hover {
            background-color: #f0f0f0;
        }

        .logo-box img {
            height: 40px;
            width: auto;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .admin-text {
            color: #333;
            font-size: 14px;
            font-weight: 500;
        }

        .profile-icon, .info-icon {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .profile-icon:hover, .info-icon:hover {
            background-color: #f0f0f0;
        }

        .profile-icon img, .info-icon img {
            width: 20px;
            height: 20px;
        }

        .container {
            padding-top: 90px; /* Increased to account for fixed header */
            padding-left: 30px;
            padding-right: 30px;
            padding-bottom: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-title {
            font-size: 28px;
            font-weight: 600;
            color: #333;
            margin-bottom: 25px;
        }

        .filters-section {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }

        .date-filters {
            display: flex;
            gap: 20px;
            align-items: center;
            margin-bottom: 20px;
        }

        .date-group {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .date-group label {
            font-weight: 500;
            color: #555;
        }

        .date-input {
            padding: 8px 12px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
            color: #999;
        }

        .search-btn {
            background: #6c757d;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .search-input {
            flex: 1;
            max-width: 350px;
            padding: 12px 15px;
            border: 2px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .btn-excel {
            background: #28a745;
            color: white;
        }

        .btn-excel:hover {
            background: #218838;
        }

        .btn-pdf {
            background: #dc3545;
            color: white;
        }

        .btn-pdf:hover {
            background: #c82333;
        }

        .btn-list {
            background: #6c757d;
            color: white;
        }

        .btn-list:hover {
            background: #5a6268;
        }

        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th {
            background: #f8f9fa;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #dee2e6;
            font-size: 14px;
        }

        .data-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
        }

        .data-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .action-icons {
            display: flex;
            gap: 8px;
        }

        .action-icon {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
        }

        .edit-icon {
            background: #17a2b8;
            color: white;
        }

        .delete-icon {
            background: #dc3545;
            color: white;
        }

        .edit-icon:hover {
            background: #138496;
        }

        .delete-icon:hover {
            background: #c82333;
        }

        .empty-row {
            height: 60px;
        }

        /* Icons */
        .icon::before {
            font-family: Arial, sans-serif;
        }

        .search-icon::before {
            content: "🔍";
        }

        .excel-icon::before {
            content: "📊";
        }

        .pdf-icon::before {
            content: "📄";
        }

        .list-icon::before {
            content: "📋";
        }

        .edit-icon::before {
            content: "✏️";
        }

        .delete-icon::before {
            content: "🗑️";
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content-wrapper">
            <div class="header-left">
                <button class="back-btn" onclick="goBack()">&#x2190;</button> 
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
        <div class="container"> <h1 class="page-title">Buku Tamu</h1>
            
            <div class="filters-section">
                <div class="date-filters">
                    <div class="date-group">
                        <label>Dari Tanggal :</label>
                        <input type="text" class="date-input" placeholder="hh / bb / tttt">
                    </div>
                    <div class="date-group">
                        <label>Sampai Tanggal :</label>
                        <input type="text" class="date-input" placeholder="hh / bb / tttt">
                    </div>
                    <button class="search-btn">
                        <span class="icon search-icon"></span>
                        Cari
                    </button>
                </div>

                <div class="search-section">
                    <input type="text" class="search-input" placeholder="🔍 Cari Daftar Nama Tamu">
                    <div class="action-buttons">
                        <button class="btn btn-excel">
                            <span class="icon excel-icon"></span>
                            Export To Excel
                        </button>
                        <button class="btn btn-pdf">
                            <span class="icon pdf-icon"></span>
                            Export To PDF
                        </button>
                        <button class="btn btn-list">
                            <span class="icon list-icon"></span>
                            Isi Buku Tamu
                        </button>
                    </div>
                </div>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kegiatan</th>
                            <th>Tanggal Kegiatan</th>
                            <th>Instansi</th>
                            <th>Alamat</th>
                            <th>Maksud dan Tujuan</th>
                            <th>Detail Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="empty-row">
                            <td>1</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>
                                <div class="action-icons">
                                    <button class="action-icon edit-icon" title="Edit"></button>
                                    <button class="action-icon delete-icon" title="Delete"></button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        // NEW: Function to go back in browser history
        function goBack() {
            window.history.back();
        }

        // Existing navigateTo function (ensure it's still defined if needed elsewhere)
        function navigateTo(page) {
            const routes = {
                profile: '/profile', // Example static route
                info: '/info' // Example static route
            };
            window.location.href = routes[page] || '/'; // Fallback to root if route not found
        }

        // Tambahkan event listener pada tombol "Isi Buku Tamu"
        document.querySelector('.btn-list').addEventListener('click', function() {
            // Mengarahkan ke halaman tambah_buku_tamu_1.html
            window.location.href = 'admin.tambah_buku_tamu_1';
        });

        // Add interactivity
        document.querySelectorAll('.action-icon').forEach(icon => {
            icon.addEventListener('click', function() {
                console.log('Action clicked:', this.title);
            });
        });

        // Date input placeholder functionality
        document.querySelectorAll('.date-input').forEach(input => {
            input.addEventListener('focus', function() {
                if (this.placeholder === 'hh / bb / tttt') {
                    this.type = 'date';
                }
            });

            input.addEventListener('blur', function() {
                if (!this.value) {
                    this.type = 'text';
                }
            });
        });

        // Search functionality
        const searchInput = document.querySelector('.search-input');
        searchInput.addEventListener('input', function() {
            console.log('Searching for:', this.value);
            // Add search logic here
        });

        // Ensure profile and info icons navigate correctly (if using navigateTo)
        document.addEventListener('DOMContentLoaded', () => {
            const profileIcon = document.querySelector('.profile-icon');
            const infoIcon = document.querySelector('.info-icon');

            if (profileIcon) {
                profileIcon.addEventListener('click', function() {
                    navigateTo('profile');
                });
            }
            if (infoIcon) {
                infoIcon.addEventListener('click', function() {
                    navigateTo('notifikasi');
                });
            }
        });
    </script>
</body>
</html>