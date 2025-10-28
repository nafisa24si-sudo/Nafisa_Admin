<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AdminPanel - Dashboard Profil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #4361ee;
            --secondary: #3f37c9;
            --success: #4cc9f0;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --sidebar-width: 250px;
            --header-height: 60px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            display: flex;
            background-color: #f5f7fb;
            color: var(--dark);
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(to bottom, var(--primary), var(--secondary));
            color: white;
            position: fixed;
            padding: 20px 0;
            transition: all 0.3s;
            z-index: 1000;
        }

        .logo {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 20px;
        }

        .logo h2 {
            font-size: 1.5rem;
            display: flex;
            align-items: center;
        }

        .logo h2 i {
            margin-right: 10px;
            font-size: 1.8rem;
        }

        .menu-item {
            padding: 12px 20px;
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .menu-item:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        .menu-item.active {
            background-color: rgba(255, 255, 255, 0.2);
            border-left: 4px solid white;
        }

        .menu-item i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 20px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0 20px;
            border-bottom: 1px solid var(--light-gray);
            margin-bottom: 20px;
        }

        .search-bar {
            display: flex;
            align-items: center;
            background-color: white;
            border-radius: 30px;
            padding: 8px 15px;
            width: 300px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .search-bar input {
            border: none;
            outline: none;
            padding: 5px 10px;
            width: 100%;
            background: transparent;
        }

        .user-profile {
            display: flex;
            align-items: center;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            margin-right: 10px;
        }

        .user-info h4 {
            font-size: 0.9rem;
            margin-bottom: 2px;
        }

        .user-info p {
            font-size: 0.8rem;
            color: var(--gray);
        }

        /* Dashboard Content */
        .dashboard-title {
            margin-bottom: 20px;
        }

        .dashboard-title h1 {
            font-size: 1.8rem;
            color: var(--dark);
        }

        .dashboard-title p {
            color: var(--gray);
        }

        .stats-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .stat-card.primary {
            border-top: 4px solid var(--primary);
        }

        .stat-card.success {
            border-top: 4px solid var(--success);
        }

        .stat-card.warning {
            border-top: 4px solid #ff9e00;
        }

        .stat-card.danger {
            border-top: 4px solid #e63946;
        }

        .stat-value {
            font-size: 1.8rem;
            font-weight: bold;
            margin: 10px 0;
        }

        .stat-title {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .stat-change {
            display: flex;
            align-items: center;
            font-size: 0.8rem;
            margin-top: 10px;
        }

        .stat-change.positive {
            color: #2ecc71;
        }

        .stat-change.negative {
            color: #e74c3c;
        }

        .content-row {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-container, .profile-container, .crud-container {
            background-color: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .chart-header, .profile-header, .crud-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .chart-header h3, .profile-header h3, .crud-header h3 {
            font-size: 1.2rem;
        }

        .chart-actions, .profile-actions, .crud-actions {
            display: flex;
            gap: 10px;
        }

        .btn {
            padding: 6px 12px;
            border-radius: 5px;
            border: none;
            cursor: pointer;
            font-size: 0.8rem;
            transition: all 0.3s;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-success {
            background-color: #2ecc71;
            color: white;
        }

        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }

        .btn-outline {
            background-color: transparent;
            border: 1px solid var(--gray);
            color: var(--gray);
        }

        .profile-info {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px 0;
        }

        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background-color: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .profile-name {
            font-size: 1.3rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .profile-role {
            color: var(--gray);
            margin-bottom: 15px;
        }

        .profile-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 15px;
            width: 100%;
            margin: 20px 0;
        }

        .profile-stat {
            text-align: center;
            padding: 10px;
        }

        .profile-stat-value {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .profile-stat-label {
            font-size: 0.8rem;
            color: var(--gray);
        }

        .profile-actions-full {
            display: flex;
            gap: 10px;
            width: 100%;
            margin-top: 10px;
        }

        .profile-actions-full .btn {
            flex: 1;
            text-align: center;
        }

        /* CRUD Styles */
        .crud-form {
            background-color: var(--light-gray);
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ced4da;
            border-radius: 4px;
            font-size: 0.9rem;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        .table-container {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table th, .data-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid var(--light-gray);
        }

        .data-table th {
            background-color: var(--light);
            font-weight: 600;
        }

        .data-table tr:hover {
            background-color: rgba(0, 0, 0, 0.02);
        }

        .action-buttons {
            display: flex;
            gap: 5px;
        }

        .action-btn {
            padding: 5px 8px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.8rem;
        }

        .edit-btn {
            background-color: #ffc107;
            color: #212529;
        }

        .delete-btn {
            background-color: #dc3545;
            color: white;
        }

        @media (max-width: 992px) {
            .content-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                overflow: hidden;
            }
            
            .sidebar .menu-text {
                display: none;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .logo h2 span {
                display: none;
            }
            
            .stats-container {
                grid-template-columns: 1fr;
            }
            
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="logo">
            <h2><i class="fas fa-chart-line"></i> <span>Profil Desa</span></h2>
        </div>
        <div class="menu">
            <div class="menu-item active">
                <i class="fas fa-tachometer-alt"></i>
                <span class="menu-text">Dashboard</span>
            </div>
            <div class="menu-item">
                <i class="fas fa-user"></i>
                <span class="menu-text">Profil</span>
            </div>
            <div class="menu-item">
                <i class="fas fa-users"></i>
                <span class="menu-text">Kategori Berita</span>
            </div>
            <div class="menu-item">
                <i class="fas fa-shopping-cart"></i>
                <span class="menu-text">Berita</span>
            </div>
            <div class="menu-item">
                <i class="fas fa-chart-bar"></i>
                <span class="menu-text">Agenda</span>
            </div>
            <div class="menu-item">
                <i class="fas fa-cog"></i>
                <span class="menu-text">Pengaturan</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari di sini...">
            </div>
            <div class="user-profile">
                <div class="user-avatar">AS</div>
                <div class="user-info">
                    <h4>Admin Situs</h4>
                    <p>Administrator</p>
                </div>
            </div>
        </div>

        <div class="dashboard-title">
            <h1>Dashboard Profil</h1>
            <p>Ringkasan aktivitas dan statistik profil pengguna</p>
        </div>

        <div class="stats-container">
            <div class="stat-card primary">
                <div class="stat-title">Total Pengunjung</div>
                <div class="stat-value">24,568</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i> 12% dari bulan lalu
                </div>
            </div>
            <div class="stat-card success">
                <div class="stat-title">Pengguna Aktif</div>
                <div class="stat-value">8,742</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i> 5% dari bulan lalu
                </div>
            </div>
            <div class="stat-card warning">
                <div class="stat-title">Pertumbuhan Profil</div>
                <div class="stat-value">78%</div>
                <div class="stat-change positive">
                    <i class="fas fa-arrow-up"></i> 8% dari bulan lalu
                </div>
            </div>
            <div class="stat-card danger">
                <div class="stat-title">Tingkat Retensi</div>
                <div class="stat-value">92%</div>
                <div class="stat-change negative">
                    <i class="fas fa-arrow-down"></i> 2% dari bulan lalu
                </div>
            </div>
        </div>

        <div class="content-row">
            <div class="chart-container">
                <div class="chart-header">
                    <h3>Aktivitas Profil</h3>
                    <div class="chart-actions">
                        <button class="btn btn-outline">Harian</button>
                        <button class="btn btn-outline">Mingguan</button>
                        <button class="btn btn-primary">Bulanan</button>
                    </div>
                </div>
                <div class="chart-placeholder">
                    <!-- Di sini biasanya akan ada grafik/chart -->
                    <div style="height: 300px; background-color: #f8f9fa; border-radius: 5px; display: flex; align-items: center; justify-content: center; color: var(--gray);">
                        <p>Grafik Aktivitas Profil</p>
                    </div>
                </div>
            </div>

            <div class="profile-container">
                <div class="profile-header">
                    <h3>Profil Saya</h3>
                    <div class="profile-actions">
                        <button class="btn btn-outline"><i class="fas fa-edit"></i></button>
                    </div>
                </div>
                <div class="profile-info">
                    <div class="profile-avatar">AS</div>
                    <div class="profile-name">Admin Situs</div>
                    <div class="profile-role">Administrator</div>
                    
                    <div class="profile-stats">
                        <div class="profile-stat">
                            <div class="profile-stat-value">245</div>
                            <div class="profile-stat-label">Pengikut</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-value">1.2K</div>
                            <div class="profile-stat-label">Mengikuti</div>
                        </div>
                        <div class="profile-stat">
                            <div class="profile-stat-value">48</div>
                            <div class="profile-stat-label">Posting</div>
                        </div>
                    </div>
                    
                    <div class="profile-actions-full">
                        <button class="btn btn-primary">Edit Profil</button>
                        <button class="btn btn-outline">Bagikan</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- CRUD Section -->
        <div class="crud-container">
            <div class="crud-header">
                <h3>Kelola Anggota</h3>
                <div class="crud-actions">
                    <button class="btn btn-primary" id="addMemberBtn">
                        <i class="fas fa-plus"></i> Tambah Anggota
                    </button>
                </div>
            </div>

            <div class="crud-form" id="memberForm" style="display: none;">
                <h4 style="margin-bottom: 15px;" id="formTitle">Tambah Anggota Baru</h4>
                <div class="form-row">
                    <div class="form-group">
                        <label for="memberName">Nama Lengkap</label>
                        <input type="text" id="memberName" class="form-control" placeholder="Masukkan nama lengkap">
                    </div>
                    <div class="form-group">
                        <label for="memberEmail">Email</label>
                        <input type="email" id="memberEmail" class="form-control" placeholder="Masukkan email">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label for="memberPhone">Telepon</label>
                        <input type="text" id="memberPhone" class="form-control" placeholder="Masukkan nomor telepon">
                    </div>
                    <div class="form-group">
                        <label for="memberRole">Peran</label>
                        <select id="memberRole" class="form-control">
                            <option value="">Pilih peran</option>
                            <option value="Admin">Admin</option>
                            <option value="Editor">Editor</option>
                            <option value="Viewer">Viewer</option>
                        </select>
                    </div>
                </div>
                <div class="form-group">
                    <label for="memberAddress">Alamat</label>
                    <textarea id="memberAddress" class="form-control" rows="2" placeholder="Masukkan alamat"></textarea>
                </div>
                <div style="display: flex; gap: 10px; justify-content: flex-end;">
                    <button type="button" class="btn btn-outline" id="cancelBtn">Batal</button>
                    <button type="button" class="btn btn-success" id="saveMemberBtn">Simpan</button>
                </div>
            </div>

            <div class="table-container">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Telepon</th>
                            <th>Peran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="membersTable">
                        <!-- Data anggota akan dimasukkan di sini oleh JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Data contoh anggota
        let members = [
            { id: 1, name: "Ahmad Surya", email: "ahmad.surya@example.com", phone: "081234567890", role: "Admin", address: "Jl. Merdeka No. 123, Jakarta" },
            { id: 2, name: "Budi Santoso", email: "budi.santoso@example.com", phone: "081298765432", role: "Editor", address: "Jl. Sudirman No. 45, Bandung" },
            { id: 3, name: "Citra Lestari", email: "citra.lestari@example.com", phone: "081112223344", role: "Viewer", address: "Jl. Gatot Subroto No. 67, Surabaya" }
        ];

        let currentEditingId = null;

        // Fungsi untuk menampilkan data anggota di tabel
        function renderMembersTable() {
            const tableBody = document.getElementById('membersTable');
            tableBody.innerHTML = '';

            members.forEach(member => {
                const row = document.createElement('tr');
                row.innerHTML = `
                    <td>${member.name}</td>
                    <td>${member.email}</td>
                    <td>${member.phone}</td>
                    <td>${member.role}</td>
                    <td>
                        <div class="action-buttons">
                            <button class="action-btn edit-btn" onclick="editMember(${member.id})">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button class="action-btn delete-btn" onclick="deleteMember(${member.id})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                `;
                tableBody.appendChild(row);
            });
        }

        // Fungsi untuk menampilkan/menyembunyikan form
        function toggleForm(show, isEditing = false) {
            const form = document.getElementById('memberForm');
            const formTitle = document.getElementById('formTitle');
            
            if (show) {
                form.style.display = 'block';
                formTitle.textContent = isEditing ? 'Edit Anggota' : 'Tambah Anggota Baru';
            } else {
                form.style.display = 'none';
                clearForm();
                currentEditingId = null;
            }
        }

        // Fungsi untuk mengosongkan form
        function clearForm() {
            document.getElementById('memberName').value = '';
            document.getElementById('memberEmail').value = '';
            document.getElementById('memberPhone').value = '';
            document.getElementById('memberRole').value = '';
            document.getElementById('memberAddress').value = '';
        }

        // Fungsi untuk menambah anggota baru
        function addMember() {
            const name = document.getElementById('memberName').value;
            const email = document.getElementById('memberEmail').value;
            const phone = document.getElementById('memberPhone').value;
            const role = document.getElementById('memberRole').value;
            const address = document.getElementById('memberAddress').value;

            if (!name || !email || !phone || !role) {
                alert('Harap isi semua field yang wajib!');
                return;
            }

            const newMember = {
                id: members.length > 0 ? Math.max(...members.map(m => m.id)) + 1 : 1,
                name,
                email,
                phone,
                role,
                address
            };

            members.push(newMember);
            renderMembersTable();
            toggleForm(false);
            alert('Anggota berhasil ditambahkan!');
        }

        // Fungsi untuk mengedit anggota
        function editMember(id) {
            const member = members.find(m => m.id === id);
            if (!member) return;

            document.getElementById('memberName').value = member.name;
            document.getElementById('memberEmail').value = member.email;
            document.getElementById('memberPhone').value = member.phone;
            document.getElementById('memberRole').value = member.role;
            document.getElementById('memberAddress').value = member.address;

            currentEditingId = id;
            toggleForm(true, true);
        }

        // Fungsi untuk memperbarui anggota
        function updateMember() {
            if (currentEditingId === null) return;

            const name = document.getElementById('memberName').value;
            const email = document.getElementById('memberEmail').value;
            const phone = document.getElementById('memberPhone').value;
            const role = document.getElementById('memberRole').value;
            const address = document.getElementById('memberAddress').value;

            if (!name || !email || !phone || !role) {
                alert('Harap isi semua field yang wajib!');
                return;
            }

            const memberIndex = members.findIndex(m => m.id === currentEditingId);
            if (memberIndex !== -1) {
                members[memberIndex] = {
                    ...members[memberIndex],
                    name,
                    email,
                    phone,
                    role,
                    address
                };

                renderMembersTable();
                toggleForm(false);
                alert('Data anggota berhasil diperbarui!');
            }
        }

        // Fungsi untuk menghapus anggota
        function deleteMember(id) {
            if (confirm('Apakah Anda yakin ingin menghapus anggota ini?')) {
                members = members.filter(m => m.id !== id);
                renderMembersTable();
                alert('Anggota berhasil dihapus!');
            }
        }

        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            renderMembersTable();

            document.getElementById('addMemberBtn').addEventListener('click', function() {
                toggleForm(true);
            });

            document.getElementById('cancelBtn').addEventListener('click', function() {
                toggleForm(false);
            });

            document.getElementById('saveMemberBtn').addEventListener('click', function() {
                if (currentEditingId) {
                    updateMember();
                } else {
                    addMember();
                }
            });

            // Menambahkan interaksi sederhana untuk menu sidebar
            document.querySelectorAll('.menu-item').forEach(item => {
                item.addEventListener('click', function() {
                    document.querySelectorAll('.menu-item').forEach(i => {
                        i.classList.remove('active');
                    });
                    this.classList.add('active');
                });
            });
        });
    </script>
</body>
</html>