<footer>
  <div class="container">
    <div class="footer-grid">
      <div class="footer-brand">
        <div class="brand" style="color:#fff;">REALTY</div>
        <p>Making property discovery simple, beautiful and trustworthy.</p>
        <div class="socials">
          <a href="#"><i class="fa-brands fa-instagram"></i></a>
          <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
          <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
          <a href="#"><i class="fa-brands fa-youtube"></i></a>
        </div>
      </div>
      <div><h4>Company</h4><ul><li><a href="<?php echo $base ?? ''; ?>about.php">About</a></li><li><a href="<?php echo $base ?? ''; ?>contact.php">Contact</a></li><li><a href="#">Careers</a></li></ul></div>
      <div><h4>Properties</h4><ul><li><a href="<?php echo $base ?? ''; ?>properties.php?type=buy">Buy</a></li><li><a href="<?php echo $base ?? ''; ?>properties.php?type=rent">Rent</a></li><li><a href="<?php echo $base ?? ''; ?>properties.php?type=sell">Sell</a></li><li><a href="<?php echo $base ?? ''; ?>dashboard/addproperty.php">List Property</a></li></ul></div>
      <div><h4>Contact</h4><ul><li><i class="fa-solid fa-envelope"></i> hello@realty.com</li><li><i class="fa-solid fa-phone"></i> +91 98765 43210</li><li><i class="fa-solid fa-location-dot"></i> Ahmedabad, Gujarat</li></ul></div>
    </div>
    <div class="footer-bottom">
      <span>© 2026 REALTY. All rights reserved.</span>
      <span>Privacy · Terms</span>
    </div>
  </div>
</footer>
<script>
(function () {
  var key = 'realty-favorites';
  var isLoggedIn = <?php echo !empty($_SESSION['user_id']) ? 'true' : 'false'; ?>;
  var saved;
  try { saved = JSON.parse(localStorage.getItem(key) || '[]'); } catch (error) { saved = []; }
  if (!Array.isArray(saved)) saved = [];
  var favorites = new Set(saved.map(String));

  function update(button, active) {
    var icon = button.querySelector('i');
    button.classList.toggle('is-favorite', active);
    button.setAttribute('aria-pressed', active ? 'true' : 'false');
    button.setAttribute('aria-label', active ? 'Remove from favorites' : 'Save to favorites');
    if (icon) icon.className = active ? 'fa-solid fa-heart' : 'fa-regular fa-heart';
  }

  document.querySelectorAll('[data-favorite-id]').forEach(function (button) {
    var id = String(button.dataset.favoriteId);
    update(button, favorites.has(id));
    button.addEventListener('click', function () {
      if (favorites.has(id)) favorites.delete(id); else favorites.add(id);
      localStorage.setItem(key, JSON.stringify(Array.from(favorites)));
      update(button, favorites.has(id));

      if (isLoggedIn) {
        fetch('toggle_favourite.php', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: new URLSearchParams({
            property_id: id,
            desired: favorites.has(id) ? '1' : '0',
            redirect: 'properties.php'
          })
        }).catch(function () {});
      }
    });
  });
})();
</script>
