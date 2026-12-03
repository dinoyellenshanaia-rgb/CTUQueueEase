<?php
// register.php - Student Registration Portal
require_once __DIR__ . '/config/helpers.php';

if (is_logged_in()) {
    header('Location: ' . base_url('student/dashboard.php'));
    exit;
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id_number = trim($_POST['student_id_number'] ?? '');
    $full_name         = trim($_POST['full_name'] ?? '');
    $email             = trim($_POST['email'] ?? '');
    $course            = trim($_POST['course'] ?? '');
    $year_level        = trim($_POST['year_level'] ?? '');
    $contact_number    = trim($_POST['contact_number'] ?? '');
    $password          = trim($_POST['password'] ?? '');
    $confirm_password  = trim($_POST['confirm_password'] ?? '');

    if (empty($student_id_number) || empty($full_name) || empty($email) || empty($password)) {
        $error = 'Please fill out all required fields.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } else {
        // Check for duplicates
        $check = $pdo->prepare("SELECT id FROM users WHERE student_id_number = ? OR email = ? LIMIT 1");
        $check->execute([$student_id_number, $email]);
        if ($check->fetch()) {
            $error = 'A student account with this ID Number or Email already exists.';
        } else {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("
                INSERT INTO users (student_id_number, full_name, email, password, role, course, year_level, contact_number)
                VALUES (?, ?, ?, ?, 'student', ?, ?, ?)
            ");
            $success = $stmt->execute([$student_id_number, $full_name, $email, $hashedPassword, $course, $year_level, $contact_number]);
            
            if ($success) {
                $newUserId = $pdo->lastInsertId();
                // Add initial welcome notification
                $notif = $pdo->prepare("INSERT INTO notifications (user_id, title, message, type) VALUES (?, ?, ?, 'system')");
                $notif->execute([
                    $newUserId,
                    'Welcome to CTU Student Portal',
                    'Your account has been registered successfully. You can now get queue numbers and submit service requests.'
                ]);

                set_flash('success', 'Registration successful! You may now sign in.');
                header('Location: ' . base_url('login.php'));
                exit;
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student Registration - CTU Daanbantayan</title>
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

  <div class="max-w-lg w-full bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden">
    
    <div class="bg-ctu-blue px-6 py-6 text-center text-white border-b-4 border-ctu-gold">
      <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center p-1 mx-auto shadow-md mb-2">
        <img src="<?= base_url('assets/images/ctu_logo.png') ?>" alt="CTU Seal" class="max-h-full max-w-full object-contain">
      </div>
      <h2 class="text-xl font-black">Student Account Registration</h2>
      <p class="text-xs text-amber-300 font-medium">CTU Daanbantayan Campus Online Services</p>
    </div>

    <div class="p-6 sm:p-8">

      <?php if ($error): ?>
        <div class="mb-5 p-3 rounded-xl text-sm font-medium bg-rose-50 text-rose-800 border border-rose-200">
          <i class="fa-solid fa-circle-exclamation text-rose-600 mr-1.5"></i>
          <?= htmlspecialchars($error) ?>
        </div>
      <?php endif; ?>

      <form action="register.php" method="POST" class="space-y-4">
        
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
              Student ID Number *
            </label>
            <input type="text" name="student_id_number" required placeholder="e.g. 2024-00404"
              value="<?= isset($_POST['student_id_number']) ? htmlspecialchars($_POST['student_id_number']) : '' ?>"
              class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-ctu-blue outline-none transition">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
              Full Name *
            </label>
            <input type="text" name="full_name" required placeholder="Firstname Lastname"
              value="<?= isset($_POST['full_name']) ? htmlspecialchars($_POST['full_name']) : '' ?>"
              class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-ctu-blue outline-none transition">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
              Course / Program *
            </label>
            <select name="course" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-ctu-blue outline-none transition">
              <option value="">Select Course</option>
              <option value="BSIT" <?= (isset($_POST['course']) && $_POST['course'] === 'BSIT') ? 'selected' : '' ?>>BS in Information Technology (BSIT)</option>
              <option value="BSED" <?= (isset($_POST['course']) && $_POST['course'] === 'BSED') ? 'selected' : '' ?>>BS in Secondary Education (BSED)</option>
              <option value="BEED" <?= (isset($_POST['course']) && $_POST['course'] === 'BEED') ? 'selected' : '' ?>>BS in Elementary Education (BEED)</option>
              <option value="BIT" <?= (isset($_POST['course']) && $_POST['course'] === 'BIT') ? 'selected' : '' ?>>Bachelor of Industrial Technology (BIT)</option>
              <option value="BSHM" <?= (isset($_POST['course']) && $_POST['course'] === 'BSHM') ? 'selected' : '' ?>>BS in Hospitality Management (BSHM)</option>
              <option value="BSF" <?= (isset($_POST['course']) && $_POST['course'] === 'BSF') ? 'selected' : '' ?>>BS in Fisheries (BSF)</option>
            </select>
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
              Year Level *
            </label>
            <select name="year_level" required class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-ctu-blue outline-none transition">
              <option value="">Select Year Level</option>
              <option value="1st Year" <?= (isset($_POST['year_level']) && $_POST['year_level'] === '1st Year') ? 'selected' : '' ?>>1st Year</option>
              <option value="2nd Year" <?= (isset($_POST['year_level']) && $_POST['year_level'] === '2nd Year') ? 'selected' : '' ?>>2nd Year</option>
              <option value="3rd Year" <?= (isset($_POST['year_level']) && $_POST['year_level'] === '3rd Year') ? 'selected' : '' ?>>3rd Year</option>
              <option value="4th Year" <?= (isset($_POST['year_level']) && $_POST['year_level'] === '4th Year') ? 'selected' : '' ?>>4th Year</option>
            </select>
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
              Campus Email *
            </label>
            <input type="email" name="email" required placeholder="e.g. name@student.ctu.edu.ph"
              value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>"
              class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-ctu-blue outline-none transition">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
              Mobile Contact No.
            </label>
            <input type="text" name="contact_number" placeholder="09xxxxxxxxx"
              value="<?= isset($_POST['contact_number']) ? htmlspecialchars($_POST['contact_number']) : '' ?>"
              class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-ctu-blue outline-none transition">
          </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
              Password *
            </label>
            <input type="password" name="password" required placeholder="Minimum 6 characters"
              class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-ctu-blue outline-none transition">
          </div>
          <div>
            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
              Confirm Password *
            </label>
            <input type="password" name="confirm_password" required placeholder="Re-type password"
              class="w-full px-3.5 py-2 bg-slate-50 border border-slate-300 rounded-xl text-sm text-slate-800 focus:bg-white focus:ring-2 focus:ring-ctu-blue outline-none transition">
          </div>
        </div>

        <button type="submit" class="w-full py-3 px-4 bg-ctu-blue hover:bg-ctu-dark text-white font-bold text-sm rounded-xl shadow-md transition mt-2">
          Complete Registration
        </button>
      </form>

      <div class="mt-6 text-center text-xs text-slate-500">
        Already registered? 
        <a href="login.php" class="font-bold text-ctu-blue hover:underline">Log in here</a>
      </div>

    </div>
  </div>

</body>
</html>

