<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Kegiatan</title>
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

        .content-card {
            background: white;
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }

        .top-controls {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .search-box {
            position: relative;
            width: 300px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.3s;
        }

        .search-box input:focus {
            border-color: #4CAF50;
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .create-btn {
            background: linear-gradient(135deg, #c8d6c0, #a8b8a0);
            color: #333;
            border: none;
            padding: 12px 25px;
            border-radius: 25px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .create-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        .filter-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
        }

        .filter-tab {
            padding: 10px 20px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 20px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s;
            color: #666;
        }

        .filter-tab.active {
            background: #333;
            color: white;
            border-color: #333;
        }

        .filter-tab:hover:not(.active) {
            background: #f5f5f5;
        }

        .table-container {
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #f8f9fa;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 1px solid #e0e0e0;
            font-size: 14px;
        }

        td {
            padding: 20px 12px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
            vertical-align: middle;
        }

        tr:hover {
            background-color: #f8f9fa;
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s;
        }

        .action-btn:hover {
            background: #f5f5f5;
            transform: scale(1.1);
        }

        .edit-btn:hover {
            background: #e3f2fd;
            border-color: #2196f3;
            color: #2196f3;
        }

        .delete-btn:hover {
            background: #ffebee;
            border-color: #f44336;
            color: #f44336;
        }

        .detail-btn {
            background: linear-gradient(135deg, #c8d6c0, #a8b8a0);
            color: #333;
            border: none;
            padding: 6px 12px;
            border-radius: 15px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 500;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .detail-btn:hover {
            background: linear-gradient(135deg, #b5c4ad, #95a58d);
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(0,0,0,0.15);
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 500;
            text-align: center;
            display: inline-block;
        }

        .status-berlangsung {
            background: #e8f5e8;
            color: #2e7d32;
            border: 1px solid #4caf50;
        }

        .status-selesai {
            background: #f3e5f5;
            color: #7b1fa2;
            border: 1px solid #9c27b0;
        }

        .status-akan-datang {
            background: #fff3e0;
            color: #f57c00;
            border: 1px solid #ff9800;
        }

        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 15px;
            opacity: 0.5;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .header {
                padding: 10px 15px;
            }
            
            .container {
                padding-top: 80px;
                padding-left: 15px;
                padding-right: 15px;
            }
            
            .top-controls {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }
            
            .search-box {
                width: 100%;
            }
            
            .table-container {
                overflow-x: auto;
            }
            
            table {
                min-width: 800px;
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
                <div class="info-icon" onclick="navigateTo('notifikasi')">
                    <img src="{{ asset('images/icon_detail.svg') }}" alt="Informasi">
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <h1 class="page-title">Data Kegiatan</h1>
        
        <div class="content-card">
            <div class="top-controls">
                <div class="search-box">
                    <span class="search-icon">🔍</span>
                    <input type="text" placeholder="Cari Kegiatan" id="searchInput">
                </div>
                <button class="create-btn" onclick="buatAgenda()">
                    <span>+</span>
                    Buat Agenda
                </button>
            </div>

            <div class="filter-tabs">
                <div class="filter-tab active" onclick="setActiveTab(this, 'agenda')">Agenda</div>
                <div class="filter-tab" onclick="setActiveTab(this, 'aktif')">Daftar Kegiatan</div>
                <div class="filter-tab" onclick="setActiveTab(this, 'sedang-berlangsung')">Sedang Berlangsung</div>
            </div>

            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kegiatan</th>
                            <th>Tanggal Kegiatan</th>
                            <th>Waktu Kegiatan</th>
                            <th>Lokasi Kegiatan</th>
                            <th>Deskripsi</th>
                            <th>Detail Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <div class="empty-state-icon">📋</div>
                                    <p>Belum ada data kegiatan</p>
                                    <p style="font-size: 12px; margin-top: 5px;">Klik "Buat Agenda" untuk menambah kegiatan baru</p>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Sample data untuk demonstrasi
        let kegiatanData = [
            {
                id: 1,
                nama: "Rapat Koordinasi Bulanan",
                tanggal: "2024-08-15",
                waktu: "09:00 - 11:00",
                waktuMulai: "09:00",
                waktuSelesai: "11:00",
                lokasi: "Ruang Rapat A",
                status: "Sedang Berlangsung",
                penanggungJawab: "Budi Santoso",
                deskripsi: "Rapat koordinasi rutin bulanan untuk evaluasi program",
                detailDeskripsi: "Rapat koordinasi bulanan ini bertujuan untuk mengevaluasi seluruh program yang telah berjalan dalam bulan ini, membahas kendala yang dihadapi, serta merencanakan strategi untuk bulan selanjutnya. Agenda meliputi laporan progress dari setiap divisi, review anggaran, dan penetapan target baru."
            },
            {
                id: 2,
                nama: "Workshop Digital Marketing",
                tanggal: "2024-08-20",
                waktu: "13:00 - 17:00",
                waktuMulai: "13:00",
                waktuSelesai: "17:00",
                lokasi: "Aula Utama",
                status: "Akan Datang",
                penanggungJawab: "Sari Indah",
                deskripsi: "Pelatihan digital marketing untuk staff",
                detailDeskripsi: "Workshop komprehensif tentang digital marketing yang mencakup strategi media sosial, SEO, content marketing, email marketing, dan analisis performa digital. Pelatihan ini ditujukan untuk meningkatkan kemampuan staff dalam mengelola platform digital perusahaan dan mencapai target engagement yang lebih baik."
            },
            {
                id: 3,
                nama: "Seminar Teknologi AI",
                tanggal: "2024-08-18",
                waktu: "14:00 - 16:00",
                waktuMulai: "14:00",
                waktuSelesai: "16:00",
                lokasi: "Auditorium",
                status: "Selesai",
                penanggungJawab: "Dr. Ahmad Rahman",
                deskripsi: "Seminar tentang perkembangan teknologi AI",
                detailDeskripsi: "Seminar komprehensif tentang perkembangan terkini teknologi Artificial Intelligence dan implementasinya dalam berbagai sektor industri."
            }
        ];

        function renderTable(data = kegiatanData, activeTab = 'agenda') {
            const tbody = document.getElementById('tableBody');
            
            if (data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8">
                            <div class="empty-state">
                                <div class="empty-state-icon">📋</div>
                                <p>Belum ada data kegiatan</p>
                                <p style="font-size: 12px; margin-top: 5px;">Klik "Buat Agenda" untuk menambah kegiatan baru</p>
                            </div>
                        </td>
                    </tr>
                `;
                return;
            }

            // Render berdasarkan tab yang aktif
            if (activeTab === 'sedang-berlangsung') {
                tbody.innerHTML = data.map((item, index) => `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.nama}</td>
                        <td>${item.waktuMulai}</td>
                        <td>${item.waktuSelesai}</td>
                        <td>${item.lokasi}</td>
                        <td>
                            <span class="status-badge ${getStatusClass(item.status)}">
                                ${item.status}
                            </span>
                        </td>
                        <td>${item.penanggungJawab}</td>
                        <td>
                            <div class="actions">
                                <button class="action-btn edit-btn" onclick="editKegiatan(${item.id})" title="Edit">
                                    ✏️
                                </button>
                                <button class="action-btn delete-btn" onclick="hapusKegiatan(${item.id})" title="Hapus">
                                    🗑️
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            } else {
                // Default render untuk tab lainnya
                tbody.innerHTML = data.map((item, index) => `
                    <tr>
                        <td>${index + 1}</td>
                        <td>${item.nama}</td>
                        <td>${formatTanggal(item.tanggal)}</td>
                        <td>${item.waktu}</td>
                        <td>${item.lokasi}</td>
                        <td>${item.deskripsi}</td>
                        <td>
                            <button class="detail-btn" onclick="lihatSelengkapnya(${item.id})">
                                Lihat Selengkapnya
                            </button>
                        </td>
                        <td>
                            <div class="actions">
                                <button class="action-btn edit-btn" onclick="editKegiatan(${item.id})" title="Edit">
                                    ✏️
                                </button>
                                <button class="action-btn delete-btn" onclick="hapusKegiatan(${item.id})" title="Hapus">
                                    🗑️
                                </button>
                            </div>
                        </td>
                    </tr>
                `).join('');
            }
        }

        function formatTanggal(tanggal) {
            const date = new Date(tanggal);
            const options = { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            };
            return date.toLocaleDateString('id-ID', options);
        }

        function getStatusClass(status) {
            switch(status) {
                case 'Sedang Berlangsung':
                    return 'status-berlangsung';
                case 'Selesai':
                    return 'status-selesai';
                case 'Akan Datang':
                    return 'status-akan-datang';
                default:
                    return 'status-akan-datang';
            }
        }

        let currentActiveTab = 'agenda';

        function setActiveTab(element, filter) {
            // Remove active class from all tabs
            document.querySelectorAll('.filter-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Add active class to clicked tab
            element.classList.add('active');
            
            // Update current active tab
            currentActiveTab = filter;
            
            // Update table header based on active tab
            updateTableHeader(filter);
            
            // Filter data based on selection
            let filteredData = kegiatanData;
            if (filter === 'sedang-berlangsung') {
                filteredData = kegiatanData.filter(item => item.status === 'Sedang Berlangsung');
            } else if (filter === 'aktif') {
                filteredData = kegiatanData.filter(item => item.status !== 'Selesai');
            }
            
            renderTable(filteredData, filter);
        }

        function updateTableHeader(filter) {
            const thead = document.querySelector('thead tr');
            
            if (filter === 'sedang-berlangsung') {
                thead.innerHTML = `
                    <th>No</th>
                    <th>Nama Kegiatan</th>
                    <th>Waktu Mulai</th>
                    <th>Waktu Selesai</th>
                    <th>Lokasi Kegiatan</th>
                    <th>Status</th>
                    <th>Penanggung Jawab</th>
                    <th>Aksi</th>
                `;
            } else {
                thead.innerHTML = `
                    <th>No</th>
                    <th>Nama Kegiatan</th>
                    <th>Tanggal Kegiatan</th>
                    <th>Waktu Kegiatan</th>
                    <th>Lokasi Kegiatan</th>
                    <th>Deskripsi</th>
                    <th>Detail Deskripsi</th>
                    <th>Aksi</th>
                `;
            }
        }

        function buatAgenda() {
            // Dapatkan tab yang saat ini aktif
            const activeTabElement = document.querySelector('.filter-tab.active');
            let filterId = 'agenda'; // Default to 'agenda' if no active tab found

            if (activeTabElement) {
                // Extract filter ID from the onclick attribute
                const onclickAttr = activeTabElement.getAttribute('onclick');
                const match = onclickAttr.match(/'([^']+)'/);
                if (match && match[1]) {
                    filterId = match[1];
                }
            }

            // Logika pengalihan halaman berdasarkan tab yang aktif
            if (filterId === 'agenda') {
                window.location.href = 'admin.tambah_jadwal_agenda_1'; // Mengarahkan ke halaman 1
            } else if (filterId === 'aktif') {
                window.location.href = 'admin.tambah_jadwal_agenda_2'; // Mengarahkan ke halaman 2
            } else if (filterId === 'sedang-berlangsung') {
                window.location.href = 'admin.tambah_jadwal_agenda_3'; // Mengarahkan ke halaman 3
            } else {
                alert('Tidak ada tab yang aktif. Tidak dapat mengarahkan ke halaman.');
            }
        }

        function navigateTo(page) {
            const routes = {
                profile: '/profile',        
                notifikasi: '/notifikasi', 
            };
            const target = routes[page] || '/';
            window.location.href = target;
        }

        function editKegiatan(id) {
            alert(`Edit kegiatan dengan ID: ${id}`);
        }

        function lihatSelengkapnya(id) {
            const kegiatan = kegiatanData.find(item => item.id === id);
            if (kegiatan) {
                alert(`Detail Deskripsi:\n\n${kegiatan.detailDeskripsi}`);
                // Atau bisa diganti dengan modal popup yang lebih menarik
            }
        }

        function hapusKegiatan(id) {
            if (confirm('Apakah Anda yakin ingin menghapus kegiatan ini?')) {
                kegiatanData = kegiatanData.filter(item => item.id !== id);
                renderTable();
            }
        }

        // Search functionality
        document.getElementById('searchInput').addEventListener('input', function(e) {
            const searchTerm = e.target.value.toLowerCase();
            const filteredData = kegiatanData.filter(item => 
                item.nama.toLowerCase().includes(searchTerm) ||
                item.deskripsi.toLowerCase().includes(searchTerm) ||
                item.lokasi.toLowerCase().includes(searchTerm) ||
                item.penanggungJawab.toLowerCase().includes(searchTerm)
            );
            renderTable(filteredData, currentActiveTab);
        });

        // Initialize table
        renderTable();
    </script>
</body>
</html>