      </div> <!-- /p-4 sm:p-6 lg:p-8 -->
      
      <footer class="mt-auto bg-white border-t border-slate-200 px-6 py-4 text-center text-xs text-slate-500">
        <p>&copy; <?= date('Y') ?> Cebu Technological University - Daanbantayan Campus • Staff &amp; Administrator Management Desk</p>
      </footer>
    </main>
  </div>

  <div id="sidebarOverlay" class="fixed inset-0 bg-slate-900/50 z-40 hidden lg:hidden backdrop-blur-sm"></div>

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
  </script>
</body>
</html>

