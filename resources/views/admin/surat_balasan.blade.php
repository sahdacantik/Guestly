<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Surat Balasan Masuk</title>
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

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 100px 30px 40px 30px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 400;
            margin-bottom: 30px;
            color: #333;
        }

        .content-wrapper {
            background-color: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
        }

        .controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 20px;
        }

        .search-container {
            position: relative;
            flex: 1;
            max-width: 350px;
        }

        .search-input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s ease;
        }

        .search-input:focus {
            border-color: #4CAF50;
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            font-size: 16px;
        }

        .add-button {
            background-color: #B8A682;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.3s ease;
        }

        .add-button:hover {
            background-color: #A89670;
        }

        .table-container {
            overflow-x: auto;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        th {
            background-color: #f8f9fa;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
            font-size: 14px;
        }

        td {
            padding: 15px 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background-color 0.3s ease;
        }

        .download-btn {
            background-color: #e8f5e8;
            color: #4CAF50;
        }

        .download-btn:hover {
            background-color: #d4f4d4;
        }

        .edit-btn {
            background-color: #e3f2fd;
            color: #2196F3;
        }

        .edit-btn:hover {
            background-color: #bbdefb;
        }

        .delete-btn {
            background-color: #ffebee;
            color: #f44336;
        }

        .delete-btn:hover {
            background-color: #ffcdd2;
        }

        .empty-row {
            text-align: center;
            color: #999;
            font-style: italic;
            height: 60px;
        }

        @media (max-width: 768px) {
            .container {
                padding: 20px 15px;
            }
            
            .controls {
                flex-direction: column;
                align-items: stretch;
            }
            
            .search-container {
                max-width: none;
                margin-bottom: 15px;
            }
            
            .page-title {
                font-size: 24px;
            }
            
            .header {
                padding: 15px 20px;
            }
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

    <div class="container">
        <h1 class="page-title">Surat Balasan Masuk</h1>
        
        <div class="content-wrapper">
            <div class="controls">
                <div class="search-container">
                    <span class="search-icon">🔍</span>
                    <input type="text" class="search-input" placeholder="Cari detail Surat Balasan">
                </div>
                <button class="add-button">
                    <span>+</span>
                    Undangan Baru
                </button>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th style="width: 180px;">Nama Kegiatan</th>
                            <th style="width: 150px;">Tanggal Balasan</th>
                            <th style="width: 120px;">Instansi</th>
                            <th style="width: 160px;">Tempat & Waktu</th>
                            <th style="width: 140px;">Status Kehadiran</th>
                            <th style="width: 80px;">File</th>
                            <th style="width: 100px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="action-btn download-btn" title="Download">
                                        ⬇
                                    </button>
                                    <button class="action-btn edit-btn" title="Edit">
                                        ✏
                                    </button>
                                    <button class="action-btn delete-btn" title="Delete">
                                        🗑
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>2</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="action-btn download-btn" title="Download">
                                        ⬇
                                    </button>
                                    <button class="action-btn edit-btn" title="Edit">
                                        ✏
                                    </button>
                                    <button class="action-btn delete-btn" title="Delete">
                                        🗑
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <tr>
                            <td>3</td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td>
                                <div class="action-buttons">
                                    <button class="action-btn download-btn" title="Download">
                                        ⬇
                                    </button>
                                    <button class="action-btn edit-btn" title="Edit">
                                        ✏
                                    </button>
                                    <button class="action-btn delete-btn" title="Delete">
                                        🗑
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }
        // Search functionality
        document.querySelector('.search-input').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const rows = document.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });

        // Button click handlers
        document.querySelector('.add-button').addEventListener('click', function() {
        window.location.href = 'admin.tambah_undangan_baru_2';
    });

        // Action button handlers
        document.querySelectorAll('.download-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                alert('Download file');
            });
        });

        document.querySelectorAll('.edit-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                alert('Edit data');
            });
        });

        document.querySelectorAll('.delete-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if(confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    this.closest('tr').remove();
                }
            });
        });

        // Add hover effects
        document.querySelectorAll('.action-btn').forEach(btn => {
            btn.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.1)';
            });
            
            btn.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
            });
        });

        function navigateTo(page) {
            switch(page) {
                case 'profile':
                    window.location.href = '/profile';
                    break;
                case 'notifikasi':
                    window.location.href = '/notifikasi';
                    break;
                default:
                    console.log('Navigasi tidak dikenali:', page);
            }
        }
    </script>
</body>
</html>