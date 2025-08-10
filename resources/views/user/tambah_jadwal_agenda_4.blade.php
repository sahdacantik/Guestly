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
            max-width: 700px;
            margin: 100px auto 0;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .form-header {
            background: #6b7c5b;
            padding: 40px 30px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .form-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grid" width="10" height="10" patternUnits="userSpaceOnUse"><path d="M 10 0 L 0 0 0 10" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="0.5"/></pattern></defs><rect width="100" height="100" fill="url(%23grid)" /></svg>');
            opacity: 0.3;
        }

        .form-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: white;
            margin: 0;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .form-content {
            padding: 50px;
            background: white;
        }

        .form-group {
            margin-bottom: 35px;
            position: relative;
        }

        .form-group label {
            display: block;
            margin-bottom: 12px;
            font-weight: 600;
            color: #374151;
            font-size: 16px;
            transition: all 0.3s ease;
        }

        .form-control {
            width: 100%;
            padding: 18px 24px;
            border: 2px solid #e5e7eb;
            border-radius: 16px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #f9fafb;
            color: #374151;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: #C3C4AC;
            background: white;
            box-shadow: 0 0 0 4px rgba(195, 196, 172, 0.1);
            transform: translateY(-2px);
        }

        .form-control::placeholder {
            color: #9ca3af;
            font-weight: 400;
        }

        .time-group {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            color: #9ca3af;
            pointer-events: none;
            transition: all 0.3s ease;
        }

        .form-control:focus + .input-icon {
            color: #C3C4AC;
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
            padding-top: 18px;
        }

        .submit-container {
            padding: 0 50px 50px;
            background: white;
        }

        .btn-submit {
            width: 100%;
            background: #6b7c5b;
            color: white;
            border: none;
            padding: 20px 32px;
            border-radius: 16px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(195, 196, 172, 0.3);
        }

        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 40px rgba(195, 196, 172, 0.4);
        }

        .btn-submit:hover::before {
            left: 100%;
        }

        .btn-submit:active {
            transform: translateY(-1px);
        }

        /* Form animations */
        .form-group {
            opacity: 0;
            animation: slideInUp 0.6s ease forwards;
        }

        .form-group:nth-child(1) { animation-delay: 0.1s; }
        .form-group:nth-child(2) { animation-delay: 0.2s; }
        .form-group:nth-child(3) { animation-delay: 0.3s; }
        .form-group:nth-child(4) { animation-delay: 0.4s; }
        .form-group:nth-child(5) { animation-delay: 0.5s; }
        .form-group:nth-child(6) { animation-delay: 0.6s; }
        .form-group:nth-child(7) { animation-delay: 0.7s; }

        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Floating labels effect */
        .floating-label {
            position: relative;
        }

        .floating-label input:focus + label,
        .floating-label input:not(:placeholder-shown) + label {
            transform: translateY(-8px) scale(0.9);
            color: #C3C4AC;
            font-weight: 600;
        }

        /* Custom date/time input styling */
        input[type="date"]::-webkit-calendar-picker-indicator,
        input[type="time"]::-webkit-calendar-picker-indicator {
            opacity: 0;
        }

        /* Mobile responsive */
        @media (max-width: 768px) {
            body {
                padding: 10px;
            }

            .header {
                padding: 12px 20px;
            }

            .container {
                margin-top: 80px;
                border-radius: 20px;
            }

            .form-header {
                padding: 30px 25px;
            }

            .form-header h1 {
                font-size: 26px;
            }

            .form-content,
            .submit-container {
                padding: 30px 25px;
            }

            .time-group {
                grid-template-columns: 1fr;
                gap: 25px;
            }

            .form-control {
                padding: 16px 20px;
                font-size: 16px;
            }

            .btn-submit {
                padding: 18px 28px;
                font-size: 16px;
            }
        }

        /* Error states */
        .form-control.error {
            border-color: #ef4444;
            background-color: #fef2f2;
            animation: shake 0.3s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        /* Success feedback */
        .success-message {
            background: linear-gradient(135deg, #10b981, #059669);
            color: white;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: none;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        .success-message.show {
            display: flex;
            animation: slideInDown 0.5s ease;
        }

        @keyframes slideInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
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
        <div class="form-header">
            <h1>Form Tambah Jadwal Agenda Kegiatan</h1>
        </div>

        <div class="success-message" id="successMessage">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path d="M9 12l2 2 4-4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="12" cy="12" r="10" stroke-width="2"/>
            </svg>
            Data jadwal agenda berhasil disimpan!
        </div>

        <div class="form-content">
            <div class="form-group">
                <label for="namaKegiatan">Nama Kegiatan</label>
                <div class="input-wrapper">
                    <input 
                        type="text" 
                        id="namaKegiatan" 
                        name="namaKegiatan" 
                        class="form-control" 
                        placeholder="Masukkan nama kegiatan"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="tanggalKegiatan">Tanggal Kegiatan</label>
                <div class="input-wrapper">
                    <input 
                        type="date" 
                        id="tanggalKegiatan" 
                        name="tanggalKegiatan" 
                        class="form-control"
                        required
                    >
                    <span class="input-icon">📅</span>
                </div>
            </div>

            <div class="time-group">
                <div class="form-group">
                    <label for="waktuMulai">Waktu Mulai</label>
                    <div class="input-wrapper">
                        <input 
                            type="time" 
                            id="waktuMulai" 
                            name="waktuMulai" 
                            class="form-control"
                            required
                        >
                        <span class="input-icon">🕐</span>
                    </div>
                </div>

                <div class="form-group">
                    <label for="waktuSelesai">Waktu Selesai</label>
                    <div class="input-wrapper">
                        <input 
                            type="time" 
                            id="waktuSelesai" 
                            name="waktuSelesai" 
                            class="form-control"
                            required
                        >
                        <span class="input-icon">🕐</span>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="lokasiKegiatan">Lokasi Kegiatan</label>
                <div class="input-wrapper">
                    <input 
                        type="text" 
                        id="lokasiKegiatan" 
                        name="lokasiKegiatan" 
                        class="form-control" 
                        placeholder="Masukkan lokasi kegiatan"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="penanggungJawab">Penanggung Jawab</label>
                <div class="input-wrapper">
                    <input 
                        type="text" 
                        id="penanggungJawab" 
                        name="penanggungJawab" 
                        class="form-control" 
                        placeholder="Masukkan nama penanggung jawab"
                        required
                    >
                </div>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <div class="input-wrapper">
                    <textarea 
                        id="deskripsi" 
                        name="deskripsi" 
                        class="form-control" 
                        placeholder="Masukkan deskripsi kegiatan (opsional)"
                        rows="4"
                    ></textarea>
                </div>
            </div>
        </div>

        <div class="submit-container">
            <button type="submit" class="btn-submit" onclick="submitForm()">
                Simpan Jadwal Agenda
            </button>
        </div>
    </div>

    <script>
        function submitForm() {
            const requiredFields = ['namaKegiatan', 'tanggalKegiatan', 'waktuMulai', 'waktuSelesai', 'lokasiKegiatan', 'penanggungJawab'];
            let isValid = true;
            
            // Reset error states
            document.querySelectorAll('.form-control').forEach(input => {
                input.classList.remove('error');
            });
            
            // Validate required fields
            requiredFields.forEach(field => {
                const input = document.getElementById(field);
                if (!input.value.trim()) {
                    input.classList.add('error');
                    isValid = false;
                }
            });
            
            if (!isValid) {
                // Scroll to first error
                const firstError = document.querySelector('.form-control.error');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
                return;
            }
            
            // Validate time logic
            const waktuMulai = document.getElementById('waktuMulai').value;
            const waktuSelesai = document.getElementById('waktuSelesai').value;
            
            if (waktuMulai && waktuSelesai && waktuSelesai <= waktuMulai) {
                const waktuSelesaiInput = document.getElementById('waktuSelesai');
                waktuSelesaiInput.classList.add('error');
                waktuSelesaiInput.focus();
                alert('Waktu selesai harus setelah waktu mulai!');
                return;
            }
            
            // Show success message
            const successMessage = document.getElementById('successMessage');
            successMessage.classList.add('show');
            
            // Simulate loading
            const submitBtn = document.querySelector('.btn-submit');
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Menyimpan...';
            submitBtn.disabled = true;
            
            setTimeout(() => {
                // Reset form
                requiredFields.forEach(field => {
                    document.getElementById(field).value = '';
                });
                document.getElementById('deskripsi').value = '';
                
                // Reset button
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
                
                // Hide success message after 3 seconds
                setTimeout(() => {
                    successMessage.classList.remove('show');
                }, 3000);
                
                // Scroll to top
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }, 1500);
        }

        function goBack() {
            if (window.history.length > 1) {
                window.history.back();
            } else {
                window.location.href = '/';
            }
        }

        // Time validation on change
        document.getElementById('waktuSelesai').addEventListener('change', function() {
            const waktuMulai = document.getElementById('waktuMulai').value;
            const waktuSelesai = this.value;
            
            if (waktuMulai && waktuSelesai && waktuSelesai <= waktuMulai) {
                this.classList.add('error');
                setTimeout(() => {
                    alert('Waktu selesai harus setelah waktu mulai!');
                }, 100);
            } else {
                this.classList.remove('error');
            }
        });

        // Enhanced focus effects
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.parentElement.style.transform = 'scale(1.02)';
                this.parentElement.parentElement.style.transition = 'all 0.3s ease';
            });

            input.addEventListener('blur', function() {
                this.parentElement.parentElement.style.transform = 'scale(1)';
                this.classList.remove('error');
            });
        });
    </script>
</body>
</html>