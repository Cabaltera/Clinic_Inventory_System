<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clinic Inventory System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .main-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }
        
        .card-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 100%;
            padding: 40px;
        }
        
        .logo-container {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }
        
        .logo i {
            font-size: 50px;
            color: white;
        }
        
        .system-title {
            font-size: 24px;
            font-weight: 700;
            color: #2d3748;
            margin-bottom: 5px;
        }
        
        .system-subtitle {
            font-size: 14px;
            color: #718096;
        }
        
        .user-type-btn {
            background: #000080;
            color: white;
            border: none;
            border-radius: 50px;
            padding: 15px 30px;
            width: 100%;
            margin-bottom: 15px;
            font-weight: 600;
            font-size: 16px;
            transition: all 0.3s ease;
            cursor: pointer;
        }
        
        .user-type-btn:hover {
            background: #000060;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 128, 0.3);
        }
        
        .hidden {
            display: none;
        }
        
        .form-container {
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .form-label {
            font-weight: 600;
            color: #2d3748;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            transition: all 0.3s ease;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        
        .btn-secondary {
            background: #718096;
            border: none;
            border-radius: 10px;
            padding: 12px 30px;
            font-weight: 600;
        }
        
        .text-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
            cursor: pointer;
        }
        
        .text-link:hover {
            color: #764ba2;
            text-decoration: underline;
        }
        
        .divider {
            text-align: center;
            margin: 20px 0;
            color: #a0aec0;
        }
    </style>
</head>
<body>
    <div class="main-container">
        <div class="card-container">
            <!-- Landing Page -->
            <div id="landingPage">
                <div class="logo-container">
                    <div class="logo">
                        <i class="fas fa-clinic-medical"></i>
                    </div>
                    <h1 class="system-title">Clinic Inventory System</h1>
                    <p class="system-subtitle">Healthcare Management Portal</p>
                </div>
                
                <div class="d-grid gap-3">
                    <button class="user-type-btn" onclick="showLogin('Admin')">
                        <i class="fas fa-user-shield me-2"></i>Admin
                    </button>
                    <button class="user-type-btn" onclick="showLogin('Pharmacist')">
                        <i class="fas fa-pills me-2"></i>Pharmacist
                    </button>
                    <button class="user-type-btn" onclick="showLogin('Medical Staff')">
                        <i class="fas fa-user-md me-2"></i>Medical Staff
                    </button>
                    <button class="user-type-btn" onclick="showLogin('Inventory Staff')">
                        <i class="fas fa-boxes me-2"></i>Inventory Staff
                    </button>
                </div>
            </div>

            <!-- Login Form -->
            <div id="loginForm" class="form-container hidden">
                <button class="btn btn-link text-decoration-none mb-3 p-0" onclick="showLanding()">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </button>
                
                <h2 class="text-center mb-4">Login as <span id="userRole"></span></h2>
                
                <form action="/login" method="POST">
                    @csrf
                    <input type="hidden" name="role" id="loginRole">
                    
                    <div class="mb-3">
                        <label for="loginEmail" class="form-label">Gmail Account</label>
                        <input type="email" class="form-control" id="loginEmail" name="email" required placeholder="your.email@gmail.com">
                    </div>
                    
                    <div class="mb-4">
                        <label for="loginPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="loginPassword" name="password" required placeholder="Enter your password">
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </div>
                </form>
                
                <div class="divider">
                    <span>Don't have an account?</span>
                </div>
                
                <div class="text-center">
                    <a class="text-link" onclick="showRegister()">Register here</a>
                </div>
            </div>

            <!-- Registration Form -->
            <div id="registerForm" class="form-container hidden">
                <button class="btn btn-link text-decoration-none mb-3 p-0" onclick="showLanding()">
                    <i class="fas fa-arrow-left me-2"></i>Back
                </button>
                
                <h2 class="text-center mb-4">Register Account</h2>
                
                <form action="/register" method="POST">
                    @csrf
                    <input type="hidden" name="role" id="registerRole">
                    
                    <div class="mb-3">
                        <label for="firstName" class="form-label">First Name</label>
                        <input type="text" class="form-control" id="firstName" name="first_name" required placeholder="Juan">
                    </div>
                    
                    <div class="mb-3">
                        <label for="lastName" class="form-label">Last Name</label>
                        <input type="text" class="form-control" id="lastName" name="last_name" required placeholder="Dela Cruz">
                    </div>
                    
                    <div class="mb-3">
                        <label for="registerEmail" class="form-label">Gmail Account</label>
                        <input type="email" class="form-control" id="registerEmail" name="email" required placeholder="your.email@gmail.com">
                    </div>

                    <div class="mb-3">
                        <label for="selectRole" class="form-label">Select Your Role <span style="color: red;">*</span></label>
                        <select class="form-control" id="selectRole" name="role" required onchange="updateRoleDisplay()">
                            <option value="">Choose Your Role</option>
                            <option value="admin">Admin</option>
                            <option value="pharmacist">Pharmacist</option>
                            <option value="medical_staff">Medical Staff</option>
                            <option value="inventory_staff">Inventory Staff</option>
                        </select>
                    </div>

                    <div class="mb-3" id="roleDisplay" style="background: #e3f2fd; padding: 12px; border-radius: 6px; text-align: center; color: #1565c0; font-weight: 600; display: none;">
                        You are registering as: <span id="displayRole"></span>
                    </div>
                    
                    <div class="mb-3">
                        <label for="registerPassword" class="form-label">Password</label>
                        <input type="password" class="form-control" id="registerPassword" name="password" required placeholder="Create a strong password">
                    </div>
                    
                    <div class="mb-4">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="confirmPassword" name="password_confirmation" required placeholder="Re-enter your password">
                    </div>
                    
                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-user-plus me-2"></i>Register
                        </button>
                    </div>
                </form>
                
                <div class="divider">
                    <span>Already have an account?</span>
                </div>
                
                <div class="text-center">
                    <a class="text-link" onclick="showLanding()">Back to login</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let selectedRole = null;

        function showLanding() {
            document.getElementById('landingPage').classList.remove('hidden');
            document.getElementById('loginForm').classList.add('hidden');
            document.getElementById('registerForm').classList.add('hidden');
        }
        
        function showLogin(role) {
            document.getElementById('landingPage').classList.add('hidden');
            document.getElementById('loginForm').classList.remove('hidden');
            document.getElementById('registerForm').classList.add('hidden');
            document.getElementById('userRole').textContent = role;
            document.getElementById('loginRole').value = role.toLowerCase().replace(/ /g, '_');
            selectedRole = role.toLowerCase().replace(/ /g, '_');
        }
        
        function showRegister() {
            document.getElementById('landingPage').classList.add('hidden');
            document.getElementById('loginForm').classList.add('hidden');
            document.getElementById('registerForm').classList.remove('hidden');
            document.getElementById('registerRole').value = selectedRole;
            // Clear role selection on register page
            document.getElementById('selectRole').value = '';
            document.getElementById('roleDisplay').style.display = 'none';
        }

        function updateRoleDisplay() {
            const roleSelect = document.getElementById('selectRole');
            const roleDisplay = document.getElementById('roleDisplay');
            const displayRole = document.getElementById('displayRole');
            
            if (roleSelect.value) {
                const roleLabels = {
                    'admin': 'Admin',
                    'pharmacist': 'Pharmacist',
                    'medical_staff': 'Medical Staff',
                    'inventory_staff': 'Inventory Staff'
                };
                displayRole.textContent = roleLabels[roleSelect.value];
                roleDisplay.style.display = 'block';
            } else {
                roleDisplay.style.display = 'none';
            }
        }
    </script>
</body>
</html>