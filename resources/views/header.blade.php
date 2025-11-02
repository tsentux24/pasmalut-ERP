 <!-- Toast Notification -->
    <div class="toast" id="toast">
        <i class="bi bi-check-circle-fill toast-icon"></i>
        <span class="toast-message">Pengaturan berhasil disimpan!</span>
    </div>

    <!-- Notification Modal -->
    <div class="modal" id="notificationModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Notifikasi</div>
                <button class="modal-close" id="notificationClose">&times;</button>
            </div>
            <div class="modal-body">
                <div class="notification-item">
                    <div class="notification-icon">
                        <i class="bi bi-cart-check"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-title">Pesanan Baru</div>
                        <div class="notification-desc">Pesanan #ORD-2456 telah diterima</div>
                        <div class="notification-time">10 menit yang lalu</div>
                    </div>
                </div>
                <div class="notification-item">
                    <div class="notification-icon">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-title">Pelanggan Baru</div>
                        <div class="notification-desc">PT. Sumber Jaya terdaftar sebagai pelanggan baru</div>
                        <div class="notification-time">1 jam yang lalu</div>
                    </div>
                </div>
                <div class="notification-item">
                    <div class="notification-icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-title">Peringatan Stok</div>
                        <div class="notification-desc">Stok Air Mineral Premium hampir habis</div>
                        <div class="notification-time">2 jam yang lalu</div>
                    </div>
                </div>
                <div class="notification-item">
                    <div class="notification-icon">
                        <i class="bi bi-graph-up-arrow"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-title">Target Tercapai</div>
                        <div class="notification-desc">Target penjualan bulan ini telah tercapai</div>
                        <div class="notification-time">5 jam yang lalu</div>
                    </div>
                </div>
                <div class="notification-item">
                    <div class="notification-icon">
                        <i class="bi bi-credit-card"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-title">Pembayaran Diterima</div>
                        <div class="notification-desc">Pembayaran untuk invoice INV-2023-0012 telah diterima</div>
                        <div class="notification-time">1 hari yang lalu</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" id="notificationMarkAll">Tandai Sudah Dibaca</button>
                <button class="btn btn-primary" id="notificationCloseBtn">Tutup</button>
            </div>
        </div>
    </div>

    <!-- Settings Modal -->
    <div class="modal" id="settingsModal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Pengaturan Sistem</div>
                <button class="modal-close" id="settingsClose">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Tema Aplikasi</label>
                    <select class="form-control" id="themeSelect">
                        <option value="light">Terang</option>
                        <option value="dark">Gelap</option>
                        <option value="auto">Otomatis</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" id="settingsCancel">Batal</button>
                <button class="btn btn-primary" id="settingsSave">Simpan Perubahan</button>
            </div>
        </div>
    </div>

    <script>
        // DOM Elements
        const mobileMenuToggle = document.getElementById('mobileMenuToggle');
        const sidebar = document.getElementById('sidebar');
        const userProfile = document.getElementById('userProfile');
        const profileDropdown = document.getElementById('profileDropdown');
        const notificationIcon = document.getElementById('notificationIcon');
        const notificationModal = document.getElementById('notificationModal');
        const notificationClose = document.getElementById('notificationClose');
        const notificationCloseBtn = document.getElementById('notificationCloseBtn');
        const notificationMarkAll = document.getElementById('notificationMarkAll');
        const settingsIcon = document.getElementById('settingsIcon');
        const settingsModal = document.getElementById('settingsModal');
        const settingsClose = document.getElementById('settingsClose');
        const settingsCancel = document.getElementById('settingsCancel');
        const settingsSave = document.getElementById('settingsSave');
        const companySetupMenu = document.getElementById('companySetupMenu');
        const companySetupSubmenu = document.getElementById('companySetupSubmenu');
        const membershipMenu = document.getElementById('membershipMenu');
        const membershipSubmenu = document.getElementById('membershipSubmenu');
        const toast = document.getElementById('toast');

        // Settings form elements
        const themeSelect = document.getElementById('themeSelect');

        // Load saved settings from localStorage
        function loadSettings() {
            const savedTheme = localStorage.getItem('appTheme') || 'light';

            // Apply settings to form
            themeSelect.value = savedTheme;

            // Apply theme
            applyTheme(savedTheme);
        }

        // Apply theme to the application
        function applyTheme(theme) {
            const body = document.body;

            if (theme === 'dark') {
                body.classList.add('dark-theme');
            } else if (theme === 'light') {
                body.classList.remove('dark-theme');
            } else if (theme === 'auto') {
                // Auto theme based on system preference
                if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
                    body.classList.add('dark-theme');
                } else {
                    body.classList.remove('dark-theme');
                }
            }
        }

        // Save settings to localStorage
        function saveSettings() {
            const theme = themeSelect.value;

            // Save to localStorage
            localStorage.setItem('appTheme', theme);

            // Apply theme
            applyTheme(theme);

            // Show success toast
            showToast('Pengaturan berhasil disimpan!');
        }

        // Show toast notification
        function showToast(message) {
            const toastMessage = toast.querySelector('.toast-message');
            toastMessage.textContent = message;

            toast.classList.add('show');

            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // Mobile Menu Toggle
        mobileMenuToggle.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });

        // User Profile Dropdown
        userProfile.addEventListener('click', (e) => {
            e.stopPropagation();
            profileDropdown.classList.toggle('show');
        });

        // Close dropdown when clicking outside
        document.addEventListener('click', () => {
            profileDropdown.classList.remove('show');
        });

        // Notification Modal
        notificationIcon.addEventListener('click', () => {
            notificationModal.classList.add('show');
        });

        notificationClose.addEventListener('click', () => {
            notificationModal.classList.remove('show');
        });

        notificationCloseBtn.addEventListener('click', () => {
            notificationModal.classList.remove('show');
        });

        notificationMarkAll.addEventListener('click', () => {
            const badges = document.querySelectorAll('.badge');
            badges.forEach(badge => {
                badge.style.display = 'none';
            });
            showToast('Semua notifikasi telah ditandai sudah dibaca!');
            notificationModal.classList.remove('show');
        });

        // Settings Modal
        settingsIcon.addEventListener('click', () => {
            settingsModal.classList.add('show');
        });

        settingsClose.addEventListener('click', () => {
            settingsModal.classList.remove('show');
        });

        settingsCancel.addEventListener('click', () => {
            settingsModal.classList.remove('show');
        });

        settingsSave.addEventListener('click', () => {
            saveSettings();
            settingsModal.classList.remove('show');
        });

        // Menu Toggles
        companySetupMenu.addEventListener('click', () => {
            companySetupSubmenu.classList.toggle('open');
            const arrow = companySetupMenu.querySelector('.menu-arrow');
            arrow.classList.toggle('rotated');
        });

        membershipMenu.addEventListener('click', () => {
            membershipSubmenu.classList.toggle('open');
            const arrow = membershipMenu.querySelector('.menu-arrow');
            arrow.classList.toggle('rotated');
        });

        // Close modals when clicking outside
        window.addEventListener('click', (e) => {
            if (e.target === notificationModal) {
                notificationModal.classList.remove('show');
            }
            if (e.target === settingsModal) {
                settingsModal.classList.remove('show');
            }
        });

        // Load settings when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadSettings();

            // Initialize simple charts (only if needed)
            if (document.getElementById('salesChart')) {
                initializeCharts();
            }
        });

        // Simple chart initialization (only essential charts)
        function initializeCharts() {
            // Only initialize charts that are visible in viewport
            const salesChart = new Chart(document.getElementById('salesChart'), {
                type: 'line',
                data: {
                    labels: ['', '', '', '', '', ''],
                    datasets: [{
                        data: [5, 10, 8, 15, 12, 20],
                        borderColor: '#007bff',
                        borderWidth: 2,
                        fill: false,
                        tension: 0.4,
                        pointRadius: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: { x: { display: false }, y: { display: false } }
                }
            });

            // Main sales trend chart
            const salesTrendChart = new Chart(document.getElementById('salesTrendChart'), {
                type: 'bar',
                data: {
                    labels: ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'],
                    datasets: [{
                        label: 'Penjualan (Rp Juta)',
                        data: [12, 19, 15, 22, 18, 25, 30],
                        backgroundColor: 'rgba(0, 123, 255, 0.7)',
                        borderColor: 'rgba(0, 123, 255, 1)',
                        borderWidth: 1,
                        borderRadius: 8,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } },
                    scales: {
                        y: { beginAtZero: true, grid: { color: 'rgba(0, 0, 0, 0.05)' } },
                        x: { grid: { display: false } }
                    }
                }
            });
        }
    </script>
</body>
</html>
