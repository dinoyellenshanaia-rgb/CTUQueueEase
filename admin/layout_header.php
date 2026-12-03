<?php
// admin/layout_header.php
require_once __DIR__ . '/../config/helpers.php';
require_login(['admin', 'staff']);

$user = current_user();

// Fetch assigned office name if staff
$assignedOfficeName = 'All Campus Offices';
if ($user['office_id']) {
    $stmt = $pdo->prepare("SELECT office_name FROM offices WHERE id = ?");
    $stmt->execute([$user['office_id']]);
    $assignedOfficeName = $stmt->fetchColumn() ?: 'Assigned Office';
}

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' - ' : '' ?>CTU Staff &amp; Admin Desk</title>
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
<body class="bg-slate-100 min-h-screen flex flex-col font-sans">

  <!-- Mobile Top Nav -->
  <header class="bg-slate-900 text-white shadow-md lg:hidden sticky top-0 z-40 border-b-2 border-amber-500">
    <div class="px-4 py-3 flex items-center justify-between">
      <div class="flex items-center space-x-2.5">
        <?php if ($user['office_id'] == 1 || stripos($assignedOfficeName, 'Student Affairs') !== false): ?>
          <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center p-1 shadow">
            <img src="<?= base_url('assets/images/sao_logo.png') ?>" alt="SAO Logo" class="max-h-full max-w-full object-contain">
          </div>
        <?php elseif ($user['office_id'] == 3 || stripos($assignedOfficeName, 'Clinic') !== false): ?>
          <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center p-1 shadow">
            <img src="<?= base_url('assets/images/clinic_logo.png') ?>" alt="Clinic Logo" class="max-h-full max-w-full object-contain">
          </div>
        <?php elseif ($user['office_id'] == 6 || stripos($assignedOfficeName, 'Supreme Student Government') !== false || stripos($assignedOfficeName, 'SSG') !== false): ?>
          <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center p-1 shadow">
            <img src="<?= base_url('assets/images/ssg_logo.png') ?>" alt="SSG Logo" class="max-h-full max-w-full object-contain">
          </div>
        <?php else: ?>
          <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center p-0.5 shadow">
            <img src="<?= base_url('assets/images/ctu_logo.png') ?>" alt="CTU Seal" class="max-h-full max-w-full object-contain">
          </div>
        <?php endif; ?>
        <div>
          <span class="font-bold text-sm leading-tight block">CTU Desk</span>
          <span class="text-[10px] text-amber-300 block"><?= htmlspecialchars($assignedOfficeName) ?></span>
        </div>
      </div>
      <button id="mobileMenuBtn" class="text-white text-xl p-1 focus:outline-none">
        <i class="fa-solid fa-bars"></i>
      </button>
    </div>
  </header>

  <div class="flex-1 flex overflow-hidden">
    <!-- Sidebar Navigation -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-white transform -translate-x-full lg:translate-x-0 lg:static lg:inset-auto transition-transform duration-200 ease-in-out flex flex-col shadow-2xl">
      
      <!-- Brand -->
      <div class="p-5 border-b border-white/10 flex items-center justify-between">
        <div class="flex items-center space-x-3">
          <?php if ($user['office_id'] == 1 || stripos($assignedOfficeName, 'Student Affairs') !== false): ?>
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center p-1 shadow">
              <img src="<?= base_url('assets/images/sao_logo.png') ?>" alt="SAO Logo" class="max-h-full max-w-full object-contain">
            </div>
          <?php elseif ($user['office_id'] == 3 || stripos($assignedOfficeName, 'Clinic') !== false): ?>
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center p-1 shadow">
              <img src="<?= base_url('assets/images/clinic_logo.png') ?>" alt="Clinic Logo" class="max-h-full max-w-full object-contain">
            </div>
          <?php elseif ($user['office_id'] == 6 || stripos($assignedOfficeName, 'Supreme Student Government') !== false || stripos($assignedOfficeName, 'SSG') !== false): ?>
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center p-1 shadow">
              <img src="<?= base_url('assets/images/ssg_logo.png') ?>" alt="SSG Logo" class="max-h-full max-w-full object-contain">
            </div>
          <?php else: ?>
            <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center p-0.5 shadow">
              <img src="<?= base_url('assets/images/ctu_logo.png') ?>" alt="CTU Seal" class="max-h-full max-w-full object-contain">
            </div>
          <?php endif; ?>
          <div>
            <h1 class="text-sm font-bold leading-tight">Admin &amp; Staff Desk</h1>
            <p class="text-[11px] text-amber-300 font-medium">CTU Daanbantayan</p>
          </div>
        </div>
        <button id="closeSidebarBtn" class="lg:hidden text-white/70 hover:text-white text-lg">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <!-- Staff Profile -->
      <div class="p-4 mx-3 my-3 bg-white/5 rounded-xl border border-white/10">
        <div class="flex items-center space-x-3">
          <?php if (!empty($user['profile_photo'])): ?>
            <img src="<?= base_url($user['profile_photo']) ?>" alt="Avatar" class="w-9 h-9 rounded-lg object-cover shadow border border-amber-400/50 bg-white flex-shrink-0">
          <?php else: ?>
            <div class="w-9 h-9 rounded-lg bg-ctu-blue text-amber-300 font-bold flex items-center justify-center text-xs shadow border border-amber-400/30 flex-shrink-0">
              <?= strtoupper(substr($user['full_name'], 0, 2)) ?>
            </div>
          <?php endif; ?>
          <div class="overflow-hidden">
            <h2 class="text-xs font-bold truncate text-white"><?= htmlspecialchars($user['full_name']) ?></h2>
            <p class="text-[10px] text-amber-300 font-semibold uppercase tracking-wider truncate"><?= htmlspecialchars($user['role']) ?> • <?= htmlspecialchars($assignedOfficeName) ?></p>
          </div>
        </div>
      </div>

      <!-- Links -->
      <nav class="flex-1 px-3 space-y-1.5 overflow-y-auto">
        <a href="dashboard.php" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition <?= $currentPage === 'dashboard.php' ? 'bg-amber-500 text-slate-950 font-bold shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
          <i class="fa-solid fa-gauge-high w-5 text-center mr-2 text-sm"></i>
          <span>Dashboard Overview</span>
        </a>

        <a href="queue_caller.php" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition <?= $currentPage === 'queue_caller.php' ? 'bg-amber-500 text-slate-950 font-bold shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
          <i class="fa-solid fa-bullhorn w-5 text-center mr-2 text-sm"></i>
          <span>Queue Calling Desk</span>
        </a>

        <a href="requests.php" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition <?= $currentPage === 'requests.php' ? 'bg-amber-500 text-slate-950 font-bold shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
          <i class="fa-solid fa-list-check w-5 text-center mr-2 text-sm"></i>
          <span>Service Requests Desk</span>
        </a>

        <a href="chat.php" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-semibold transition <?= $currentPage === 'chat.php' ? 'bg-amber-500 text-slate-950 font-bold shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
          <div class="flex items-center">
            <i class="fa-solid fa-comments w-5 text-center mr-2 text-sm"></i>
            <span>Student Inquiries</span>
          </div>
          <span id="adminChatUnread" class="hidden px-2 py-0.5 rounded-full text-[10px] font-black bg-rose-500 text-white">0</span>
        </a>

        <?php if ($user['role'] === 'admin'): ?>
        <a href="services.php" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition <?= $currentPage === 'services.php' ? 'bg-amber-500 text-slate-950 font-bold shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
          <i class="fa-solid fa-building-columns w-5 text-center mr-2 text-sm"></i>
          <span>Offices &amp; Services</span>
        </a>
        <a href="staff.php" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition <?= $currentPage === 'staff.php' ? 'bg-amber-500 text-slate-950 font-bold shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
          <i class="fa-solid fa-users-gear w-5 text-center mr-2 text-sm"></i>
          <span>Staff Accounts</span>
        </a>
        <?php endif; ?>

        <a href="profile.php" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold transition <?= $currentPage === 'profile.php' ? 'bg-amber-500 text-slate-950 font-bold shadow' : 'text-slate-300 hover:bg-white/10 hover:text-white' ?>">
          <i class="fa-solid fa-user-tie w-5 text-center mr-2 text-sm"></i>
          <span>My Profile</span>
        </a>

        <div class="pt-3 pb-1 border-t border-white/10 my-2">
          <span class="px-3 text-[10px] font-bold uppercase tracking-wider text-white/50">Lobby Display</span>
        </div>

        <a href="../display.php" target="_blank" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold text-slate-300 hover:bg-white/10 hover:text-white transition">
          <i class="fa-solid fa-tv w-5 text-center mr-2 text-sm text-amber-400"></i>
          <span>Public TV Screen</span>
          <i class="fa-solid fa-arrow-up-right-from-square ml-auto text-[10px] text-white/40"></i>
        </a>
      </nav>

      <!-- Logout -->
      <div class="p-3 border-t border-white/10">
        <a href="../logout.php" class="flex items-center px-3 py-2.5 rounded-xl text-xs font-semibold text-rose-300 hover:bg-rose-500/20 hover:text-white transition">
          <i class="fa-solid fa-arrow-right-from-bracket w-5 text-center mr-2 text-sm"></i>
          <span>Sign Out</span>
        </a>
      </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 overflow-y-auto bg-slate-100 min-h-screen flex flex-col">
      <!-- Desktop Top bar -->
      <div class="hidden lg:flex items-center justify-between bg-white border-b border-slate-200 px-8 py-3.5 shadow-sm sticky top-0 z-30">
        <div>
          <h2 class="text-sm font-bold text-slate-800"><?= htmlspecialchars($pageTitle ?? 'Staff Portal') ?></h2>
          <p class="text-xs text-slate-500">Department: <span class="font-bold text-ctu-blue"><?= htmlspecialchars($assignedOfficeName) ?></span></p>
        </div>
        <div class="flex items-center space-x-4">
          <a href="../display.php" target="_blank" class="text-xs text-slate-700 bg-amber-50 hover:bg-amber-100 text-amber-900 border border-amber-200 px-3 py-1.5 rounded-lg font-bold transition flex items-center">
            <i class="fa-solid fa-tv mr-1.5 text-amber-600"></i> TV Display
          </a>
          <div class="h-6 w-px bg-slate-200"></div>
          <div class="flex items-center space-x-2 text-xs">
            <span class="font-bold text-slate-800"><?= htmlspecialchars($user['full_name']) ?></span>
            <span class="px-2 py-0.5 bg-slate-800 text-amber-400 font-bold rounded-md uppercase text-[10px]"><?= htmlspecialchars($user['role']) ?></span>
          </div>
        </div>
      </div>

      <div class="p-4 sm:p-6 lg:p-8 flex-1">
        <?php $flash = get_flash(); if ($flash): ?>
          <div class="mb-6 p-4 rounded-xl text-sm font-medium <?= $flash['type'] === 'success' ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-rose-50 text-rose-800 border border-rose-200' ?> flex items-center justify-between">
            <div class="flex items-center">
              <i class="fa-solid <?= $flash['type'] === 'success' ? 'fa-circle-check text-emerald-600' : 'fa-circle-exclamation text-rose-600' ?> text-lg mr-2.5"></i>
              <span><?= htmlspecialchars($flash['message']) ?></span>
            </div>
            <button onclick="this.parentElement.remove()" class="text-slate-400 hover:text-slate-600">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
        <?php endif; ?>

