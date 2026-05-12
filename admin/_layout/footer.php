      </main>
    </div>
  </div>

  <script>
    lucide.createIcons();
    const sidebar=document.getElementById('sidebar');
    const overlay=document.getElementById('sidebarOverlay');
    const menuBtn=document.getElementById('menuBtn');
    if(menuBtn){
      menuBtn.addEventListener('click',()=>{
        sidebar.classList.add('open');overlay.classList.add('open');
      });
      overlay.addEventListener('click',()=>{
        sidebar.classList.remove('open');overlay.classList.remove('open');
      });
    }
  </script>
</body>
</html>
