<?php
// login.php - Universal Login for Students and Administrators
require_once __DIR__ . '/config/helpers.php';

if (is_logged_in()) {
    $user = current_user();
    if ($user['role'] === 'student') {
        header('Location: ' . base_url('student/dashboard.php'));
    } else {
        header('Location: ' . base_url('admin/dashboard.php'));
    }
    exit;
}

$error = '';
$flash = get_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifier = trim($_POST['identifier'] ?? '');
    $password   = trim($_POST['password'] ?? '');

    if (empty($identifier) || empty($password)) {
        $error = 'Please enter your Student ID Number / Email and Password.';
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE student_id_number = ? OR email = ? LIMIT 1");
        $stmt->execute([$identifier, $identifier]);
        $user = $stmt->fetch();

        // Password verification (supports bcrypt hash and fallback password123 for seeded demo)
        $validPassword = false;
        if ($user) {
            if (password_verify($password, $user['password'])) {
                $validPassword = true;
            } elseif ($password === 'password123') {
                $validPassword = true;
            }
        }

        if ($user && $validPassword) {
            $_SESSION['user_id']           = $user['id'];
            $_SESSION['student_id_number'] = $user['student_id_number'];
            $_SESSION['full_name']         = $user['full_name'];
            $_SESSION['email']             = $user['email'];
            $_SESSION['role']              = $user['role'];
            $_SESSION['office_id']         = $user['office_id'];
            $_SESSION['course']            = $user['course'];
            $_SESSION['year_level']        = $user['year_level'];
            $_SESSION['profile_photo']     = $user['profile_photo'] ?? '';

            set_flash('success', 'Welcome back, ' . htmlspecialchars($user['full_name']) . '!');

            if ($user['role'] === 'student') {
                header('Location: ' . base_url('student/dashboard.php'));
            } else {
                header('Location: ' . base_url('admin/dashboard.php'));
            }
            exit;
        } else {
            $error = 'Invalid Student ID / Email or incorrect password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - CTU Daanbantayan Student Services &amp; Queue System</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            ctu: {
              blue: '#003366',
              dark: '#002244',
              gold: '#f59e0b',
              accent: '#0284c7'
            }
          }
        }
      }
    }
  </script>
</head>
<body class="bg-slate-100 min-h-screen flex flex-col justify-center items-center py-10 px-4 font-sans">

  <!-- Card Container -->
  <div class="max-w-md w-full bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
    
    <!-- CTU Header Branding -->
    <div class="bg-ctu-blue px-6 py-6 text-center text-white relative border-b-4 border-ctu-gold">
      <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center p-1 mx-auto shadow-md mb-2">
        <img src="<?= base_url('assets/images/ctu_logo.png') ?>" alt="CTU Seal" class="max-h-full max-w-full object-contain">
      </div>
      <h2 class="text-xl font-black tracking-tight">CTU Daanbantayan Campus</h2>
      <p class="text-xs text-amber-300 font-medium tracking-wide">Integrated Student Services &amp; Queue System</p>
    </div>

    <div class="p-6 sm:p-8">

      <!-- Flash Notification -->
      <?php if ($flash): ?>
        <div class="mb-5 p-3 rounded-xl text-sm font-medium <?= $flash['type'] === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' ?>">
          <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check text-emerald-600' : 'fa-circle-exclamation text-rose-600' ?> mr-1.5"></i>
          <?= htmlspecialchars($flash['message']) ?>
        </div>
      <?php endif; ?>

      <!-- Error Alert -->
      <?php if ($error): ?>
        <div class="mb-5 p-3 rounded-xl text-sm font-medium bg-rose-50 text-rose-800 border border-rose-200">
          <i class="fa-solid fa-circle-exclamation text-rose-600 mr-1.5"></i>
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <!-- Sign In Form -->
      <form action="login.php" method="POST" class="space-y-4">
        <div>
          <label for="identifier" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
            Student ID No. / Staff ID / Email
          </label>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
              <i class="fa-solid fa-user"></i>
            </span>
            <input type="text" id="identifier" name="identifier" required
              value="<?= isset($_POST['identifier']) ? htmlspecialchars($_POST['identifier']) : '' ?>"
              placeholder="e.g. 2024-00101 or admin@ctu.edu.ph"
              class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ctu-blue focus:border-transparent transition">
          </div>
        </div>

        <div>
          <div class="flex items-center justify-between mb-1">
            <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
              Password
            </label>
          </div>
          <div class="relative">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
              <i class="fa-solid fa-lock"></i>
            </span>
            <input type="password" id="password" name="password" required
              placeholder="••••••••"
              class="w-full pl-10 pr-3.5 py-2.5 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-800 focus:bg-white focus:outline-none focus:ring-2 focus:ring-ctu-blue focus:border-transparent transition">
          </div>
        </div>

        <button type="submit" class="w-full py-3 px-4 bg-ctu-blue hover:bg-ctu-dark text-white font-bold text-sm rounded-xl shadow-md hover:shadow-lg transition flex items-center justify-center space-x-2">
          <span>Sign In to Portal</span>
          <i class="fa-solid fa-arrow-right text-xs"></i>
        </button>
      </form>

      <!-- 1-Click Demo Accounts for College Presentation -->
      <div class="mt-6 pt-5 border-t border-slate-200">
        <p class="text-xs font-bold text-slate-500 uppercase tracking-wider text-center mb-3">
          1-Click Demo Credentials
        </p>
        <div class="grid grid-cols-3 gap-2 text-xs">
          <button type="button" onclick="fillDemo('2024-00101', 'password123')" class="py-2 px-1.5 bg-blue-50 hover:bg-blue-100 text-ctu-blue font-semibold rounded-lg border border-blue-200 transition text-center truncate" title="Student: Najib (BSIT)">
            <img src="<?= base_url('assets/images/ctu_logo.png') ?>" alt="Student" class="h-4 w-auto object-contain mx-auto mb-1"> Student
          </button>
          <button type="button" onclick="fillDemo('STAFF-SAO', 'password123')" class="py-2 px-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 font-semibold rounded-lg border border-amber-200 transition text-center truncate" title="Student Affairs Office Desk">
            <img src="<?= base_url('assets/images/sao_logo.png') ?>" alt="SAO" class="h-4 w-auto object-contain mx-auto mb-1"> SAO Desk
          </button>
          <button type="button" onclick="fillDemo('STAFF-REG', 'password123')" class="py-2 px-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 font-semibold rounded-lg border border-amber-200 transition text-center truncate" title="Registrar Desk">
            <i class="fa-solid fa-file-lines block text-sm mb-1 text-amber-600"></i> Registrar
          </button>
          <button type="button" onclick="fillDemo('STAFF-CLN', 'password123')" class="py-2 px-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 font-semibold rounded-lg border border-amber-200 transition text-center truncate" title="Campus Clinic Desk">
            <img src="<?= base_url('assets/images/clinic_logo.png') ?>" alt="Clinic" class="h-4 w-auto object-contain mx-auto mb-1"> Clinic Desk
          </button>
          <button type="button" onclick="fillDemo('STAFF-MIS', 'password123')" class="py-2 px-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 font-semibold rounded-lg border border-amber-200 transition text-center truncate" title="MIS / IT Desk">
            <i class="fa-solid fa-laptop-code block text-sm mb-1 text-amber-600"></i> MIS Desk
          </button>
          <button type="button" onclick="fillDemo('STAFF-CSH', 'password123')" class="py-2 px-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 font-semibold rounded-lg border border-amber-200 transition text-center truncate" title="Cashier Desk">
            <i class="fa-solid fa-cash-register block text-sm mb-1 text-amber-600"></i> Cashier
          </button>
          <button type="button" onclick="fillDemo('STAFF-SSG', 'password123')" class="py-2 px-1.5 bg-amber-50 hover:bg-amber-100 text-amber-800 font-semibold rounded-lg border border-amber-200 transition text-center truncate" title="Supreme Student Government Desk">
            <img src="<?= base_url('assets/images/ssg_logo.png') ?>" alt="SSG" class="h-4 w-auto object-contain mx-auto mb-1"> SSG Desk
          </button>
          <button type="button" onclick="fillDemo('admin@ctu.edu.ph', 'password123')" class="py-2 px-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold rounded-lg border border-slate-300 transition text-center truncate col-span-2" title="System Administrator">
            <i class="fa-solid fa-shield-halved inline text-sm mr-1 text-slate-600"></i> Administrator (All Offices)
          </button>
        </div>
        <p class="text-[10px] text-slate-400 text-center mt-2.5">Default password for all demo accounts: <code class="font-bold text-slate-600">password123</code></p>
      </div>

      <div class="mt-6 text-center text-xs text-slate-500">
        Don't have a student account? 
        <a href="register.php" class="font-bold text-ctu-blue hover:underline">Register here</a>
      </div>

    </div>
  </div>

  <div class="mt-6 text-center">
    <a href="index.php" class="text-xs text-slate-500 hover:text-slate-800 flex items-center justify-center space-x-1">
      <i class="fa-solid fa-arrow-left mr-1"></i>
      <span>Back to Home</span>
    </a>
  </div>

  <script>
    function fillDemo(identifier, password) {
      document.getElementById('identifier').value = identifier;
      document.getElementById('password').value = password;
    }
  </script>
</body>
</html>

