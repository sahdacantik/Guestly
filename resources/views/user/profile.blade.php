<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    <style>
        /* Essential for full height layout */
        html, body {
            height: 100%;
        }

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
            flex: 1; 
            width: 100%; /* Ensure container takes full width up to max-width */
        }

        .profile-card {
            background: linear-gradient(135deg, #a8b5a0 0%, #9ba593 100%);
            border-radius: 20px;
            padding: 40px;
            margin-bottom: 30px;
            box-shadow: 0 8px 32px rgba(0,0,0,0.1);
            position: relative;
            overflow: hidden;
        }

        .profile-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255,255,255,0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
        }

        .profile-content {
            position: relative;
            z-index: 1;
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: url('images/profile.svg') center/cover; /* Corrected path */
            border: 4px solid rgba(255,255,255,0.3);
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .profile-avatar:hover {
            transform: scale(1.05);
            box-shadow: 0 6px 25px rgba(0,0,0,0.3);
        }

        .profile-info {
            flex: 1;
        }

        .profile-name {
            color: #2c3e50;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .profile-role {
            color: #34495e;
            font-size: 1.3rem;
            font-weight: 500;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .profile-email {
            color: #2c3e50;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .edit-btn {
            background: rgba(255,255,255,0.9);
            border: none;
            padding: 12px 24px;
            border-radius: 25px;
            color: #2c3e50;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
            backdrop-filter: blur(10px);
        }

        .edit-btn:hover {
            background: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
        }

        .logout-section {
            text-align: center;
            margin: 40px 0;
        }

        .logout-btn {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            color: white;
            border: none;
            padding: 15px 40px;
            border-radius: 25px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(231, 76, 60, 0.3);
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }

        .icon-user::before { content: "👤"; }
        .icon-briefcase::before { content: "💼"; }
        .icon-mail::before { content: "✉️"; }
        .icon-clock::before { content: "🕐"; }
        .icon-location::before { content: "📍"; }
        .icon-edit::before { content: "✏️"; }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 10000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: white;
            margin: auto;
            padding: 30px;
            border-radius: 20px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: modalSlideIn 0.3s ease-out;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f0f0f0;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #2c3e50;
            margin: 0;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 30px;
            cursor: pointer;
            color: #999;
            padding: 0;
            line-height: 1;
            transition: color 0.3s ease;
        }

        .close-btn:hover {
            color: #e74c3c;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 1rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
            outline: none;
        }

        .form-input:focus {
            border-color: #A9B1A0;
            background: white;
            box-shadow: 0 0 0 3px rgba(169, 177, 160, 0.1);
        }

        .modal-actions {
            display: flex;
            gap: 15px;
            margin-top: 30px;
            justify-content: center;
        }

        .btn-save {
            background: linear-gradient(135deg, #A9B1A0, #9ba593);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(169, 177, 160, 0.3);
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(169, 177, 160, 0.4);
        }

        .btn-cancel {
            background: #95a5a6;
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            background: #7f8c8d;
            transform: translateY(-2px);
        }

        /* Photo Upload Modal Styles */
        .upload-modal-content {
            background: white;
            margin: auto;
            padding: 30px;
            border-radius: 20px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            position: relative;
            animation: modalSlideIn 0.3s ease-out;
            text-align: center;
        }

        .upload-modal-title {
            font-size: 1.3rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 25px;
            text-align: left;
        }

        .profile-preview {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #e0e0e0;
            margin: 0 auto 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .profile-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .default-avatar {
            width: 80px;
            height: 80px;
            background: #bbb;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .default-avatar::before {
            content: "👤";
            font-size: 40px;
            color: white;
        }

        .upload-section {
            margin-bottom: 25px;
        }

        .upload-label {
            display: block;
            font-size: 1rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            text-align: left;
        }

        .file-input-wrapper {
            position: relative;
            display: inline-block;
            width: 100%;
            margin-bottom: 20px;
        }

        .file-input {
            position: absolute;
            left: -9999px;
            opacity: 0;
        }

        .file-input-display {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e0e0e0;
            border-radius: 25px;
            background: #f8f9fa;
            font-size: 1rem;
            text-align: left;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .file-input-display:hover {
            border-color: #A9B1A0;
            background: white;
        }

        .choose-file-btn {
            background: #95a5a6;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 15px;
            font-size: 0.9rem;
            font-weight: 500;
            cursor: pointer;
            flex-shrink: 0;
        }

        .file-name {
            color: #666;
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .upload-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
        }

        .btn-upload {
            background: linear-gradient(135deg, #6c9bd1, #5a87c7);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(108, 155, 209, 0.3);
        }

        .btn-upload:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(108, 155, 209, 0.4);
        }

        .btn-upload:disabled {
            background: #95a5a6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        @media (max-width: 768px) {
            .profile-content {
                flex-direction: column;
                text-align: center;
            }

            .profile-name {
                font-size: 2rem;
            }

            .container {
                padding: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <div class="header-content-wrapper">
            <div class="header-left">
                <button class="back-btn" onclick="window.history.back()">←</button> 
                <div class="logo-box">
                    <img src="images/logo_bogor.svg" alt="Logo Bogor">
                </div>
            </div>
            <div class="header-right">
                <span class="admin-text">Admin</span>
                <div class="info-icon" onclick="navigateTo('notifikasi')">
                    <img src="images/icon_detail.svg" alt="Informasi">
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="profile-card">
            <div class="profile-content">
                <div class="profile-avatar" onclick="openUploadModal()"></div>
                <div class="profile-info">
                    <h1 class="profile-name">
                        <span class="icon-user"></span>
                        Admin
                    </h1>
                    <div class="profile-role">
                        <span class="icon-briefcase"></span>
                        Admin
                    </div>
                    <div class="profile-email">
                        <span class="icon-mail"></span>
                        dprdbgr@gmail.com
                    </div>
                </div>
                <button class="edit-btn">
                    <span class="icon-edit"></span>
                    Edit
                </button>
            </div>
        </div>

        <div class="logout-section">
            <button class="logout-btn" onclick="logout()">Logout</button>
        </div>
    </div>

    <div id="uploadModal" class="modal">
        <div class="upload-modal-content">
            <div class="modal-header">
                <h2 class="upload-modal-title">Ubah Foto Profile</h2>
                <button class="close-btn" onclick="closeUploadModal()">×</button>
            </div>
            
            <div class="profile-preview">
                <div class="default-avatar" id="avatarPreview"></div>
            </div>
            
            <div class="upload-section">
                <label class="upload-label">Upload Foto Profile Baru</label>
                <div class="file-input-wrapper">
                    <input type="file" id="photoFile" class="file-input" accept="image/*" onchange="handleFileSelect(this)">
                    <div class="file-input-display" onclick="document.getElementById('photoFile').click()">
                        <button type="button" class="choose-file-btn">Choose File</button>
                        <span class="file-name" id="fileName">No file Choose</span>
                    </div>
                </div>
            </div>
            
            <div class="upload-actions">
                <button type="button" class="btn-upload" id="uploadBtn" onclick="uploadPhoto()" disabled>Upload Foto</button>
            </div>
        </div>
    </div>

    <div id="editModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title">Edit Data Personal</h2>
                <button class="close-btn" onclick="closeEditModal()">×</button>
            </div>
            
            <form id="editForm">
                <div class="form-group">
                    <label class="form-label">Nama</label>
                    <input type="text" class="form-input" id="editName" value="Admin" placeholder="Masukkan nama">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-input" id="editEmail" value="dprdbgr@gmail.com" placeholder="Masukkan email">
                </div>
                
                <div class="modal-actions">
                    <button type="button" class="btn-save" onclick="saveChanges()">Simpan Perubahan</button>
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function logout() {
            if (confirm('Apakah Anda yakin ingin logout?')) {
                 window.location.href = '/login';
            }
        }

        // Fungsi untuk membuka modal edit
        function openEditModal() {
            document.getElementById('editModal').classList.add('show');
            document.body.style.overflow = 'hidden'; // Prevent scrolling
        }

        // Fungsi untuk menutup modal edit
        function closeEditModal() {
            document.getElementById('editModal').classList.remove('show');
            document.body.style.overflow = 'auto'; // Allow scrolling
        }

        // Fungsi untuk membuka modal upload foto
        function openUploadModal() {
            document.getElementById('uploadModal').classList.add('show');
            document.body.style.overflow = 'hidden';
        }

        // Fungsi untuk menutup modal upload foto
        function closeUploadModal() {
            document.getElementById('uploadModal').classList.remove('show');
            document.body.style.overflow = 'auto';
            // Reset form
            document.getElementById('photoFile').value = '';
            document.getElementById('fileName').textContent = 'No file Choose';
            document.getElementById('uploadBtn').disabled = true;
            // Reset preview
            const preview = document.getElementById('avatarPreview');
            preview.innerHTML = '';
            preview.className = 'default-avatar';
        }

        // Fungsi untuk handle file selection
        function handleFileSelect(input) {
            const file = input.files[0];
            const fileName = document.getElementById('fileName');
            const uploadBtn = document.getElementById('uploadBtn');
            const preview = document.getElementById('avatarPreview');

            if (file) {
                fileName.textContent = file.name;
                uploadBtn.disabled = false;

                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                    preview.className = 'profile-preview';
                };
                reader.readAsDataURL(file);
            } else {
                fileName.textContent = 'No file Choose';
                uploadBtn.disabled = true;
                preview.innerHTML = '';
                preview.className = 'default-avatar';
            }
        }

        // Fungsi untuk upload foto
        function uploadPhoto() {
            const fileInput = document.getElementById('photoFile');
            const file = fileInput.files[0];

            if (!file) {
                alert('Silakan pilih file foto terlebih dahulu!');
                return;
            }

            // Validasi file type
            if (!file.type.startsWith('image/')) {
                alert('File yang dipilih harus berupa gambar!');
                return;
            }

            // Validasi file size (max 5MB)
            if (file.size > 5 * 1024 * 1024) {
                alert('Ukuran file tidak boleh lebih dari 5MB!');
                return;
            }

            // Update profile avatar
            const reader = new FileReader();
            reader.onload = function(e) {
                const profileAvatar = document.querySelector('.profile-avatar');
                profileAvatar.style.backgroundImage = `url(${e.target.result})`;
                profileAvatar.style.backgroundSize = 'cover';
                profileAvatar.style.backgroundPosition = 'center';
            };
            reader.readAsDataURL(file);

            // Close modal
            closeUploadModal();
            
            // Show success message
            alert('Foto profile berhasil diupdate!');
        }

        // Fungsi untuk menyimpan perubahan
        function saveChanges() {
            const name = document.getElementById('editName').value;
            const email = document.getElementById('editEmail').value;

            // Validasi input
            if (!name.trim() || !email.trim()) {
                alert('Semua field harus diisi!');
                return;
            }

            // Update profile display
            document.querySelector('.profile-name').innerHTML = `
                <span class="icon-user"></span>
                ${name}
            `;
            document.querySelector('.profile-email').innerHTML = `
                <span class="icon-mail"></span>
                ${email}
            `;

            // Close modal
            closeEditModal();
            
            // Show success message
            alert('Data berhasil diupdate!');
        }

        // Event listener untuk tombol edit
        document.querySelector('.edit-btn').addEventListener('click', function() {
            openEditModal();
        });

        // Close modal when clicking outside
        document.getElementById('editModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeEditModal();
            }
        });

        // Close upload modal when clicking outside
        document.getElementById('uploadModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeUploadModal();
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                if (document.getElementById('editModal').classList.contains('show')) {
                    closeEditModal();
                }
                if (document.getElementById('uploadModal').classList.contains('show')) {
                    closeUploadModal();
                }
            }
        });

        // Animasi hover untuk card
        const cards = document.querySelectorAll('.profile-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
            });
        });

        // Navigation functions (placeholder)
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