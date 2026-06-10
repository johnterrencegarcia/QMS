<?php
require_once __DIR__ . '/db.php';
// Fetch stats (with fallback if tables don't exist)
$queueCount = 0;
$servedToday = 0;
$branches = 0;
$dbError = null;

try {
    $queueCount = $pdo->query('SELECT COUNT(*) FROM queues WHERE status = "waiting"')->fetchColumn() ?? 0;
    $servedToday = $pdo->query('SELECT COUNT(*) FROM queues WHERE status = "served" AND DATE(served_at) = CURDATE()')->fetchColumn() ?? 0;
    $branches = $pdo->query('SELECT COUNT(*) FROM branches')->fetchColumn() ?? 0;
} catch (PDOException $e) {
    $dbError = "Database tables not initialized. Run: mysql -u root -p < init.sql";
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>QMS — Modern Queue Management for Business</title>
  <meta name="description" content="Streamline customer flow, cut wait times, and boost satisfaction with QMS — the modern queue management system built for businesses.">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
  
  <!-- Stylesheets -->
  <link rel="stylesheet" href="css/reset.css">
  <link rel="stylesheet" href="css/animations.css">
  <link rel="stylesheet" href="css/navbar.css">
  <link rel="stylesheet" href="css/hero.css">
  <link rel="stylesheet" href="css/components.css">
  <link rel="stylesheet" href="css/responsive.css">
</head>
<body>

  <!-- Cursor Glow -->
  <div class="cursor-glow" id="cursorGlow"></div>

  <!-- Navbar -->
  <nav class="navbar" id="navbar">
    <div class="inner">
      <a href="index.php" class="logo">
        <div class="logo-mark">Q</div>
        QMS
      </a>
      <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
        <span></span><span></span><span></span>
      </button>
      <ul class="nav-links" id="navLinks">
        <li><a href="#features">Features</a></li>
        <li><a href="#how-it-works">How It Works</a></li>
        <li><a href="#access">Access</a></li>
        <li><a href="#access" class="nav-cta">Get Started</a></li>
      </ul>
    </div>
  </nav>

  <?php if ($dbError): ?>
  <div class="db-alert" role="alert">
    <strong>Setup Required:</strong> <?php echo htmlspecialchars($dbError); ?>
  </div>
  <?php endif; ?>

  <!-- Hero Section -->
  <section class="hero" id="hero">
    <div class="hero-grid"></div>
    <div class="hero-orb hero-orb-1"></div>
    <div class="hero-orb hero-orb-2"></div>
    <div class="hero-content reveal">
      <div class="hero-badge">
        <div class="hero-badge-dot"></div>
        Live queue management — built for teams
      </div>
      <h1>
        Stop the chaos.<br>
        <span class="highlight">Own the queue.</span>
      </h1>
      <p class="hero-sub">
        Real-time queue orchestration that keeps your customers happy,
        your staff efficient, and your business running at peak performance.
      </p>
      <div class="hero-actions">
        <a href="#access" class="btn btn-primary">
          Start managing
          <span class="btn-icon">→</span>
        </a>
        <a href="#features" class="btn btn-ghost">
          Explore features
        </a>
      </div>
    </div>
  </section>

  <!-- Stats Bar -->
  <div class="container stats-bar reveal">
    <div class="stats-inner">
      <div class="stat">
        <div class="stat-value" data-count="<?php echo (int)$queueCount; ?>">0</div>
        <div class="stat-label">In Queue</div>
      </div>
      <div class="stat">
        <div class="stat-value" data-count="<?php echo (int)$servedToday; ?>">0</div>
        <div class="stat-label">Served Today</div>
      </div>
      <div class="stat">
        <div class="stat-value" data-count="<?php echo (int)$branches; ?>">0</div>
        <div class="stat-label">Branches</div>
      </div>
      <div class="stat">
        <div class="stat-value" data-count="99" data-suffix="%">0%</div>
        <div class="stat-label">Satisfaction</div>
      </div>
    </div>
  </div>

  <!-- Ticker -->
  <div class="ticker-wrap" style="margin-top: 80px;">
    <div class="ticker">
      <div class="ticker-item"><span>✦</span> Real-Time Updates</div>
      <div class="ticker-item"><span>✦</span> Multi-Branch Support</div>
      <div class="ticker-item"><span>✦</span> Instant Tickets</div>
      <div class="ticker-item"><span>✦</span> Staff Management</div>
      <div class="ticker-item"><span>✦</span> Live Displays</div>
      <div class="ticker-item"><span>✦</span> Analytics Dashboard</div>
      <div class="ticker-item"><span>✦</span> Mobile Friendly</div>
      <div class="ticker-item"><span>✦</span> Zero Setup</div>
      <!-- Duplicate for seamless loop -->
      <div class="ticker-item"><span>✦</span> Real-Time Updates</div>
      <div class="ticker-item"><span>✦</span> Multi-Branch Support</div>
      <div class="ticker-item"><span>✦</span> Instant Tickets</div>
      <div class="ticker-item"><span>✦</span> Staff Management</div>
      <div class="ticker-item"><span>✦</span> Live Displays</div>
      <div class="ticker-item"><span>✦</span> Analytics Dashboard</div>
      <div class="ticker-item"><span>✦</span> Mobile Friendly</div>
      <div class="ticker-item"><span>✦</span> Zero Setup</div>
    </div>
  </div>

  <!-- Features Section -->
  <section class="section" id="features">
    <div class="container">
      <div class="section-header reveal">
        <div class="section-label">Features</div>
        <h2 class="section-title">Everything your<br>business needs</h2>
        <p class="section-desc">Powerful tools built for operational excellence — from ticket generation to real-time analytics.</p>
      </div>
      <div class="features-grid reveal-stagger">
        <div class="feature-card">
          <div class="feature-icon">⚡</div>
          <div class="feature-name">Instant Tickets</div>
          <div class="feature-desc">Customers get queue numbers immediately. No delays, no friction — just a clean, fast experience.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">📺</div>
          <div class="feature-name">Live Displays</div>
          <div class="feature-desc">Real-time display screens show current status, announcements, and next-in-line notifications.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🎯</div>
          <div class="feature-name">Staff Controls</div>
          <div class="feature-desc">One-click actions to call, skip, serve, or transfer — giving your team total control over flow.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🏢</div>
          <div class="feature-name">Multi-Branch</div>
          <div class="feature-desc">Manage every location from a single dashboard. Consistent operations across all your branches.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">📊</div>
          <div class="feature-name">Analytics</div>
          <div class="feature-desc">Track peak hours, average wait times, and service efficiency with data you can act on.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">📱</div>
          <div class="feature-name">Fully Responsive</div>
          <div class="feature-desc">Works flawlessly on desktop, tablet, and mobile. Your team can manage queues from anywhere.</div>
        </div>
      </div>
    </div>
  </section>

  <!-- How It Works -->
  <section class="section" id="how-it-works" style="background: var(--surface);">
    <div class="container">
      <div class="section-header reveal">
        <div class="section-label">How It Works</div>
        <h2 class="section-title">Three steps to<br>effortless queues</h2>
        <p class="section-desc">Get up and running in minutes — no complex setup, no training required.</p>
      </div>
      <div class="steps-grid reveal-stagger">
        <div class="step-card">
          <div class="step-number">01</div>
          <div class="step-title">Customer takes a ticket</div>
          <div class="step-desc">A simple tap generates a unique queue number. Customers know exactly where they stand.</div>
        </div>
        <div class="step-card">
          <div class="step-number">02</div>
          <div class="step-title">Staff manages the flow</div>
          <div class="step-desc">Your team calls the next customer, marks them served, or redirects — all from one panel.</div>
        </div>
        <div class="step-card">
          <div class="step-number">03</div>
          <div class="step-title">Display keeps everyone informed</div>
          <div class="step-desc">Live screens update in real time so customers always know when it's their turn.</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Access / Roles Section -->
  <section class="section" id="access">
    <div class="container">
      <div class="section-header reveal" style="text-align: center;">
        <div class="section-label">Get Started</div>
        <h2 class="section-title" style="margin-left: auto; margin-right: auto;">Choose your role</h2>
        <p class="section-desc" style="margin-left: auto; margin-right: auto;">Select your entry point and start managing queues in seconds.</p>
      </div>
      <div class="roles-grid reveal-stagger">
        <div class="role-card">
          <div class="role-icon">🎫</div>
          <div class="role-name">Customer</div>
          <div class="role-desc">Get a queue ticket instantly and track your position in real time.</div>
          <a href="customer.php" class="btn-role">Take a Ticket <span style="font-size:1.1rem">→</span></a>
        </div>
        <div class="role-card">
          <div class="role-icon">🖥️</div>
          <div class="role-name">Staff</div>
          <div class="role-desc">Manage queue flow, serve customers, and keep operations running smoothly.</div>
          <a href="staff.php" class="btn-role">Open Panel <span style="font-size:1.1rem">→</span></a>
        </div>
        <div class="role-card">
          <div class="role-icon">📡</div>
          <div class="role-name">Display</div>
          <div class="role-desc">Show live queue status on public-facing screens for waiting customers.</div>
          <a href="display.php" class="btn-role">Launch Display <span style="font-size:1.1rem">→</span></a>
        </div>
      </div>
    </div>
  </section>

  <!-- CTA Banner -->
  <div class="container reveal" style="padding-bottom: 120px;">
    <div class="cta-banner">
      <h2 class="cta-title">Ready to eliminate wait-time chaos?</h2>
      <p class="cta-desc">Deploy QMS in minutes and transform how your business handles customer flow.</p>
      <a href="customer.php" class="btn btn-primary" style="padding: 16px 40px; font-size: 1rem;">
        Start now — it's free
        <span class="btn-icon">→</span>
      </a>
    </div>
  </div>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-inner">
        <div class="footer-left">
          <div class="logo-mark" style="width:28px; height:28px; font-size:0.8rem; border-radius:7px;">Q</div>
          QMS
        </div>
        <div class="footer-copy">&copy; 2026 Queue Management System. Built for efficiency.</div>
      </div>
    </div>
  </footer>

  <script>
    /* ─── Navbar scroll ─── */
    const navbar = document.getElementById('navbar');
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 40);
    }, { passive: true });

    /* ─── Mobile nav toggle ─── */
    const navToggle = document.getElementById('navToggle');
    const navLinks = document.getElementById('navLinks');
    navToggle.addEventListener('click', () => {
      navToggle.classList.toggle('open');
      navLinks.classList.toggle('open');
    });

    /* ─── Smooth scroll for anchor links ─── */
    document.querySelectorAll('a[href^="#"]').forEach(link => {
      link.addEventListener('click', e => {
        const target = document.querySelector(link.getAttribute('href'));
        if (target) {
          e.preventDefault();
          target.scrollIntoView({ behavior: 'smooth', block: 'start' });
          // Close mobile nav if open
          navToggle.classList.remove('open');
          navLinks.classList.remove('open');
        }
      });
    });

    /* ─── Scroll reveal ─── */
    const revealEls = document.querySelectorAll('.reveal, .reveal-stagger');
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    revealEls.forEach(el => revealObserver.observe(el));

    /* ─── Animated counters ─── */
    const statValues = document.querySelectorAll('.stat-value[data-count]');
    let counted = false;
    const countObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting && !counted) {
          counted = true;
          statValues.forEach(el => {
            const target = parseInt(el.dataset.count);
            const suffix = el.dataset.suffix || '';
            const duration = 1800;
            const start = performance.now();
            const animate = (now) => {
              const elapsed = now - start;
              const progress = Math.min(elapsed / duration, 1);
              // ease-out cubic
              const ease = 1 - Math.pow(1 - progress, 3);
              const current = Math.floor(ease * target);
              el.textContent = current.toLocaleString() + suffix;
              if (progress < 1) requestAnimationFrame(animate);
            };
            requestAnimationFrame(animate);
          });
        }
      });
    }, { threshold: 0.3 });
    statValues.forEach(el => countObserver.observe(el));

    /* ─── Cursor glow (desktop only) ─── */
    if (window.matchMedia('(pointer: fine)').matches) {
      const glow = document.getElementById('cursorGlow');
      let mouseX = -500, mouseY = -500;
      let glowX = -500, glowY = -500;

      document.addEventListener('mousemove', e => {
        mouseX = e.clientX;
        mouseY = e.clientY;
      }, { passive: true });

      function animateGlow() {
        glowX += (mouseX - glowX) * 0.08;
        glowY += (mouseY - glowY) * 0.08;
        glow.style.left = glowX + 'px';
        glow.style.top = glowY + 'px';
        requestAnimationFrame(animateGlow);
      }
      animateGlow();
    } else {
      document.getElementById('cursorGlow').style.display = 'none';
    }

    /* ─── Magnetic hover on role cards ─── */
    if (window.matchMedia('(pointer: fine)').matches) {
      document.querySelectorAll('.role-card').forEach(card => {
        card.addEventListener('mousemove', e => {
          const rect = card.getBoundingClientRect();
          const x = e.clientX - rect.left - rect.width / 2;
          const y = e.clientY - rect.top - rect.height / 2;
          card.style.transform = `translateY(-6px) rotateX(${-y * 0.02}deg) rotateY(${x * 0.02}deg)`;
        });
        card.addEventListener('mouseleave', () => {
          card.style.transform = '';
        });
      });
    }
  </script>
</body>
</html>
