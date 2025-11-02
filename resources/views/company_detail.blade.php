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
@include('navbar')
    <!-- Main Content -->
    <div class="main-content">
        <!-- Topbar -->
        <div class="topbar">
            <div class="search-bar">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Search...">
            </div>
            <div class="topbar-icons">
                <div class="icon-wrapper" id="settings-icon">
                    <i class="bi bi-gear"></i>
                </div>
                <div class="icon-wrapper" id="notifications-icon">
                    <i class="bi bi-bell"></i>
                    <div class="badge">9</div>
                </div>
                <div class="icon-wrapper">
                    <i class="bi bi-envelope"></i>
                </div>
                <div class="user-profile" id="user-profile">
                    <div class="user-avatar">A</div>
                    <div class="profile-dropdown" id="profile-dropdown">
                        <div class="dropdown-item">
                            <i class="bi bi-person"></i>
                            <span>Profile</span>
                        </div>
                        <div class="dropdown-item">
                            <i class="bi bi-gear"></i>
                            <span>Settings</span>
                        </div>
                        <div class="dropdown-item">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Logout</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid">
            <div class="card">
                <div class="stat-card">
                    <div class="stat-info">
                        <div class="stat-label">Weekly Sales</div>
                        <div class="stat-value">$47K</div>
                        <div class="stat-change">
                            <i class="bi bi-arrow-up"></i> +3.5%
                        </div>
                    </div>
                    <div class="stat-chart">
                        <canvas id="weeklySalesChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="stat-card">
                    <div class="stat-info">
                        <div class="stat-label">Total Order</div>
                        <div class="stat-value">58.4K</div>
                        <div class="stat-change">
                            <i class="bi bi-arrow-up"></i> +13.6%
                        </div>
                    </div>
                    <div class="stat-chart">
                        <canvas id="totalOrderChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="stat-card">
                    <div class="stat-info">
                        <div class="stat-label">Market Share</div>
                        <div class="stat-value">26M</div>
                    </div>
                    <div class="stat-chart">
                        <canvas id="marketShareChart"></canvas>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="stat-card">
                    <div class="stat-info">
                        <div class="stat-label">Weather</div>
                        <div class="stat-value">31°</div>
                        <div class="stat-label">New York City</div>
                    </div>
                    <div>
                        <i class="bi bi-sun" style="font-size: 32px; color: #ffc107;"></i>
                    </div>
                </div>
                <div style="font-size: 12px; color: var(--secondary); margin-top: 10px;">
                    32° / 25°, Precipitation 50%
                </div>
            </div>
        </div>

        <!-- Company Profile Form -->
        <div class="card">
            <h1 class="card-title">Company Profile</h1>
            <form id="companyProfileForm" method="POST" action="/" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @foreach ($company_profiles as $DataCompany)
                <div class="form-group">
                    <label class="form-label" for="companyName">Company Name</label>
                    <div class="input-container">
                        <i class="bi bi-building-fill input-icon"></i>
                        <input type="text" id="companyName" name="company_name" class="form-input" placeholder="Enter company name" value="{{ $DataCompany->company_name }}" required>
                    </div>
                    <div class="form-text">Enter your company's legal name</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="address">Address</label>
                    <div class="input-container">
                        <i class="bi bi-house-add-fill input-icon"></i>
                        <input type="text" id="address" name="alamat" class="form-input" placeholder="Enter company address" value="{{ $DataCompany->alamat }}" required>
                    </div>
                    <div class="form-text">Complete company address</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="email">Company Email</label>
                    <div class="input-container">
                        <i class="bi bi-envelope-at-fill input-icon"></i>
                        <input type="email" id="email" name="email" class="form-input" placeholder="Enter company email" value="{{ $DataCompany->email }}" required>
                    </div>
                    <div class="form-text">Official company email address</div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="phone">Phone</label>
                    <div class="input-container">
                        <i class="bi bi-telephone-fill input-icon"></i>
                        <input type="tel" id="phone" name="phone" class="form-input" placeholder="Enter phone number" value="{{ $DataCompany->phone }}" required>
                    </div>
                    <div class="form-text">Company contact number</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Company Logo</label>
                    <div class="file-upload">
                        <input type="file" id="logoUpload" name="photo" class="file-input" accept="image/*">
                        <label for="logoUpload" class="file-label">Choose File</label>
                        <span id="fileName" class="file-name">No file chosen</span>
                        <div class="checkbox-container">
                            <input type="checkbox" id="resetImage" name="reset_image" class="checkbox">
                            <label for="resetImage">Reset Image</label>
                        </div>
                    </div>

                    <div class="logo-preview" id="logoPreview">
                        @if($DataCompany->photo)
                            <img src="{{ asset('storage/' . $DataCompany->photo) }}" alt="Company Logo">
                        @else
                            <i class="bi bi-image" style="color: #9ca3af; font-size: 24px;"></i>
                        @endif
                    </div>
                    <div class="form-text">Recommended: 200x200px, PNG or JPG format</div>
                </div>
                @endforeach

                <button type="submit" class="update-btn">
                    <i class="bi bi-check-circle"></i>
                    Update Company Profile
                </button>
            </form>
        </div>
    </div>

    <!-- Settings Modal -->
    <div class="modal" id="settings-modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Settings</div>
                <button class="modal-close" id="settings-close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Theme</label>
                    <select class="form-control">
                        <option>Light</option>
                        <option>Dark</option>
                        <option>Auto</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Language</label>
                    <select class="form-control">
                        <option>English</option>
                        <option>Indonesian</option>
                        <option>Spanish</option>
                        <option>French</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Notifications</label>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="email-notifications" checked>
                        <label for="email-notifications">Email Notifications</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="push-notifications" checked>
                        <label for="push-notifications">Push Notifications</label>
                    </div>
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="sms-notifications">
                        <label for="sms-notifications">SMS Notifications</label>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" id="settings-cancel">Cancel</button>
                <button class="btn btn-primary" id="settings-save">Save Changes</button>
            </div>
        </div>
    </div>

    <!-- Notifications Modal -->
    <div class="modal" id="notifications-modal">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-title">Notifications</div>
                <button class="modal-close" id="notifications-close">&times;</button>
            </div>
            <div class="modal-body">
                <div class="notification-item">
                    <div class="notification-icon">
                        <i class="bi bi-cart"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-title">New Order Received</div>
                        <div class="notification-desc">Customer John Doe placed a new order for $250</div>
                        <div class="notification-time">5 minutes ago</div>
                    </div>
                </div>
                <div class="notification-item">
                    <div class="notification-icon">
                        <i class="bi bi-person-plus"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-title">New User Registered</div>
                        <div class="notification-desc">Jane Smith just registered on your website</div>
                        <div class="notification-time">1 hour ago</div>
                    </div>
                </div>
                <div class="notification-item">
                    <div class="notification-icon">
                        <i class="bi bi-graph-up"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-title">Sales Target Achieved</div>
                        <div class="notification-desc">Your team has achieved this month's sales target</div>
                        <div class="notification-time">2 hours ago</div>
                    </div>
                </div>
                <div class="notification-item">
                    <div class="notification-icon">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                    <div class="notification-content">
                        <div class="notification-title">Server Maintenance</div>
                        <div class="notification-desc">Scheduled server maintenance in 24 hours</div>
                        <div class="notification-time">Yesterday</div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-primary" id="notifications-mark-read">Mark All as Read</button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // File upload preview
            const logoUpload = document.getElementById('logoUpload');
            const logoPreview = document.getElementById('logoPreview');
            const fileName = document.getElementById('fileName');
            const resetImage = document.getElementById('resetImage');

            logoUpload.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    fileName.textContent = file.name;
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        logoPreview.innerHTML = `<img src="${e.target.result}" alt="Logo Preview">`;
                    };
                    reader.readAsDataURL(file);
                }
            });

            resetImage.addEventListener('change', function() {
                if (this.checked) {
                    logoUpload.value = '';
                    fileName.textContent = 'No file chosen';
                    logoPreview.innerHTML = '<i class="bi bi-image" style="color: #9ca3af; font-size: 24px;"></i>';
                }
            });

            // Form validation
            const form = document.getElementById('companyProfileForm');
            const inputs = form.querySelectorAll('.form-input[required]');

            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    validateField(this);
                });

                input.addEventListener('input', function() {
                    if (this.classList.contains('error')) {
                        validateField(this);
                    }
                });
            });

            function validateField(field) {
                const value = field.value.trim();
                const formText = field.parentElement.parentElement.querySelector('.form-text');

                field.classList.remove('error', 'success');
                formText.classList.remove('error', 'success');

                if (field.hasAttribute('required') && value === '') {
                    field.classList.add('error');
                    formText.classList.add('error');
                    formText.textContent = 'This field is required';
                    return false;
                }

                if (field.type === 'email' && value !== '') {
                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailRegex.test(value)) {
                        field.classList.add('error');
                        formText.classList.add('error');
                        formText.textContent = 'Please enter a valid email address';
                        return false;
                    }
                }

                if (field.type === 'tel' && value !== '') {
                    const phoneRegex = /^[\+]?[0-9\s\-\(\)]+$/;
                    if (!phoneRegex.test(value)) {
                        field.classList.add('error');
                        formText.classList.add('error');
                        formText.textContent = 'Please enter a valid phone number';
                        return false;
                    }
                }

                field.classList.add('success');
                formText.classList.add('success');
                formText.textContent = 'Looks good!';
                return true;
            }

            form.addEventListener('submit', function(e) {
                let isValid = true;
                inputs.forEach(input => {
                    if (!validateField(input)) {
                        isValid = false;
                    }
                });

                if (!isValid) {
                    e.preventDefault();
                    alert('Please fix the errors in the form before submitting.');
                }
            });

            // Profile dropdown
            const userProfile = document.getElementById('user-profile');
            const profileDropdown = document.getElementById('profile-dropdown');

            if (userProfile && profileDropdown) {
                userProfile.addEventListener('click', function(e) {
                    e.stopPropagation();
                    profileDropdown.classList.toggle('show');
                });

                document.addEventListener('click', function() {
                    profileDropdown.classList.remove('show');
                });
            }

            // Modal functionality
            const settingsIcon = document.getElementById('settings-icon');
            const settingsModal = document.getElementById('settings-modal');
            const settingsClose = document.getElementById('settings-close');
            const settingsCancel = document.getElementById('settings-cancel');

            if (settingsIcon && settingsModal) {
                settingsIcon.addEventListener('click', function() {
                    settingsModal.classList.add('show');
                });

                settingsClose.addEventListener('click', function() {
                    settingsModal.classList.remove('show');
                });

                settingsCancel.addEventListener('click', function() {
                    settingsModal.classList.remove('show');
                });
            }

            const notificationsIcon = document.getElementById('notifications-icon');
            const notificationsModal = document.getElementById('notifications-modal');
            const notificationsClose = document.getElementById('notifications-close');
            const markReadBtn = document.getElementById('notifications-mark-read');

            if (notificationsIcon && notificationsModal) {
                notificationsIcon.addEventListener('click', function() {
                    notificationsModal.classList.add('show');
                });

                notificationsClose.addEventListener('click', function() {
                    notificationsModal.classList.remove('show');
                });

                markReadBtn.addEventListener('click', function() {
                    const badge = document.querySelector('.badge');
                    if (badge) badge.style.display = 'none';
                    notificationsModal.classList.remove('show');
                });
            }

            // Close modals when clicking outside
            window.addEventListener('click', function(event) {
                if (settingsModal && event.target === settingsModal) {
                    settingsModal.classList.remove('show');
                }
                if (notificationsModal && event.target === notificationsModal) {
                    notificationsModal.classList.remove('show');
                }
            });
        });
    </script>
</body>
</html>
