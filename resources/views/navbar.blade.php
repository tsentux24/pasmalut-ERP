<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pasmalut Tools - Admin Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="{{asset('assets/css/style.css')}}" rel="stylesheet">
</head>
<body>
<body>
    <!-- Mobile Menu Toggle -->
    <button class="mobile-menu-toggle" id="mobileMenuToggle">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo">
             <object data="{{ asset('assets/logo.svg') }}" width="55" height="55"> </object>
            <span class="logo-text">Pasmalut ERP</span>
        </div>

        <div class="menu-section">
            <div class="menu-title">Menu Utama</div>
            <div class="menu-item active">
                <i class="bi bi-house-door"></i>
                <span>Dashboard</span>
            </div>
            <div class="menu-item">
                <i class="bi bi-cart"></i>
                <span>Penjualan</span>
            </div>
            <div class="menu-item">
                <i class="bi bi-box-seam"></i>
                <span>Produk</span>
            </div>
            <div class="menu-item">
                <i class="bi bi-people"></i>
                <span>Pelanggan</span>
            </div>
            <div class="menu-item">
                <i class="bi bi-graph-up"></i>
                <span>Analitik</span>
            </div>
        </div>

        <div class="menu-section">
            <div class="menu-title">Manajemen</div>
            <div class="menu-item" id="companySetupMenu">
                <i class="bi bi-building"></i>
                <span>Company Setup</span>
                <i class="bi bi-chevron-down menu-arrow"></i>
            </div>
            <div class="submenu" id="companySetupSubmenu">
                <div class="submenu-item">
                    <i class="bi bi-building"></i>
                    <span>Company Profile</span>
                </div>
                <div class="submenu-item">
                    <a href="c_outlet"><i class="bi bi-diagram-3"></i>
                    <span>Manajemen Cabang</span></a>
                </div>
                <div class="submenu-item">
                    <i class="bi bi-person-badge"></i>
                    <span>Staff Management</span>
                </div>
                <div class="submenu-item">
                    <i class="bi bi-percent"></i>
                    <span>Pengaturan Komisi</span>
                </div>
                <div class="submenu-item">
                    <i class="bi bi-person-gear"></i>
                    <span>Pengaturan Karyawan</span>
                </div>
                <div class="submenu-item">
                    <i class="bi bi-layers"></i>
                    <span>Departemen</span>
                </div>
            </div>

            <div class="menu-item" id="membershipMenu">
                <i class="bi bi-person-vcard"></i>
                <span>Membership</span>
                <i class="bi bi-chevron-down menu-arrow"></i>
            </div>
            <div class="submenu" id="membershipSubmenu">
                <div class="submenu-item">
                    <i class="bi bi-list-ul"></i>
                    <span>Member List</span>
                </div>
                <div class="submenu-item">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Membership Reports</span>
                </div>
            </div>

            <div class="menu-item">
                <i class="bi bi-wallet2"></i>
                <span>Keuangan</span>
            </div>
            <div class="menu-item">
                <i class="bi bi-file-text"></i>
                <span>Laporan</span>
            </div>
        </div>

        <div class="menu-section">
            <div class="menu-title">Pengaturan</div>
            <div class="menu-item">
                <a href="/system_setting"><i class="bi bi-gear"></i>
                <span>Pengaturan Sistem</span></a>
            </div>
            <div class="menu-item">
                <i class="bi bi-person-circle"></i>
                <span>Profil Saya</span>
            </div>
            <div class="menu-item">
                <i class="bi bi-box-arrow-right"></i>
                <span>Keluar</span>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="topbar-icons">
                <div class="icon-wrapper" id="notificationIcon">
                    <i class="bi bi-bell"></i>
                    <div class="badge">3</div>
                </div>
                <div class="icon-wrapper" id="messageIcon">
                    <i class="bi bi-envelope"></i>
                    <div class="badge">5</div>
                </div>
                <div class="icon-wrapper" id="settingsIcon">
                    <i class="bi bi-gear"></i>
                </div>
            </div>

            <div class="user-profile" id="userProfile">
                <div class="user-avatar">AD</div>
                <div class="user-name">Admin User</div>
                <div class="profile-dropdown" id="profileDropdown">
                    <div class="dropdown-item">
                        <i class="bi bi-person-circle"></i>
                        <span>Profil Saya</span>
                    </div>
                    <div class="dropdown-item">
                        <i class="bi bi-gear"></i>
                        <span>Pengaturan</span>
                    </div>
                    <div class="dropdown-item">
                        <i class="bi bi-question-circle"></i>
                        <span>Bantuan</span>
                    </div>
                    <div class="dropdown-item">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </div>
                </div>
            </div>
        </div>
