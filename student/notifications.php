<?php
// student/notifications.php - Student In-App Notifications
require_once __DIR__ . '/../config/helpers.php';
require_login(['student']);
$user = current_user();

// Handle Mark All as Read
if (isset($_GET['action']) && $_GET['action'] === 'mark_read') {
    $markStmt = $pdo->prepare("UPDATE notifications SET is_read = 1 WHERE user_id = ?");
    $markStmt->execute([$user['id']]);
    set_flash('success', 'All notifications marked as read.');
    redirect(base_url('student/notifications.php'));
}

$pageTitle = 'My Notifications';
require_once __DIR__ . '/layout_header.php';

// Fetch all notifications
$stmt = $pdo->prepare("SELECT * FROM notifications WHERE user_id = ? ORDER BY id DESC LIMIT 50");
$stmt->execute([$user['id']]);
$notifications = $stmt->fetchAll();
?>

<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
  <div>
    <h1 class="text-2xl font-bold text-slate-800">Notifications</h1>
    <p class="text-xs text-slate-500">Real-time alerts regarding your queue numbers and service requests.</p>
  </div>
  <?php if (!empty($notifications)): ?>
    <a href="notifications.php?action=mark_read" class="inline-flex items-center px-4 py-2 bg-white hover:bg-slate-50 text-slate-700 rounded-xl text-xs font-semibold border border-slate-200 shadow-sm transition">
      <i class="fa-solid fa-check-double mr-2 text-ctu-blue"></i> Mark All as Read
    </a>
  <?php endif; ?>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
  <?php if (empty($notifications)): ?>
    <div class="p-12 text-center">
      <div class="w-16 h-16 bg-slate-100 text-slate-400 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-3">
        <i class="fa-regular fa-bell-slash"></i>
      </div>
      <h3 class="font-bold text-slate-700 text-base">No Notifications</h3>
      <p class="text-xs text-slate-400 max-w-sm mx-auto mt-1">
        You're completely up to date. You will receive updates here whenever your ticket is called or your request status changes.
      </p>
    </div>
  <?php else: ?>
    <div class="divide-y divide-slate-100">
      <?php foreach ($notifications as $n): ?>
        <div class="p-5 flex items-start space-x-4 transition <?= $n['is_read'] ? 'bg-white' : 'bg-blue-50/50' ?>">
          <div class="w-10 h-10 rounded-xl flex items-center justify-center text-lg flex-shrink-0 <?= $n['type'] === 'queue' ? 'bg-amber-100 text-amber-700' : ($n['type'] === 'request' ? 'bg-blue-100 text-ctu-blue' : 'bg-slate-100 text-slate-600') ?>">
            <i class="fa-solid <?= $n['type'] === 'queue' ? 'fa-ticket' : ($n['type'] === 'request' ? 'fa-file-lines' : 'fa-info') ?>"></i>
          </div>
          <div class="flex-1 min-w-0">
            <div class="flex items-center justify-between mb-1">
              <h3 class="text-sm font-bold text-slate-800 truncate"><?= htmlspecialchars($n['title']) ?></h3>
              <span class="text-[11px] text-slate-400 ml-2 whitespace-nowrap"><?= time_ago($n['created_at']) ?></span>
            </div>
            <p class="text-xs text-slate-600 leading-relaxed"><?= htmlspecialchars($n['message']) ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/layout_footer.php'; ?>

