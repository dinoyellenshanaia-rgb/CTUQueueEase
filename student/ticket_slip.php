<?php
// student/ticket_slip.php - Printable Queue Ticket Receipt
require_once __DIR__ . '/../config/helpers.php';
require_login(['student', 'staff', 'admin']);

$user = current_user();
$ticketId = (int)($_GET['id'] ?? 0);

if ($ticketId <= 0) {
    die("Invalid ticket ID.");
}

// Fetch ticket details
$stmt = $pdo->prepare("
    SELECT q.*, o.office_name, o.office_code, o.location, s.service_name, s.estimated_minutes,
           u.full_name, u.student_id_number, u.course, u.year_level
    FROM queue_tickets q
    JOIN offices o ON q.office_id = o.id
    JOIN services s ON q.service_id = s.id
    JOIN users u ON q.student_id = u.id
    WHERE q.id = ?
");
$stmt->execute([$ticketId]);
$ticket = $stmt->fetch();

if (!$ticket) {
    die("Ticket not found.");
}

// Security: If student, ensure ticket belongs to them
if ($user['role'] === 'student' && $ticket['student_id'] != $user['id']) {
    die("Unauthorized access to ticket.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Queue Slip - <?= htmlspecialchars($ticket['ticket_number']) ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <style>
    @media print {
      body {
        background: transparent !important;
        padding: 0 !important;
      }
      .no-print {
        display: none !important;
      }
      .slip-card {
        box-shadow: none !important;
        border: 1px dashed #000 !important;
        max-width: 100% !important;
        margin: 0 auto !important;
      }
    }
  </style>
</head>
<body class="bg-slate-100 min-h-screen py-10 px-4 flex flex-col items-center justify-center font-sans">

  <!-- Action Bar (Hidden on Print) -->
  <div class="max-w-sm w-full mb-4 flex items-center justify-between no-print">
    <a href="<?= $user['role'] === 'student' ? 'dashboard.php' : '../admin/queue_caller.php' ?>" class="text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center">
      <i class="fa-solid fa-arrow-left mr-1.5"></i> <?= $user['role'] === 'student' ? 'Back to Dashboard' : 'Back to Caller Desk' ?>
    </a>
    <button onclick="window.print()" class="px-4 py-2 bg-blue-900 hover:bg-blue-950 text-white rounded-xl text-xs font-bold shadow transition flex items-center">
      <i class="fa-solid fa-print mr-1.5 text-amber-300"></i> Print Ticket Slip
    </button>
  </div>

  <!-- Ticket Slip Card -->
  <div class="slip-card max-w-sm w-full bg-white rounded-3xl shadow-xl border border-slate-200 p-6 sm:p-8 text-center relative overflow-hidden">
    
    <!-- Header -->
    <div class="border-b-2 border-dashed border-slate-200 pb-5 mb-5">
      <?php if ($ticket['office_code'] === 'SAO'): ?>
        <div class="mb-2 flex justify-center">
          <img src="<?= base_url('assets/images/sao_logo.png') ?>" alt="SAO Logo" class="h-12 object-contain">
        </div>
      <?php elseif ($ticket['office_code'] === 'CLN'): ?>
        <div class="mb-2 flex justify-center">
          <img src="<?= base_url('assets/images/clinic_logo.png') ?>" alt="Clinic Logo" class="h-12 object-contain">
        </div>
      <?php elseif ($ticket['office_code'] === 'SSG'): ?>
        <div class="mb-2 flex justify-center">
          <img src="<?= base_url('assets/images/ssg_logo.png') ?>" alt="SSG Logo" class="h-12 object-contain">
        </div>
      <?php else: ?>
        <div class="mb-2 flex justify-center">
          <img src="<?= base_url('assets/images/ctu_logo.png') ?>" alt="CTU Seal" class="h-12 object-contain">
        </div>
      <?php endif; ?>
      <h1 class="text-sm font-black tracking-tight text-slate-900 uppercase">Cebu Technological University</h1>
      <p class="text-[11px] font-bold text-amber-600">Daanbantayan Campus</p>
      <p class="text-[10px] text-slate-400 uppercase tracking-widest mt-0.5">Digital Queue Ticket Slip</p>
    </div>

    <!-- Office & Big Ticket Number -->
    <div class="mb-5">
      <span class="px-3 py-1 bg-blue-50 text-blue-900 rounded-full font-bold text-xs uppercase tracking-wider border border-blue-200">
        <?= htmlspecialchars($ticket['office_name']) ?>
      </span>
      <div class="text-5xl font-black font-mono tracking-tight text-slate-900 my-4 py-2 bg-slate-50 rounded-2xl border border-slate-100">
        <?= htmlspecialchars($ticket['ticket_number']) ?>
      </div>
      <p class="text-xs font-bold text-slate-700"><?= htmlspecialchars($ticket['service_name']) ?></p>
      <p class="text-[11px] text-slate-400 mt-0.5"><i class="fa-solid fa-location-dot mr-1 text-slate-400"></i> <?= htmlspecialchars($ticket['location']) ?></p>
    </div>

    <!-- Student Details -->
    <div class="bg-slate-50 rounded-2xl p-3.5 text-left text-xs space-y-1.5 border border-slate-100 mb-5">
      <div class="flex justify-between items-center">
        <span class="text-slate-400">Student:</span>
        <strong class="text-slate-800"><?= htmlspecialchars($ticket['full_name']) ?></strong>
      </div>
      <div class="flex justify-between items-center">
        <span class="text-slate-400">ID Number:</span>
        <span class="font-mono font-bold text-blue-900"><?= htmlspecialchars($ticket['student_id_number']) ?></span>
      </div>
      <div class="flex justify-between items-center">
        <span class="text-slate-400">Program:</span>
        <span class="text-slate-700"><?= htmlspecialchars($ticket['course'] ?: 'Student') ?> (<?= htmlspecialchars($ticket['year_level'] ?: '') ?>)</span>
      </div>
      <div class="flex justify-between items-center pt-1 border-t border-slate-200 text-[11px]">
        <span class="text-slate-400">Date Issued:</span>
        <span class="text-slate-600"><?= date('M d, Y • h:i A', strtotime($ticket['created_at'])) ?></span>
      </div>
    </div>

    <!-- Fake Barcode Aesthetic -->
    <div class="py-2 border-t border-b border-slate-100 mb-4">
      <div class="font-mono text-lg font-black tracking-[0.3em] text-slate-800 select-none">
        ||||| | |||| || ||| |||| | ||
      </div>
      <span class="text-[9px] font-mono text-slate-400 uppercase tracking-widest block mt-0.5">
        *<?= htmlspecialchars($ticket['ticket_number']) ?>*
      </span>
    </div>

    <!-- Instructions -->
    <div class="text-[10px] text-slate-400 leading-relaxed text-left space-y-1">
      <p>• Monitor your number on the campus TV monitor or portal.</p>
      <p>• When your number is called, proceed to the counter immediately.</p>
      <p>• Please bring your valid Student ID card.</p>
    </div>

  </div>

</body>
</html>

