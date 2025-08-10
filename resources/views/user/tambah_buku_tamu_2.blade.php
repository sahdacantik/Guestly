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
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: linear-gradient(135deg, #c8d6c0, #a8b8a0);
            min-height: 100vh;
            padding: 20px;
            color: #333;
        }

        .header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: linear-gradient(135deg, #c8d6c0, #a8b8a0);
            backdrop-filter: blur(20px);
            padding: 15px 30px;
            display: flex;
            align-items: center;
            z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .back-btn {
            background: linear-gradient(45deg, #9db090, #8ca67f);
            border: none;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
            color: white;
            box-shadow: 0 4px 15px rgba(195, 196, 172, 0.3);
        }

        .back-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(195, 196, 172, 0.4);
        }

        .back-btn svg {
            width: 20px;
            height: 20px;
        }

        .container {
            max-width: 500px;
            margin: 80px auto 20px;
            padding: 0 20px;
        }

        .form-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .form-header {
            background: #6b7c5b;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
            color: white;
        }

        .form-header h1 {
            font-size: 18px;
            font-weight: 600;
            margin: 0;
            color: white;
        }

        .form-content {
            padding: 30px;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group:last-of-type {
            margin-bottom: 0;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #333;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            background: #f8f9fa;
            font-size: 14px;
            transition: all 0.3s ease;
            outline: none;
        }

        .form-control:focus {
            border-color: #8FA68E;
            background: white;
            box-shadow: 0 0 0 3px rgba(143, 166, 142, 0.1);
        }

        .form-control::placeholder {
            color: #999;
            font-style: normal;
        }

        .date-input input {
            color: #999;
        }

        .date-input input:focus,
        .date-input input:valid {
            color: #333;
        }

        textarea.form-control {
            min-height: 80px;
            resize: vertical;
            font-family: inherit;
        }

        .time-row {
            display: flex;
            gap: 15px;
        }

        .time-group {
            flex: 1;
        }

        .submit-container {
            padding: 0 30px 30px;
        }

        .btn-submit {
            width: 100%;
            background: #6b7c5b;
            color: white;
            border: none;
            padding: 15px 20px;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background: #7A9B7A;
            transform: translateY(-1px);
            box-shadow: 0 5px 15px rgba(143, 166, 142, 0.3);
        }

        .btn-submit:active {
            transform: translateY(0);
        }

        @media (max-width: 768px) {
            .container {
                margin: 70px auto 20px;
                padding: 0 15px;
            }
            
            .form-content {
                padding: 25px 20px;
            }
            
            .submit-container {
                padding: 0 20px 25px;
            }

            .form-header {
                padding: 20px 25px;
            }

            .form-header h1 {
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <button class="back-btn" onclick="goBack()">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M19 12H5M12 19L5 12L12 5" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>

    <div class="container">
        <div class="form-card">
            <div class="form-header">
                <h1>Form Tambah Buku Tamu</h1>
            </div>

            <div class="form-content">
                <form>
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
            </div>

            <div class="submit-container">
                <button type="button" class="btn-submit" onclick="submitForm()">Simpan Buku Tamu</button>
            </div>
        </div>
    </div>

    <script>
        function goBack() {
            window.history.back();
        }

        function submitForm() {
            const form = document.querySelector('form');
            const formData = new FormData(form);
            
            // Validasi form
            const requiredFields = ['namaKegiatan', 'tanggalKegiatan', 'instansi', 'alamat', 'maksudTujuan'];
            let isValid = true;
            
            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (!input.value.trim()) {
                    input.style.borderColor = '#dc3545';
                    input.style.boxShadow = '0 0 0 3px rgba(220, 53, 69, 0.1)';
                    isValid = false;
                } else {
                    input.style.borderColor = '#e0e0e0';
                    input.style.boxShadow = 'none';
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