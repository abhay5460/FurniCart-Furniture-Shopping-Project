    </div><!-- /.wc-content -->
  </div><!-- /.wc-main -->
</div><!-- /.wc-shell -->

<!-- Vendor JS (kept for compatibility with other pages) -->
<script src="assets/vendors/js/vendor.bundle.base.js"></script>
<script src="assets/js/off-canvas.js"></script>
<script src="assets/js/hoverable-collapse.js"></script>
<script src="assets/js/misc.js"></script>

<!-- Avatar dropdown toggle -->
<script>
(function(){
  var btn = document.getElementById('wc-avatar-btn');
  var dd  = document.getElementById('wc-avatar-dropdown');
  if (!btn || !dd) return;
  btn.addEventListener('click', function(e){
    e.stopPropagation();
    dd.style.display = dd.style.display === 'none' ? 'block' : 'none';
  });
  document.addEventListener('click', function(){ dd.style.display = 'none'; });
})();
</script>
</body>
</html>