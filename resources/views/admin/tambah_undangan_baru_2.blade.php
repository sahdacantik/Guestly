<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Tambah Undangan Baru</title>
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

        .time-location-group {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .time-input {
            position: relative;
        }

        .time-input input {
            padding-right: 30px;
        }

        .time-icon {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            pointer-events: none;
            font-size: 16px;
        }

        .radio-options {
            display: flex;
            flex-direction: column;
            gap: 12px;
            margin-top: 5px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .radio-option input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: #007bff;
        }

        .radio-option label {
            margin: 0;
            font-weight: 400;
            color: #555;
            cursor: pointer;
            font-size: 14px;
        }

        .upload-section {
            border-bottom: 1px solid #e0e0e0;
            padding: 20px 25px;
        }

        .upload-section label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
            font-size: 16px;
        }

        .upload-description {
            color: #666;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .upload-container {
            position: relative;
        }

        .file-input {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }

        .upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            background-color: white;
            border: 1px solid #ccc;
            border-radius: 4px;
            color: #666;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .upload-btn:hover {
            background-color: #f8f9fa;
            border-color: #007bff;
        }

        .upload-icon {
            font-size: 16px;
        }

        .file-info {
            margin-top: 10px;
            font-size: 13px;
            color: #666;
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
            
            .form-group,
            .upload-section {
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
            <h1>Form Tambah Undangan Baru</h1>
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
                <label for="tanggalBalasan">Tanggal Balasan</label>
                <div class="date-input">
                    <input 
                        type="text" 
                        id="tanggalBalasan" 
                        name="tanggalBalasan" 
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
                <label>Tempat dan Waktu</label>
                <div class="time-location-group">
                    <input 
                        type="text" 
                        id="tempatKegiatan" 
                        name="tempatKegiatan" 
                        class="form-control" 
                        placeholder="Masukkan Tempat Kegiatan"
                        required
                    >
                    <div class="time-input">
                        <input 
                            type="time" 
                            id="waktuKegiatan" 
                            name="waktuKegiatan" 
                            class="form-control"
                            placeholder="jj : mm"
                            required
                        >
                        <span class="time-icon">🕐</span>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label>Status Kehadiran</label>
                <div class="radio-options">
                    <div class="radio-option">
                        <input type="radio" id="hadir" name="statusKehadiran" value="hadir" required>
                        <label for="hadir">Hadir</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="tidakHadir" name="statusKehadiran" value="tidak_hadir">
                        <label for="tidakHadir">Tidak Hadir</label>
                    </div>
                    <div class="radio-option">
                        <input type="radio" id="menungguKonfirmasi" name="statusKehadiran" value="menunggu_konfirmasi">
                        <label for="menungguKonfirmasi">Menunggu Konfirmasi</label>
                    </div>
                </div>
            </div>

            <div class="upload-section">
                <label>Upload File</label>
                <div class="upload-description">Upload file scan balasan (PDF/JPG/DOC)</div>
                <div class="upload-container">
                    <input 
                        type="file" 
                        id="uploadFile" 
                        name="uploadFile" 
                        class="file-input"
                        accept=".pdf,.jpg,.jpeg,.png,.doc,.docx"
                        onchange="handleFileUpload(this)"
                    >
                    <div class="upload-btn">
                        <span class="upload-icon">📎</span>
                        <span>Upload file</span>
                    </div>
                </div>
                <div id="fileInfo" class="file-info" style="display: none;"></div>
            </div>
        </form>

        <div class="submit-container">
            <button type="button" class="btn-submit" onclick="submitForm()">Simpan Pembatalan</button>
        </div>
    </div>

    <script>
        function handleFileUpload(input) {
            const fileInfo = document.getElementById('fileInfo');
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const fileName = file.name;
                const fileSize = (file.size / 1024 / 1024).toFixed(2); // Convert to MB
                
                fileInfo.innerHTML = `
                    <strong>File terpilih:</strong> ${fileName}<br>
                    <strong>Ukuran:</strong> ${fileSize} MB
                `;
                fileInfo.style.display = 'block';
                fileInfo.style.color = '#28a745';
            } else {
                fileInfo.style.display = 'none';
            }
        }

        function submitForm() {
            const form = document.querySelector('form');
            const formData = new FormData(form);
            
            // Validasi form
            const requiredFields = ['namaKegiatan', 'tanggalBalasan', 'instansi', 'tempatKegiatan', 'waktuKegiatan'];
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
            
            // Validasi status kehadiran
            const statusRadios = document.querySelectorAll('input[name="statusKehadiran"]');
            const statusSelected = Array.from(statusRadios).some(radio => radio.checked);
            
            if (!statusSelected) {
                alert('Mohon pilih status kehadiran!');
                isValid = false;
            }
            
            if (!isValid) {
                alert('Mohon lengkapi semua field yang wajib diisi!');
                return;
            }
            
            // Simulasi penyimpanan data
            const data = {
                namaKegiatan: formData.get('namaKegiatan'),
                tanggalBalasan: formData.get('tanggalBalasan'),
                instansi: formData.get('instansi'),
                tempatKegiatan: formData.get('tempatKegiatan'),
                waktuKegiatan: formData.get('waktuKegiatan'),
                statusKehadiran: formData.get('statusKehadiran'),
                uploadFile: formData.get('uploadFile')
            };
            
            console.log('Data undangan yang akan disimpan:', data);
            alert('Data undangan berhasil disimpan!');
            
            // Reset form
            form.reset();
            document.getElementById('fileInfo').style.display = 'none';
            
            // Reset input tanggal ke text type
            const dateInput = document.getElementById('tanggalBalasan');
            dateInput.type = 'text';
        }

        // Format tanggal input
        document.getElementById('tanggalBalasan').addEventListener('change', function() {
            if (this.value) {
                this.style.color = '#333';
            }
        });

        // Set default status ke "Menunggu Konfirmasi"
        document.getElementById('menungguKonfirmasi').checked = true;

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