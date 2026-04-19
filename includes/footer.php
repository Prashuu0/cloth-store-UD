</main>
<footer class="ud-footer">
    <div class="ud-footer-grid">
        <div>
            <div class="ud-brand ud-brand--footer"><span class="ud-brand-mark">UD</span> Urban Drip</div>
            <p class="ud-footer-desc">Streetwear and daily essentials. Quality fabrics, clean fits, fair prices.</p>
        </div>
        <div>
            <h4>Shop</h4>
            <a href="index.php">Home</a>
            <a href="index.php#shop">Catalog</a>
            <a href="cart.php">Bag</a>
        </div>
        <div>
            <h4>Help</h4>
            <a href="contact.php">Contact</a>
            <a href="orders.php">Track orders</a>
        </div>
        <div>
            <h4>Follow</h4>
            <a href="#" rel="noopener">Instagram</a>
            <a href="#" rel="noopener">WhatsApp</a>
        </div>
    </div>
    <p class="ud-copy">© <?php echo date('Y'); ?> Urban Drip. All rights reserved.</p>
</footer>
<script>
(function(){
  if(localStorage.getItem('ud-theme')==='light') document.body.classList.add('light');
  var t=document.getElementById('themeToggle');
  if(!t) return;
  t.addEventListener('click',function(){
    document.body.classList.toggle('light');
    localStorage.setItem('ud-theme', document.body.classList.contains('light') ? 'light' : 'dark');
  });
})();
</script>
