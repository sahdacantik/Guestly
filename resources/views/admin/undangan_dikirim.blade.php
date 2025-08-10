<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Dikirim</title>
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
            padding: 100px 30px 40px 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .page-title {
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 30px;
            color: #333;
        }

        .content-container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            padding: 25px;
        }

        .search-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            gap: 20px;
        }

        .search-input {
            flex: 1;
            max-width: 400px;
            padding: 12px 15px 12px 45px;
            border: 2px solid #ddd;
            border-radius: 25px;
            font-size: 14px;
            background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" fill="%23999" viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27C15.41 12.59 16 11.11 16 9.5 16 5.91 13.09 3 9.5 3S3 5.91 3 9.5 5.91 16 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>');
            background-repeat: no-repeat;
            background-position: 15px center;
            background-size: 20px;
            transition: border-color 0.2s;
        }

        .search-input:focus {
            outline: none;
            border-color: #007bff;
        }

        .add-button {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }

        .add-button:hover {
            background: #5a6268;
            transform: translateY(-1px);
        }

        .add-icon {
            font-size: 16px;
            font-weight: bold;
        }

        .table-container {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #dee2e6;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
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

        .data-table th:first-child {
            width: 60px;
            text-align: center;
        }

        .data-table th:last-child {
            width: 120px;
            text-align: center;
        }

        .data-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #dee2e6;
            vertical-align: middle;
            font-size: 14px;
        }

        .data-table td:first-child {
            text-align: center;
            font-weight: 500;
        }

        .data-table td:last-child {
            text-align: center;
        }

        .data-table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .action-icons {
            display: flex;
            justify-content: center;
            gap: 8px;
        }

        .action-icon {
            width: 32px;
            height: 32px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: all 0.2s;
        }

        .edit-icon {
            background: #17a2b8;
            color: white;
        }

        .edit-icon:hover {
            background: #138496;
            transform: scale(1.1);
        }

        .delete-icon {
            background: #dc3545;
            color: white;
        }

        .delete-icon:hover {
            background: #c82333;
            transform: scale(1.1);
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #666;
        }

        .empty-state-icon {
            font-size: 48px;
            color: #ddd;
            margin-bottom: 15px;
        }

        .empty-state-text {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .empty-state-subtext {
            font-size: 14px;
            color: #999;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .main-content {
                padding: 20px 15px;
            }

            .search-section {
                flex-direction: column;
                align-items: stretch;
            }

            .search-input {
                max-width: none;
                margin-bottom: 15px;
            }

            .page-title {
                font-size: 24px;
            }

            .data-table {
                font-size: 12px;
            }

            .data-table th,
            .data-table td {
                padding: 10px 8px;
            }
        }

        @media (max-width: 480px) {
            .data-table th:nth-child(3),
            .data-table td:nth-child(3),
            .data-table th:nth-child(4),
            .data-table td:nth-child(4) {
                display: none;
            }
            
            .action-icons {
                flex-direction: column;
                gap: 4px;
            }

            .action-icon {
                width: 28px;
                height: 28px;
                font-size: 12px;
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

    <main class="main-content">
        <h1 class="page-title">Undangan Dikirim</h1>
        
        <div class="content-container">
            <div class="search-section">
                <input 
                    type="text" 
                    class="search-input" 
                    placeholder="Cari Undangan yang akan dikirim"
                    id="searchInput"
                >
                <button class="add-button" onclick="handleAddNew()">
                    <span class="add-icon">+</span>
                    Undangan Baru
                </button>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kegiatan</th>
                            <th>Tanggal Kegiatan</th>
                            <th>Instansi</th>
                            <th>Tempat & Waktu</th>
                            <th>Maksud dan Tujuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-state-icon">📋</div>
                                    <div class="empty-state-text">Belum ada undangan yang dikirim</div>
                                    <div class="empty-state-subtext">Klik "Undangan Baru" untuk menambah undangan pertama</div>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        function goBack() {
            window.history.back();
        }
        
        // Sample data for demonstration
        let invitations = [];

        // Function to render table
        function renderTable() {
            const tableBody = document.getElementById('tableBody');
            
            if (invitations.length === 0) {
                tableBody.innerHTML = `
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-icon">📋</div>
                                <div class="empty-state-text">Belum ada undangan yang dikirim</div>
                                <div class="empty-state-subtext">Klik "Undangan Baru" untuk menambah undangan pertama</div>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            tableBody.innerHTML = invitations.map((invitation, index) => `
                <tr>
                    <td>${index + 1}</td>
                    <td>${invitation.namaKegiatan}</td>
                    <td>${invitation.tanggalKegiatan}</td>
                    <td>${invitation.instansi}</td>
                    <td>${invitation.tempatWaktu}</td>
                    <td>${invitation.maksudTujuan}</td>
                    <td>
                        <span class="status-badge status-${invitation.status.toLowerCase()}">
                            ${invitation.status}
                        </span>
                    </td>
                    <td>
                        <div class="action-icons">
                            <button class="action-icon edit-icon" onclick="handleEdit(${index})" title="Edit">
                                ✏️
                            </button>
                            <button class="action-icon delete-icon" onclick="handleDelete(${index})" title="Hapus">
                                🗑️
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Function to handle adding new invitation
        function handleAddNew() {
            window.location.href = 'admin.tambah_undangan_baru_1';
        }

        // Function to handle edit
        function handleEdit(index) {
            console.log('Editing invitation:', invitations[index]);
            // In real application, this would open an edit form modal
            alert(`Mengedit undangan: ${invitations[index].namaKegiatan}`);
        }

        // Function to handle delete
        function handleDelete(index) {
            if (confirm(`Apakah Anda yakin ingin menghapus undangan "${invitations[index].namaKegiatan}"?`)) {
                invitations.splice(index, 1);
                renderTable();
            }
        }

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const filteredInvitations = invitations.filter(invitation => 
                invitation.namaKegiatan.toLowerCase().includes(searchTerm) ||
                invitation.instansi.toLowerCase().includes(searchTerm) ||
                invitation.maksudTujuan.toLowerCase().includes(searchTerm)
            );
            
            // Update table with filtered results
            console.log('Searching for:', searchTerm);
        });

        // Initialize table
        renderTable();

        // Add some sample data for demonstration
        setTimeout(() => {
            invitations = [
                {
                    namaKegiatan: 'Workshop Digitalisasi',
                    tanggalKegiatan: '2025-07-30',
                    instansi: 'PT. Tech Indonesia',
                    tempatWaktu: 'Hotel Grand, 14:00 WIB',
                    maksudTujuan: 'Pelatihan sistem digital terbaru',
                    status: 'Terkirim'
                },
                {
                    namaKegiatan: 'Seminar Nasional',
                    tanggalKegiatan: '2025-08-05',
                    instansi: 'Universitas Indonesia',
                    tempatWaktu: 'Auditorium UI, 09:00 WIB',
                    maksudTujuan: 'Sharing knowledge dan networking',
                    status: 'Draft'
                }
            ];
            renderTable();
        }, 2000);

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

    <style>
        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-terkirim {
            background: #d4edda;
            color: #155724;
        }

        .status-draft {
            background: #fff3cd;
            color: #856404;
        }

        .status-pending {
            background: #d1ecf1;
            color: #0c5460;
        }
    </style>
</body>
</html>