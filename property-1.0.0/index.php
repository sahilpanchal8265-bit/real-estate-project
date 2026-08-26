<?php
session_start();
require_once __DIR__ . '/connection.php';
$base = '';
$page_title = "REALTY — Find a Place You'll Love to Call Home";

/* ---------- Featured properties (live from DB) ---------- */
$home_query = "
  SELECT p.*, ps.sq_ft, ps.bedrooms, ps.bathrooms, ps.parking_spaces,
         pr.area_sq_ft, pr.price_per_sq_ft,
         (SELECT pi.image FROM property_images pi
          WHERE pi.property_id = p.property_id
          ORDER BY pi.image_id DESC LIMIT 1) AS image
  FROM properties p
  LEFT JOIN property_specifications ps ON ps.property_id = p.property_id
  LEFT JOIN property_prices pr ON pr.property_id = p.property_id
  WHERE p.status = 'Available'
  ORDER BY p.created_at DESC
  LIMIT 8
";
$home_result = mysqli_query($conn, $home_query);

/* ---------- Live stats (real counts, no fake numbers) ---------- */
$stat_properties = 0;
$stat_users = 0;
$stat_sale = 0;
$stat_rent = 0;
$stat_agent_properties = 0;
$stat_agents = 0;
if ($r = mysqli_query($conn, "SELECT COUNT(*) c FROM properties")) {
  $stat_properties = (int) mysqli_fetch_assoc($r)['c'];
}
if ($r = mysqli_query($conn, "SELECT COUNT(*) c FROM users")) {
  $stat_users = (int) mysqli_fetch_assoc($r)['c'];
}
if ($r = mysqli_query($conn, "SELECT COUNT(*) c FROM properties WHERE purpose='Sale' AND status='Available'")) {
  $stat_sale = (int) mysqli_fetch_assoc($r)['c'];
}
if ($r = mysqli_query($conn, "SELECT COUNT(*) c FROM properties WHERE purpose='Rent' AND status='Available'")) {
  $stat_rent = (int) mysqli_fetch_assoc($r)['c'];
}
if ($r = mysqli_query($conn, "SELECT COUNT(*) c FROM properties p INNER JOIN users u ON u.user_id = p.user_id WHERE u.role = 'agent'")) {
  $stat_agent_properties = (int) mysqli_fetch_assoc($r)['c'];
}
if ($r = mysqli_query($conn, "SELECT COUNT(*) c FROM users WHERE role = 'agent'")) {
  $stat_agents = (int) mysqli_fetch_assoc($r)['c'];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <?php include __DIR__ . '/partials/head.php'; ?>
  <style>
    .stats-grid { grid-template-columns: repeat(6, minmax(0, 1fr)); }
    @media (max-width: 1100px) { .stats-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (max-width: 760px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 480px) { .stats-grid { grid-template-columns: 1fr; } }
  </style>
</head>

<body class="home-page">
  <?php include __DIR__ . '/partials/nav.php'; ?>

  <!-- ===== HERO ===== -->
  <header class="hero">
    <div class="hero-bg"></div>
    <div class="container">
      <div class="hero-grid">
        <div>
          <div class="eyebrow" style="margin-bottom:16px;">Verified Listings Only</div>
          <h1>Find a Place<br>You'll Love to <span>Call Home.</span></h1>
          <p>Discover exceptional homes, apartments and commercial properties designed around the way you
            live.</p>
          <div class="hero-btns">
            <a href="properties.php" class="btn btn-primary">Explore Properties</a>
            <a href="dashboard/addproperty.php" class="btn btn-outline">List Your Property</a>
          </div>
        </div>

        <div class="hero-art">
          <svg viewBox="0 0 480 420" width="100%" height="100%">
            <ellipse cx="240" cy="380" rx="220" ry="20" fill="#EEF3FC" />
            <rect x="60" y="220" width="180" height="140" rx="4" fill="#0F2A4A" />
            <rect x="60" y="180" width="180" height="46" fill="#16375E" />
            <polygon points="55,180 150,120 245,180" fill="#2E6FF2" />
            <rect x="90" y="250" width="34" height="34" fill="#EAF1FF" />
            <rect x="140" y="250" width="34" height="34" fill="#EAF1FF" />
            <rect x="190" y="250" width="34" height="34" fill="#EAF1FF" />
            <rect x="130" y="310" width="50" height="50" fill="#C9A227" />
            <rect x="270" y="140" width="120" height="220" rx="4" fill="#EAF1FF" stroke="#D6E2F7" />
            <g fill="#2E6FF2">
              <rect x="285" y="160" width="18" height="18" />
              <rect x="315" y="160" width="18" height="18" />
              <rect x="345" y="160" width="18" height="18" />
              <rect x="285" y="190" width="18" height="18" />
              <rect x="315" y="190" width="18" height="18" />
              <rect x="345" y="190" width="18" height="18" />
              <rect x="285" y="220" width="18" height="18" />
              <rect x="315" y="220" width="18" height="18" />
              <rect x="345" y="220" width="18" height="18" />
              <rect x="285" y="250" width="18" height="18" />
              <rect x="315" y="250" width="18" height="18" />
              <rect x="345" y="250" width="18" height="18" />
            </g>
            <ellipse cx="340" cy="330" rx="55" ry="26" fill="#BFDBFF" />
            <circle cx="410" cy="90" r="20" fill="none" stroke="#2E6FF2" stroke-width="3" />
            <circle cx="60" cy="90" r="6" fill="#C9A227" />
            <circle cx="410" cy="200" r="4" fill="#2E6FF2" />
            <path d="M410 105 L410 145 M395 130 L425 130" stroke="#0F2A4A" stroke-width="3" stroke-linecap="round" />
            <circle cx="30" cy="330" r="18" fill="#CFE3D8" />
            <rect x="26" y="330" width="8" height="30" fill="#8A6A46" />
            <circle cx="450" cy="340" r="16" fill="#CFE3D8" />
            <rect x="446" y="340" width="8" height="26" fill="#8A6A46" />
          </svg>

          <div class="floating-chip chip-1"><i class="fa-solid fa-circle-check"></i> Verified Property</div>
          <div class="floating-chip chip-2"><i class="fa-solid fa-tag"></i> ₹85 Lakh</div>
          <div class="floating-chip chip-3"><i class="fa-solid fa-bed"></i> 3 BHK</div>
          <div class="floating-chip chip-4"><i class="fa-solid fa-ruler-combined"></i> 1,850 sq.ft.</div>
        </div>
      </div>

      <!-- ===== SEARCH WIDGET ===== -->
      <form class="search-widget" action="properties.php" method="get">
        <div class="search-tabs">
          <button type="button" class="active" data-type="buy">Buy</button>
          <button type="button" data-type="rent">Rent</button>
          <button type="button" data-type="sell">Sell</button>
        </div>
        <input type="hidden" name="type" id="typeInput" value="buy">
        <div class="search-fields">
          <div class="s-field"><label>Location</label><input type="text" name="search"
              placeholder="City, locality or title"></div>
          <div class="s-field"><label>Property Type</label><select name="ptype">
              <option>Apartment</option>
              <option>Villa</option>
              <option>House</option>
              <option>Commercial</option>
            </select></div>
          <div class="s-field"><label>Price</label><select name="price">
              <option>Any</option>
              <option>Under ₹50L</option>
              <option>₹50L–1Cr</option>
              <option>₹1Cr+</option>
            </select></div>
          <div class="s-field"><label>Bedrooms</label><select name="bedrooms">
              <option>Any</option>
              <option>1</option>
              <option>2</option>
              <option>3</option>
              <option>4+</option>
            </select></div>
          <button type="submit" class="search-submit">Search Property</button>
        </div>
      </form>
    </div>
  </header>

  <!-- ===== STATS (live from DB) ===== -->
  <section class="stats">
    <div class="container stats-grid">
      <div class="stat-card">
        <div class="stat-num" data-count="<?php echo $stat_properties; ?>">0</div>
        <div class="stat-label">Total Properties</div>
      </div>
      <div class="stat-card">
        <div class="stat-num" data-count="<?php echo $stat_users; ?>">0</div>
        <div class="stat-label">Registered Users</div>
      </div>
      <div class="stat-card">
        <div class="stat-num" data-count="<?php echo $stat_sale; ?>">0</div>
        <div class="stat-label">Properties For Sale</div>
      </div>
      <div class="stat-card">
        <div class="stat-num" data-count="<?php echo $stat_rent; ?>">0</div>
        <div class="stat-label">Properties For Rent</div>
      </div>
      <div class="stat-card">
        <div class="stat-num" data-count="<?php echo $stat_agent_properties; ?>">0</div>
        <div class="stat-label">Agent Listings</div>
      </div>
      <div class="stat-card">
        <div class="stat-num" data-count="<?php echo $stat_agents; ?>">0</div>
        <div class="stat-label">Property Agents</div>
      </div>
    </div>
  </section>

  <!-- ===== FEATURED PROPERTIES (live from DB) ===== -->
  <section class="section">
    <div class="container">
      <div class="section-head">
        <div class="eyebrow">Featured Properties</div>
        <h2>Hand-picked homes worth a look</h2>
        <p>Explore hand-picked properties in the most desirable locations, pulled live from our latest listings.
        </p>
      </div>
      <div class="prop-grid">
        <?php if ($home_result && mysqli_num_rows($home_result) > 0): ?>
          <?php while ($p = mysqli_fetch_assoc($home_result)):
            $pid = (int) $p['property_id'];
            $title = htmlspecialchars($p['title'] ?? 'Property', ENT_QUOTES, 'UTF-8');
            $purpose = htmlspecialchars($p['purpose'] ?? 'Sale', ENT_QUOTES, 'UTF-8');
            $image = 'assets/images/img_1.jpg';
            if (!empty($p['image'])) {
              $img_path = 'dashboard/' . ltrim($p['image'], '/');
              if (file_exists(__DIR__ . '/' . $img_path)) {
                $image = $img_path;
              }
            }
            $area = (float) ($p['area_sq_ft'] ?? $p['sq_ft'] ?? 0);
            $price = (float) ($p['price_per_sq_ft'] ?? 0) * $area;
            $badgeClass = $purpose === 'Rent' ? 'rent' : ($purpose === 'Lease' ? 'lease' : '');
            ?>
            <div class="prop-card">
              <div class="prop-photo">
                <span class="badge <?php echo $badgeClass; ?>">For <?php echo $purpose; ?></span>
                <button type="button" class="fav" data-favorite-id="<?php echo $pid; ?>"
                  aria-label="Save <?php echo $title; ?> to favorites" aria-pressed="false"><i
                    class="fa-regular fa-heart"></i></button>
                <a href="property-single.php?id=<?php echo $pid; ?>"><img
                    src="<?php echo htmlspecialchars($image, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo $title; ?>"></a>
              </div>
              <div class="prop-body">
                <div class="prop-price">₹<?php echo number_format($price); ?></div>
                <div class="prop-title"><?php echo $title; ?></div>
                <div class="prop-loc"><i class="fa-solid fa-location-dot"></i> Location on request</div>
                <div class="prop-specs">
                  <span><i class="fa-solid fa-bed"></i> <?php echo (int) ($p['bedrooms'] ?? 0); ?> Beds</span>
                  <span><i class="fa-solid fa-bath"></i> <?php echo (int) ($p['bathrooms'] ?? 0); ?>
                    Baths</span>
                  <span><i class="fa-solid fa-square-parking"></i>
                    <?php echo (int) ($p['parking_spaces'] ?? 0); ?></span>
                </div>
                <a href="property-single.php?id=<?php echo $pid; ?>" class="prop-cta">View Details</a>
              </div>
            </div>
          <?php endwhile; ?>
        <?php else: ?>
          <p style="text-align:center;color:var(--muted);grid-column:1/-1;">No properties listed yet — be the
            first to add one.</p>
        <?php endif; ?>
      </div>
      <div style="text-align:center;margin-top:40px;">
        <a href="properties.php" class="btn btn-outline">View All Properties</a>
      </div>
    </div>
  </section>

  <!-- ===== CATEGORIES ===== -->
  <section class="section home-band home-band-categories">
    <div class="container">
      <div class="section-head">
        <div class="eyebrow">Browse By Category</div>
        <h2>Whatever you're looking for, it's here</h2>
      </div>
      <div class="cat-grid">
        <?php
        $cats = [
          ['Apartments', 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?w=500&q=80'],
          ['Villas', 'https://images.unsplash.com/photo-1613490493576-7fde63acd811?w=500&q=80'],
          ['Houses', 'https://images.unsplash.com/photo-1568605114967-8130f3a36994?w=500&q=80'],
          ['Commercial', 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=500&q=80'],
        ];
        foreach ($cats as $c):
          ?>
          <a href="properties.php" class="cat-card">
            <img src="<?php echo $c[1]; ?>" alt="<?php echo $c[0]; ?>">
            <div class="cat-overlay">
              <div class="cat-name"><?php echo $c[0]; ?></div>
              <div class="cat-count">Browse listings</div>
            </div>
            <div class="cat-arrow"><i class="fa-solid fa-arrow-right"></i></div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- ===== BUY / RENT / LEASE ===== -->
  <section class="section">
    <div class="container">
      <div class="brl-grid">
        <div class="brl-card">
          <img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=600&q=80" alt="Buy">
          <div class="brl-overlay">
            <h3>Buy</h3>
            <p>Own a place that truly feels like yours.</p><a href="properties.php?type=buy">Explore <i
                class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="brl-card">
          <img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=600&q=80" alt="Rent">
          <div class="brl-overlay">
            <h3>Rent</h3>
            <p>Find flexible homes that fit your lifestyle.</p><a href="properties.php?type=rent">Explore <i
                class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
        <div class="brl-card">
          <img src="https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=600&q=80" alt="Lease">
          <div class="brl-overlay">
            <h3>Lease</h3>
            <p>Discover commercial and residential leasing.</p><a href="properties.php?type=sell">Explore <i
                class="fa-solid fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== WHY CHOOSE US ===== -->
  <section class="section home-band home-band-benefits">
    <div class="container">
      <div class="section-head">
        <div class="eyebrow">Why Choose Us</div>
        <h2>A simpler way to find property</h2>
      </div>
      <div class="why-grid">
        <div class="why-card">
          <div class="why-icon"><i class="fa-solid fa-shield-halved"></i></div>
          <h3>Verified Listings</h3>
          <p>Every property is presented with trustworthy information.</p>
        </div>
        <div class="why-card">
          <div class="why-icon"><i class="fa-solid fa-map-location-dot"></i></div>
          <h3>Prime Locations</h3>
          <p>Discover properties in desirable locations.</p>
        </div>
        <div class="why-card">
          <div class="why-icon"><i class="fa-solid fa-user-tie"></i></div>
          <h3>Trusted Agents</h3>
          <p>Connect with professional property experts.</p>
        </div>
        <div class="why-card">
          <div class="why-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
          <h3>Simple Experience</h3>
          <p>Search and explore properties without complexity.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== TESTIMONIALS ===== -->
  <section class="section">
    <div class="container">
      <div class="section-head">
        <div class="eyebrow">Testimonials</div>
        <h2>What our customers say</h2>
      </div>
      <div class="testi-wrap">
        <i class="fa-solid fa-quote-left"></i>
        <p class="quote">"Finding our dream home was incredibly simple. The property browsing experience was
          beautiful and easy to use."</p>
        <div class="testi-user">
          <img class="testi-avatar" src="https://images.unsplash.com/photo-1508214751196-bcfd4ca60f91?w=100&q=80"
            alt="Riya Mehta">
          <div style="text-align:left;">
            <div class="testi-name">Riya Mehta</div>
            <div class="testi-loc">Ahmedabad, Gujarat</div>
          </div>
        </div>
        <div class="stars"><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i
            class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i><i class="fa-solid fa-star"></i>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== CTA ===== -->
  <section class="container" style="padding-bottom:100px;">
    <div class="cta-band">
      <h2>Ready to Find Your Next Property?</h2>
      <p>Explore thousands of properties and discover a place that feels like home.</p>
      <div class="cta-btns">
        <a href="properties.php" class="btn btn-primary" style="background:var(--sky);">Explore Properties</a>
        <a href="dashboard/addproperty.php" class="btn btn-outline">Sell Your Property</a>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/partials/footer.php'; ?>

  <script>
    document.querySelectorAll('.search-tabs button').forEach(btn => {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.search-tabs button').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('typeInput').value = btn.dataset.type;
      });
    });

    const counters = document.querySelectorAll('.stat-num');
    const io = new IntersectionObserver((entries) => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          const el = e.target,
            target = parseInt(el.dataset.count, 10) || 0;
          let cur = 0;
          const step = Math.max(1, Math.ceil(target / 60));
          const t = setInterval(() => {
            cur += step;
            if (cur >= target) {
              cur = target;
              clearInterval(t);
            }
            el.textContent = cur.toLocaleString();
          }, 25);
          io.unobserve(el);
        }
      });
    }, {
      threshold: .4
    });
    counters.forEach(c => io.observe(c));
  </script>
</body>

</html>