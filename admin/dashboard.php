<?php
// admin/dashboard.php - Administrator and Staff Overview Dashboard
$pageTitle = 'Desk Dashboard';
require_once __DIR__ . '/layout_header.php';

// Overall counts for today
$statsStmt = $pdo->query("
    SELECT 
        (SELECT COUNT(*) FROM queue_tickets WHERE queue_date = CURDATE()) AS total_tickets,
        (SELECT COUNT(*) FROM queue_tickets WHERE queue_date = CURDATE() AND status = 'Waiting') AS waiting_tickets,
        (SELECT COUNT(*) FROM queue_tickets WHERE queue_date = CURDATE() AND status = 'Now Serving') AS serving_tickets,
        (SELECT COUNT(*) FROM queue_tickets WHERE queue_date = CURDATE() AND status = 'Completed') AS completed_tickets,
        (SELECT COUNT(*) FROM service_requests WHERE status = 'Pending') AS pending_requests
");
$stats = $statsStmt->fetch();

// Departmental Queue Status
$officesStmt = $pdo->query("
    SELECT o.*,
    (SELECT COUNT(*) FROM queue_tickets q WHERE q.office_id = o.id AND q.queue_date = CURDATE() AND q.status = 'Waiting') as waiting_count,
    (SELECT COUNT(*) FROM queue_tickets q WHERE q.office_id = o.id AND q.queue_date = CURDATE() AND q.status = 'Completed') as completed_count,
    (SELECT ticket_number FROM queue_tickets q WHERE q.office_id = o.id AND q.queue_date = CURDATE() AND q.status = 'Now Serving' ORDER BY q.called_at DESC LIMIT 1) as current_serving
    FROM offices o
    WHERE o.is_active = 1
    ORDER BY o.id ASC
");
$offices = $officesStmt->fetchAll();

// Recent 8 Queue Tickets Today
$recentStmt = $pdo->query("
    SELECT q.*, o.office_code, o.office_name, s.service_name, u.full_name, u.student_id_number
    FROM queue_tickets q
    JOIN offices o ON q.office_id = o.id
    JOIN services s ON q.service_id = s.id
    JOIN users u ON q.student_id = u.id
    WHERE q.queue_date = CURDATE()
    ORDER BY q.id DESC
    LIMIT 8
");
$recentTickets = $recentStmt->fetchAll();
?>

<!-- Welcome Banner -->
<div class="bg-slate-900 rounded-2xl p-6 sm:p-7 text-white shadow-xl mb-8 border-b-4 border-amber-500 flex flex-col md:flex-row md:items-center justify-between gap-4">
  <div class="flex items-center space-x-4">
    <?php if ($user['office_id'] == 1 || stripos($assignedOfficeName, 'Student Affairs') !== false): ?>
      <div class="w-14 h-14 bg-white rounded-2xl p-1 shadow flex items-center justify-center flex-shrink-0">
        <img src="../assets/images/sao_logo.png" alt="SAO" class="max-h-full max-w-full object-contain">
      </div>
    <?php elseif ($user['office_id'] == 3 || stripos($assignedOfficeName, 'Clinic') !== false): ?>
      <div class="w-14 h-14 bg-white rounded-2xl p-1 shadow flex items-center justify-center flex-shrink-0">
        <img src="../assets/images/clinic_logo.png" alt="Clinic" class="max-h-full max-w-full object-contain">
      </div>
    <?php elseif ($user['office_id'] == 6 || stripos($assignedOfficeName, 'Supreme Student Government') !== false || stripos($assignedOfficeName, 'SSG') !== false): ?>
      <div class="w-14 h-14 bg-white rounded-2xl p-1 shadow flex items-center justify-center flex-shrink-0">
        <img src="../assets/images/ssg_logo.png" alt="SSG" class="max-h-full max-w-full object-contain">
      </div>
    <?php else: ?>
      <div class="w-14 h-14 bg-white rounded-2xl p-1 shadow flex items-center justify-center flex-shrink-0">
        <img src="<?= base_url('assets/images/ctu_logo.png') ?>" alt="CTU Seal" class="max-h-full max-w-full object-contain">
      </div>
    <?php endif; ?>
    <div>
      <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white/10 text-amber-400 border border-white/20 mb-3">
        <i class="fa-solid fa-calendar-day mr-1.5"></i> <?= date('l, F j, Y') ?>
      </span>
      <h1 class="text-2xl sm:text-3xl font-black tracking-tight">
        <?= htmlspecialchars($assignedOfficeName) ?> Desk
      </h1>
      <p class="text-slate-300 text-xs sm:text-sm mt-1">
        Operator: <span class="font-bold text-white"><?= htmlspecialchars($user['full_name']) ?></span> • Monitor traffic, advance numbers, and process student applications.
      </p>
    </div>
  </div>
  <div class="flex items-center gap-3">
    <a href="queue_caller.php" class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-amber-500 hover:bg-amber-600 text-slate-950 shadow-md transition">
      <i class="fa-solid fa-bullhorn mr-2"></i> Queue Calling Desk
    </a>
    <a href="requests.php" class="inline-flex items-center px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold bg-white/10 hover:bg-white/20 text-white border border-white/20 transition">
      <i class="fa-solid fa-list-check mr-2"></i> Review Requests (<?= $stats['pending_requests'] ?>)
    </a>
  </div>
</div>

<!-- 5 Statistics Cards -->
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
  
  <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
    <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Today's Tickets</span>
    <h3 class="text-2xl font-black text-slate-800 mt-1"><?= $stats['total_tickets'] ?></h3>
    <span class="text-[11px] text-slate-500 mt-1 block">Total generated</span>
  </div>

  <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
    <span class="text-[10px] font-bold text-amber-700 uppercase tracking-wider block">In Waiting Line</span>
    <h3 class="text-2xl font-black text-amber-600 mt-1"><?= $stats['waiting_tickets'] ?></h3>
    <span class="text-[11px] text-slate-500 mt-1 block">Waiting for call</span>
  </div>

  <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
    <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider block">Now Serving</span>
    <h3 class="text-2xl font-black text-emerald-600 mt-1"><?= $stats['serving_tickets'] ?></h3>
    <span class="text-[11px] text-slate-500 mt-1 block">At office counters</span>
  </div>

  <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm">
    <span class="text-[10px] font-bold text-blue-700 uppercase tracking-wider block">Completed</span>
    <h3 class="text-2xl font-black text-blue-600 mt-1"><?= $stats['completed_tickets'] ?></h3>
    <span class="text-[11px] text-slate-500 mt-1 block">Transactions finished</span>
  </div>

  <div class="bg-white rounded-2xl p-4 border border-slate-200 shadow-sm col-span-2 sm:col-span-1">
    <span class="text-[10px] font-bold text-indigo-700 uppercase tracking-wider block">Pending Requests</span>
    <h3 class="text-2xl font-black text-indigo-600 mt-1"><?= $stats['pending_requests'] ?></h3>
    <span class="text-[11px] text-slate-500 mt-1 block">Online applications</span>
  </div>

</div>

<!-- Departmental Queue Status Table -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden mb-8">
  <div class="p-5 border-b border-slate-100 flex items-center justify-between">
    <div>
      <h2 class="text-base font-bold text-slate-800">Campus Office Queue Live Status</h2>
      <p class="text-xs text-slate-500">Live operational overview across all campus counters</p>
    </div>
    <a href="../display.php" target="_blank" class="text-xs font-bold text-ctu-blue hover:underline flex items-center">
      <i class="fa-solid fa-tv mr-1 text-amber-500"></i> Open Live Monitor
    </a>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
          <th class="py-3 px-5">Department / Office</th>
          <th class="py-3 px-4">Location</th>
          <th class="py-3 px-4 text-center">Now Serving</th>
          <th class="py-3 px-4 text-center">Waiting In Line</th>
          <th class="py-3 px-4 text-center">Completed Today</th>
          <th class="py-3 px-5 text-right">Action</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100 text-xs">
        <?php foreach ($offices as $off): ?>
          <tr class="hover:bg-slate-50 transition">
            <td class="py-3.5 px-5 whitespace-nowrap">
              <div class="flex items-center space-x-2">
                <?php if ($off['office_code'] === 'SAO'): ?>
                  <img src="../assets/images/sao_logo.png" alt="SAO" class="h-6 w-auto object-contain">
                <?php elseif ($off['office_code'] === 'CLN'): ?>
                  <img src="../assets/images/clinic_logo.png" alt="Clinic" class="h-6 w-auto object-contain">
                <?php elseif ($off['office_code'] === 'SSG'): ?>
                  <img src="../assets/images/ssg_logo.png" alt="SSG" class="h-6 w-auto object-contain">
                <?php else: ?>
                  <img src="<?= base_url('assets/images/ctu_logo.png') ?>" alt="CTU" class="h-6 w-auto object-contain">
                <?php endif; ?>
                <div>
                  <span class="font-bold text-slate-800"><?= htmlspecialchars($off['office_name']) ?></span>
                  <span class="ml-1.5 px-2 py-0.5 bg-slate-100 text-slate-600 font-mono font-bold rounded text-[10px]"><?= htmlspecialchars($off['office_code']) ?></span>
                </div>
              </div>
            </td>
            <td class="py-3.5 px-4 text-slate-500 text-[11px] whitespace-nowrap">
              <?= htmlspecialchars($off['location']) ?>
            </td>
            <td class="py-3.5 px-4 text-center whitespace-nowrap">
              <?php if ($off['current_serving']): ?>
                <span class="px-3 py-1 bg-emerald-100 text-emerald-800 font-black rounded-lg text-sm font-mono border border-emerald-300">
                  <?= htmlspecialchars($off['current_serving']) ?>
                </span>
              <?php else: ?>
                <span class="text-slate-400 font-medium">None</span>
              <?php endif; ?>
            </td>
            <td class="py-3.5 px-4 text-center whitespace-nowrap">
              <span class="px-2.5 py-1 rounded-full font-bold text-xs <?= $off['waiting_count'] > 0 ? 'bg-amber-100 text-amber-800' : 'bg-slate-100 text-slate-600' ?>">
                <?= $off['waiting_count'] ?> waiting
              </span>
            </td>
            <td class="py-3.5 px-4 text-center text-slate-600 font-bold whitespace-nowrap">
              <?= $off['completed_count'] ?>
            </td>
            <td class="py-3.5 px-5 text-right whitespace-nowrap">
              <a href="queue_caller.php?office_id=<?= $off['id'] ?>" class="px-3 py-1.5 bg-slate-800 hover:bg-slate-900 text-white rounded-lg text-xs font-semibold shadow-sm transition">
                <i class="fa-solid fa-headset mr-1 text-amber-400"></i> Open Desk
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Recent Queue Activity -->
<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
  <div class="p-5 border-b border-slate-100 flex items-center justify-between">
    <h2 class="text-base font-bold text-slate-800">Recent Queue Tickets (Today)</h2>
    <span class="text-xs text-slate-500"><?= count($recentTickets) ?> most recent</span>
  </div>

  <?php if (empty($recentTickets)): ?>
    <div class="p-8 text-center text-xs text-slate-400">No tickets generated yet today.</div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
            <th class="py-3 px-5">Ticket #</th>
            <th class="py-3 px-4">Student</th>
            <th class="py-3 px-4">Office &amp; Service</th>
            <th class="py-3 px-4">Status</th>
            <th class="py-3 px-5 text-right">Time Issued</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100 text-xs">
          <?php foreach ($recentTickets as $t): ?>
            <tr class="hover:bg-slate-50 transition">
              <td class="py-3 px-5 font-mono font-bold text-ctu-blue whitespace-nowrap">
                <?= htmlspecialchars($t['ticket_number']) ?>
              </td>
              <td class="py-3 px-4 whitespace-nowrap">
                <span class="font-bold text-slate-800"><?= htmlspecialchars($t['full_name']) ?></span>
                <span class="text-[11px] text-slate-400 block"><?= htmlspecialchars($t['student_id_number']) ?></span>
              </td>
              <td class="py-3 px-4 whitespace-nowrap">
                <span class="font-semibold text-slate-700"><?= htmlspecialchars($t['service_name']) ?></span>
                <span class="text-[11px] text-slate-400 block"><?= htmlspecialchars($t['office_name']) ?></span>
              </td>
              <td class="py-3 px-4 whitespace-nowrap">
                <?= render_status_badge($t['status']) ?>
              </td>
              <td class="py-3 px-5 text-right text-slate-500 whitespace-nowrap">
                <?= date('h:i A', strtotime($t['created_at'])) ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>

<?php require_once __DIR__ . '/layout_footer.php'; ?>

