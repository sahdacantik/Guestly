<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah Buku Tamu</title>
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
            padding: 0;
        }

        .form-group {
            border-bottom: 1px solid #e0e0e0;
            padding: 20px 25px;
        }

        .form-group:last-of-type {
            border-bottom: none;
        }

        .form-group label {
            display: block;
            margin-bottom: 12px;
            font-weight: 500;
            color: #333;
            font-size: 16px;
        }

        .form-control {
            width: 100%;
            padding: 12px 0;
            border: none;
            border-bottom: 1px solid #ccc;
            background: transparent;
            font-size: 14px;
            transition: border-color 0.3s ease;
            outline: none;
        }

        .form-control:focus {
            border-bottom-color: #007bff;
        }

        .form-control::placeholder {
            color: #999;
            font-style: normal;
        }

        .date-input {
            position: relative;
        }

        .date-input input {
            color: #999;
        }

        .date-input input:focus,
        .date-input input:valid {
            color: #333;
        }

        textarea.form-control {
            min-height: 60px;
            resize: none;
            font-family: inherit;
        }

        .submit-container {
            display: flex;
            justify-content: flex-end;
            padding: 20px 25px;
            background-color: white;
        }

        .btn-submit {
            background-color: #d4b896;
            color: #333;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 400;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #c9ad85;
        }

        .btn-submit:active {
            transform: translateY(1px);
        }

        @media (max-width: 768px) {
            .container {
                margin: 0 10px;
            }
            
            .form-group {
                padding: 15px 20px;
            }
            
            .submit-container {
                padding: 15px 20px;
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
            <h1>Form Tambah Buku Tamu</h1>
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
                        type="text" 
                        id="tanggalKegiatan" 
                        name="tanggalKegiatan" 
                        class="form-control"
                        placeholder="hh / bb / tttt"
                        onfocus="(this.type='date')"
                        onblur="if(!this.value) this.type='text'"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="instansi">Instansi</label>
                <input 
                    type="text" 
                    id="instansi" 
                    name="instansi" 
                    class="form-control" 
                    placeholder="Masukkan Nama Instansi"
                    required
                >
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <input 
                    type="text" 
                    id="alamat" 
                    name="alamat" 
                    class="form-control" 
                    placeholder="Masukkan Alamat Kamu"
                    required
                >
            </div>

            <div class="form-group">
                <label for="maksudTujuan">Maksud dan Tujuan</label>
                <input 
                    type="text" 
                    id="maksudTujuan" 
                    name="maksudTujuan" 
                    class="form-control" 
                    placeholder="Masukkan Maksud dan Tujuan"
                    required
                >
            </div>

            <div class="form-group">
                <label for="detailDeskripsi">Detail Deskripsi</label>
                <textarea 
                    id="detailDeskripsi" 
                    name="detailDeskripsi" 
                    class="form-control" 
                    placeholder="Masukkan Deskripsi tujuan dengan jelas"
                    rows="3"
                ></textarea>
            </div>
        </form>

        <div class="submit-container">
            <button type="button" class="btn-submit" onclick="submitForm()">Simpan Pembatalan</button>
        </div>
    </div>

    <script>
        function submitForm() {
            const form = document.querySelector('form');
            const formData = new FormData(form);
            
            // Validasi form
            const requiredFields = ['namaKegiatan', 'tanggalKegiatan', 'instansi', 'alamat', 'maksudTujuan'];
            let isValid = true;
            
            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (!input.value.trim()) {
                    input.style.borderBottomColor = '#dc3545';
                    isValid = false;
                } else {
                    input.style.borderBottomColor = '#ccc';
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
                instansi: formData.get('instansi'),
                alamat: formData.get('alamat'),
                maksudTujuan: formData.get('maksudTujuan'),
                detailDeskripsi: formData.get('detailDeskripsi')
            };
            
            console.log('Data buku tamu yang akan disimpan:', data);
            alert('Data buku tamu berhasil disimpan!');
            
            // Reset form
            form.reset();
            
            // Reset input tanggal ke text type
            const dateInput = document.getElementById('tanggalKegiatan');
            dateInput.type = 'text';
        }

        // Format tanggal input
        document.getElementById('tanggalKegiatan').addEventListener('change', function() {
            if (this.value) {
                // Convert date format untuk display
                const date = new Date(this.value);
                const day = String(date.getDate()).padStart(2, '0');
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const year = date.getFullYear();
                
                // Set placeholder style saat ada value
                this.style.color = '#333';
            }
        });

        // Auto-resize textarea
        document.getElementById('detailDeskripsi').addEventListener('input', function() {
            this.style.height = 'auto';
            this.style.height = this.scrollHeight + 'px';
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