      </div> <!-- /p-4 sm:p-6 lg:p-8 -->
      
      <!-- Footer -->
      <footer class="mt-auto bg-white border-t border-slate-200 px-6 py-4 text-center text-xs text-slate-500">
        <p>&copy; <?= date('Y') ?> Cebu Technological University - Daanbantayan Campus • Student Services &amp; Queue Management</p>
      </footer>
    </main>
  </div>

  <!-- Mobile Sidebar Overlay & Script -->
  <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden backdrop-blur-sm"></div>

  <!-- Real-time Serving Notification Modal for Student -->
  <div id="servingAlertModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/70 backdrop-blur-md hidden">
    <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border-4 border-emerald-500 overflow-hidden text-center p-6 sm:p-8 animate-bounce">
      <div class="w-16 h-16 bg-emerald-500 text-white rounded-full flex items-center justify-center text-3xl mx-auto mb-4 shadow-lg animate-pulse">
        <i class="fa-solid fa-bullhorn"></i>
      </div>
      <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-black bg-emerald-100 text-emerald-800 uppercase tracking-widest mb-2">
        NOW SERVING AT COUNTER
      </span>
      <h2 class="text-4xl font-black font-mono text-slate-900 my-2" id="alertTicketNumber">REG-000</h2>
      <p class="text-sm font-bold text-slate-800" id="alertOfficeName">Office</p>
      <p class="text-xs text-slate-500 mt-1 mb-6 leading-relaxed">
        Your number is now being served! Please proceed immediately to the counter with your Student ID.
      </p>
      <div class="flex items-center justify-center space-x-3">
        <button onclick="dismissServingAlert()" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md transition">
          I'm on My Way!
        </button>
      </div>
    </div>
  </div>

  <script>
    const mobileBtn = document.getElementById('mobileMenuBtn');
    const closeBtn = document.getElementById('closeSidebarBtn');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    if (mobileBtn && sidebar) {
      mobileBtn.addEventListener('click', () => {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
      });
    }

    function closeSidebar() {
      if (sidebar) sidebar.classList.add('-translate-x-full');
      if (overlay) overlay.classList.add('hidden');
    }

    if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
    if (overlay) overlay.addEventListener('click', closeSidebar);

    // Live Student Ticket Status Polling
    const currentStudentId = <?= (int)($user['id'] ?? 0) ?>;
    let hasAlertedForTicket = sessionStorage.getItem('alerted_ticket_id');

    function playAlertSound() {
      try {
        const audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        const osc = audioCtx.createOscillator();
        const gain = audioCtx.createGain();
        osc.type = 'triangle';
        osc.frequency.setValueAtTime(800, audioCtx.currentTime);
        gain.gain.setValueAtTime(0.3, audioCtx.currentTime);
        gain.gain.exponentialRampToValueAtTime(0.01, audioCtx.currentTime + 0.8);
        osc.connect(gain);
        gain.connect(audioCtx.destination);
        osc.start();
        osc.stop(audioCtx.currentTime + 0.8);
      } catch (e) {}
    }

    function dismissServingAlert() {
      document.getElementById('servingAlertModal').classList.add('hidden');
    }

    async function checkStudentQueue() {
      if (!currentStudentId) return;
      try {
        const res = await fetch(`../api/queue_status.php?student_id=${currentStudentId}`);
        const data = await res.json();
        if (data.status === 'success' && data.student_ticket) {
          const t = data.student_ticket;
          if (t.status === 'Now Serving' && hasAlertedForTicket != t.id) {
            hasAlertedForTicket = t.id;
            sessionStorage.setItem('alerted_ticket_id', t.id);
            document.getElementById('alertTicketNumber').textContent = t.ticket_number;
            document.getElementById('alertOfficeName').textContent = t.office_name;
            document.getElementById('servingAlertModal').classList.remove('hidden');
            playAlertSound();
            if ('speechSynthesis' in window) {
              const utter = new SpeechSynthesisUtterance(`Your ticket number ${t.ticket_number} is now being served at ${t.office_name}`);
              window.speechSynthesis.speak(utter);
            }
          }
        }
      } catch (e) {}
    }

    setInterval(checkStudentQueue, 5000);
  </script>
</body>
</html>

