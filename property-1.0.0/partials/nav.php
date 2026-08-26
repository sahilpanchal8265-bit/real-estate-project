<?php
$site_name = 'REALTY';
$site_primary_color = '#0f2a4a';
$site_accent_color = '#2e6ff2';
if (isset($conn) && $conn instanceof mysqli) {
  $site_settings_query = @mysqli_query($conn, "SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ('site_name', 'primary_color', 'accent_color')");
  if ($site_settings_query) {
    while ($site_setting = mysqli_fetch_assoc($site_settings_query)) {
      if ($site_setting['setting_key'] === 'site_name' && $site_setting['setting_value'] !== '') {
        $site_name = $site_setting['setting_value'];
      } elseif ($site_setting['setting_key'] === 'primary_color' && $site_setting['setting_value'] !== '') {
        $site_primary_color = $site_setting['setting_value'];
      } elseif ($site_setting['setting_key'] === 'accent_color' && $site_setting['setting_value'] !== '') {
        $site_accent_color = $site_setting['setting_value'];
      }
    }
  }
}
?>
<style>
  .nav .brand { color: <?php echo htmlspecialchars($site_primary_color, ENT_QUOTES, 'UTF-8'); ?>; }
  .nav .brand i { color: <?php echo htmlspecialchars($site_accent_color, ENT_QUOTES, 'UTF-8'); ?>; }
</style>
<nav class="nav" id="nav">
  <a href="<?php echo $base ?? ''; ?>index.php" class="brand"><i class="fa-solid fa-building-columns"></i><?php echo htmlspecialchars($site_name, ENT_QUOTES, 'UTF-8'); ?></a>
  <div class="nav-links">
    <a href="<?php echo $base ?? ''; ?>index.php">Home</a>
    <a href="<?php echo $base ?? ''; ?>properties.php">Properties</a>
    <a href="<?php echo $base ?? ''; ?>properties.php?type=buy">Buy</a>
    <a href="<?php echo $base ?? ''; ?>properties.php?type=rent">Rent</a>
    <a href="<?php echo $base ?? ''; ?>properties.php?type=sell">Sell</a>
    <a href="<?php echo $base ?? ''; ?>about.php">About</a>
    <a href="<?php echo $base ?? ''; ?>contact.php">Contact</a>
  </div>
  <div class="nav-right">
    <button type="button" class="nav-icon nav-action nav-search-toggle" aria-label="Open property search" title="Search properties" aria-expanded="false">
      <i class="fa-solid fa-magnifying-glass"></i>
    </button>
    <form action="<?php echo $base ?? ''; ?>properties.php" method="get" class="nav-search-form" id="navSearchForm" role="search">
      <label for="navSearchInput" class="sr-only">Search properties</label>
      <input type="search" name="search" id="navSearchInput" placeholder="Search properties..." autocomplete="off">
      <button type="submit" aria-label="Submit property search" title="Submit search"><i class="fa-solid fa-arrow-right"></i></button>
    </form>
    <a href="<?php echo $base ?? ''; ?>favourites.php" class="nav-icon nav-action" aria-label="View favourites" title="View favourites">
      <i class="fa-regular fa-heart"></i>
    </a>
    <?php if (($_SESSION['role'] ?? '') === 'agent'): ?>
      <a href="<?php echo $base ?? ''; ?>dashboard/agent.php" class="agent-nav-link">Agent Dashboard</a>
    <?php endif; ?>
    <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
      <a href="<?php echo $base ?? ''; ?>dashboard/index.php" class="admin-nav-link" aria-label="Open admin dashboard" title="Admin dashboard">
        <i class="fa-solid fa-table-columns"></i><span>Admin Dashboard</span>
      </a>
    <?php endif; ?>
    <?php if (!empty($_SESSION['user_id'])): ?>
      <a href="<?php echo $base ?? ''; ?>profile.php" style="font-size:14px;font-weight:600;color:var(--navy);">My Account</a>
      <a href="<?php echo $base ?? ''; ?>logout.php" class="btn btn-outline" style="padding:10px 18px;">Logout</a>
    <?php else: ?>
      <a href="<?php echo $base ?? ''; ?>login.php" style="font-size:14px;font-weight:600;color:var(--navy);">Login</a>
      <a href="<?php echo $base ?? ''; ?>register.php" class="btn btn-primary" style="padding:11px 20px;">Get Started</a>
    <?php endif; ?>
    <i class="fa-solid fa-bars nav-toggle" id="navToggle"></i>
  </div>
</nav>
<div class="mobile-drawer" id="mobileDrawer">
  <a href="<?php echo $base ?? ''; ?>index.php">Home</a>
  <a href="<?php echo $base ?? ''; ?>properties.php">Properties</a>
  <a href="<?php echo $base ?? ''; ?>properties.php?type=buy">Buy</a>
  <a href="<?php echo $base ?? ''; ?>properties.php?type=rent">Rent</a>
  <a href="<?php echo $base ?? ''; ?>properties.php?type=sell">Sell</a>
  <a href="<?php echo $base ?? ''; ?>about.php">About</a>
  <a href="<?php echo $base ?? ''; ?>contact.php">Contact</a>
  <a href="<?php echo $base ?? ''; ?>login.php">Login</a>
</div>
<style>
.mobile-drawer{ position:fixed; top:0; right:-280px; width:260px; height:100vh; background:#fff; z-index:300; box-shadow:-10px 0 30px rgba(0,0,0,.12); padding:90px 24px; display:flex; flex-direction:column; gap:20px; transition:.3s ease; }
.mobile-drawer.open{ right:0; }
.mobile-drawer a{ font-size:15px; font-weight:600; color:var(--navy); }
.nav-search-toggle{ border:0; padding:0; background:transparent; }
.nav-search-form{ position:absolute; top:calc(100% + 10px); right:112px; display:flex; width:270px; padding:6px; opacity:0; visibility:hidden; transform:translateY(-6px); background:#fff; border:1px solid var(--line); border-radius:10px; box-shadow:0 14px 30px rgba(15,42,74,.12); transition:.2s ease; }
.nav-search-form.open{ opacity:1; visibility:visible; transform:translateY(0); }
.nav-search-form input{ min-width:0; flex:1; padding:9px 10px; border:0; outline:0; color:var(--ink); font:500 13px 'Inter',sans-serif; }
.nav-search-form button{ width:34px; border:0; border-radius:7px; background:var(--navy); color:#fff; cursor:pointer; }
.admin-nav-link{ display:inline-flex; align-items:center; gap:7px; color:var(--navy); font-size:12px; font-weight:700; white-space:nowrap; }
.admin-nav-link i{ color:var(--sky); }
.sr-only{ position:absolute; width:1px; height:1px; padding:0; margin:-1px; overflow:hidden; clip:rect(0,0,0,0); white-space:nowrap; border:0; }
@media (max-width:600px){ .nav-search-form{ right:20px; width:min(270px,calc(100vw - 40px)); } }
</style>
<script>
  (function(){
    var nav = document.getElementById('nav');
    if(nav){ window.addEventListener('scroll', () => nav.classList.toggle('solid', window.scrollY > 40)); }
    var toggle = document.getElementById('navToggle');
    var drawer = document.getElementById('mobileDrawer');
    if(toggle && drawer){ toggle.addEventListener('click', () => drawer.classList.toggle('open')); }
    var searchToggle = document.querySelector('.nav-search-toggle');
    var searchForm = document.getElementById('navSearchForm');
    var searchInput = document.getElementById('navSearchInput');
    if(searchToggle && searchForm && searchInput){
      searchToggle.addEventListener('click', function(){
        var isOpen = searchForm.classList.toggle('open');
        searchToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        if(isOpen) searchInput.focus();
      });
      document.addEventListener('click', function(event){
        if(!searchForm.contains(event.target) && !searchToggle.contains(event.target)){
          searchForm.classList.remove('open');
          searchToggle.setAttribute('aria-expanded', 'false');
        }
      });
    }
  })();
</script>
