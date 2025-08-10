<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah Jadwal Agenda</title>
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

        .form-content {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
            font-size: 16px;
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s ease;
            background-color: #fff;
        }

        .form-control:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0,123,255,0.1);
        }

        .form-control::placeholder {
            color: #999;
        }

        .time-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .time-input {
            position: relative;
        }

        .time-input input {
            padding-right: 40px;
        }

        .time-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            pointer-events: none;
        }

        .date-input {
            position: relative;
        }

        .date-input input {
            padding-right: 40px;
        }

        .date-icon {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            pointer-events: none;
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .submit-container {
            display: flex;
            justify-content: flex-end;
            padding: 20px 30px;
            background-color: #f8f9fa;
            border-top: 1px solid #e9ecef;
        }

        .btn-submit {
            background-color: #28a745;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #218838;
        }

        .btn-submit:active {
            transform: translateY(1px);
        }

        @media (max-width: 768px) {
            .time-group {
                grid-template-columns: 1fr;
            }
            
            .form-content,
            .submit-container {
                padding: 20px;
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
        <div class="form-header">
            <h1>Form Tambah Jadwal Agenda</h1>
        </div>

        <form class="form-content">
            <div class="form-group">
                <label for="namaKegiatan">Nama Kegiatan</label>
                <input 
                    type="text" 
                    id="namaKegiatan" 
                    name="namaKegiatan" 
                    class="form-control" 
                    placeholder="Masukkan Nama Kegiatan"
                    required
                >
            </div>

            <div class="form-group">
                <label for="tanggalKegiatan">Tanggal Kegiatan</label>
                <div class="date-input">
                    <input 
                        type="date" 
                        id="tanggalKegiatan" 
                        name="tanggalKegiatan" 
                        class="form-control"
                        required
                    >
                    <span class="date-icon">📅</span>
                </div>
            </div>

            <div class="time-group">
                <div class="form-group">
                    <label for="waktuMulai">Waktu Mulai</label>
                    <div class="time-input">
                        <input 
                            type="time" 
                            id="waktuMulai" 
                            name="waktuMulai" 
                            class="form-control"
                            required
                        >
                        <span class="time-icon">🕐</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="waktuSelesai">Waktu Selesai</label>
                    <div class="time-input">
                        <input 
                            type="time" 
                            id="waktuSelesai" 
                            name="waktuSelesai" 
                            class="form-control"
                            required
                        >
                        <span class="time-icon">🕐</span>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="lokasiKegiatan">Lokasi Kegiatan</label>
                <input 
                    type="text" 
                    id="lokasiKegiatan" 
                    name="lokasiKegiatan" 
                    class="form-control" 
                    placeholder="Masukkan Lokasi Kegiatan"
                    required
                >
            </div>

            <div class="form-group">
                <label for="penanggungJawab">Penanggung Jawab</label>
                <input 
                    type="text" 
                    id="penanggungJawab" 
                    name="penanggungJawab" 
                    class="form-control" 
                    placeholder="Masukkan Nama Penanggung Jawab Kegiatan"
                    required
                >
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea 
                    id="deskripsi" 
                    name="deskripsi" 
                    class="form-control" 
                    placeholder="Masukkan Deskripsi Singkat Tentang Kegiatan"
                    rows="4"
                ></textarea>
            </div>
        </form>

        <div class="submit-container">
            <button type="submit" class="btn-submit" onclick="submitForm()">Simpan Pembatalan</button>
        </div>
    </div>

    <script>
        function submitForm() {
            const form = document.querySelector('form');
            const formData = new FormData(form);
            
            // Validasi form
            const requiredFields = ['namaKegiatan', 'tanggalKegiatan', 'waktuMulai', 'waktuSelesai', 'lokasiKegiatan', 'penanggungJawab'];
            let isValid = true;
            
            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (!input.value.trim()) {
                    input.style.borderColor = '#dc3545';
                    isValid = false;
                } else {
                    input.style.borderColor = '#e9ecef';
                }
            });
            
            if (!isValid) {
                alert('Mohon lengkapi semua field yang wajib diisi!');
                return;
            }
            
            // Simulasi penyimpanan data
            const data = {
                namaKegiatan: formData.get('namaKegiatan'),
                tanggalKegiatan: formData.get('tanggalKegiatan'),
                waktuMulai: formData.get('waktuMulai'),
                waktuSelesai: formData.get('waktuSelesai'),
                lokasiKegiatan: formData.get('lokasiKegiatan'),
                penanggungJawab: formData.get('penanggungJawab'),
                deskripsi: formData.get('deskripsi')
            };
            
            console.log('Data yang akan disimpan:', data);
            alert('Data jadwal agenda berhasil disimpan!');
            
            // Reset form
            form.reset();
        }

        // Format tanggal placeholder
        document.getElementById('tanggalKegiatan').addEventListener('focus', function() {
            this.type = 'date';
        });

        // Validasi waktu selesai harus setelah waktu mulai
        document.getElementById('waktuSelesai').addEventListener('change', function() {
            const waktuMulai = document.getElementById('waktuMulai').value;
            const waktuSelesai = this.value;
            
            if (waktuMulai && waktuSelesai && waktuSelesai <= waktuMulai) {
                alert('Waktu selesai harus setelah waktu mulai!');
                this.value = '';
            }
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