<?php
session_start();

// Vulnerable: No input sanitization
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Vulnerable: Direct file inclusion (LFI)
if (file_exists($page . '.php')) {
    include($page . '.php');
} else {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Quantum Core Technologies — Next-generation enterprise software solutions. AI-powered infrastructure, cloud-native architecture, and quantum-ready systems.">
  <meta name="keywords" content="enterprise software, AI, cloud-native, quantum computing, infrastructure">
  <title>Quantum Core Technologies — Enterprise Software Solutions</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="./css/style.css">
</head>
<body>
  <!-- Navigation -->
  <nav class="navbar" id="navbar">
    <div class="nav-container">
      <a href="index.php" class="nav-logo">
        <div class="logo-icon">
          <svg width="32" height="32" viewBox="0 0 32 32" fill="none">
            <rect width="32" height="32" rx="8" fill="url(#logo-gradient)"/>
            <path d="M10 16L14 12L18 16L14 20Z" fill="white" opacity="0.9"/>
            <path d="M14 12L22 12L18 16Z" fill="white" opacity="0.6"/>
            <path d="M14 20L22 20L18 16Z" fill="white" opacity="0.4"/>
            <defs>
              <linearGradient id="logo-gradient" x1="0" y1="0" x2="32" y2="32">
                <stop stop-color="#6366f1"/>
                <stop offset="1" stop-color="#8b5cf6"/>
              </linearGradient>
            </defs>
          </svg>
        </div>
        <span>Quantum Core</span>
      </a>
      <div class="nav-links" id="nav-links">
        <a href="#features" class="nav-link">Features</a>
        <a href="#solutions" class="nav-link">Solutions</a>
        <a href="#about" class="nav-link">About</a>
        <a href="#contact" class="nav-link">Contact</a>
        <?php if(isset($_SESSION['user_id'])): ?>
          <a href="dashboard.php" class="nav-link">Dashboard</a>
        <?php endif; ?>
      </div>
      <div class="nav-actions">
        <?php if(isset($_SESSION['user_id'])): ?>
          <span class="btn btn-ghost">Welcome, <?php echo $_SESSION['username']; ?></span>
          <a href="logout.php" class="btn btn-outline">Logout</a>
        <?php else: ?>
          <a href="login.php" class="btn btn-ghost">Login</a>
          <a href="register.php" class="btn btn-primary">Sign Up</a>
        <?php endif; ?>
      </div>
      <button class="nav-toggle" id="nav-toggle" aria-label="Toggle menu">
        <span></span>
        <span></span>
        <span></span>
      </button>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero" id="hero">
    <div class="hero-bg">
      <div class="hero-grid"></div>
      <div class="hero-glow"></div>
      <div class="hero-glow hero-glow-2"></div>
    </div>
    <div class="container hero-content">
      <div class="hero-badge reveal">
        <span class="badge-dot"></span>
        Now available — Quantum Core v4.0
      </div>
      <h1 class="hero-title reveal">
        Build the future with<br>
        <span class="gradient-text">Quantum-Ready</span> software
      </h1>
      <p class="hero-subtitle reveal">
        Next-generation enterprise infrastructure powered by AI. Deploy faster, scale effortlessly, 
        and stay ahead with our cloud-native platform designed for the quantum era.
      </p>
      <div class="hero-cta reveal">
        <a href="register.php" class="btn btn-primary btn-lg">
          Request Demo
          <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
            <path d="M3 8H13M13 8L9 4M13 8L9 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
        </a>
        <a href="#features" class="btn btn-outline btn-lg">
          Explore Platform
        </a>
      </div>
      <div class="hero-stats reveal">
        <div class="stat">
          <span class="stat-number">99.99%</span>
          <span class="stat-label">Uptime SLA</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat">
          <span class="stat-number">500+</span>
          <span class="stat-label">Enterprise Clients</span>
        </div>
        <div class="stat-divider"></div>
        <div class="stat">
          <span class="stat-number">50ms</span>
          <span class="stat-label">Avg Response</span>
        </div>
      </div>
    </div>
    <div class="hero-visual reveal">
      <div class="code-window">
        <div class="code-header">
          <div class="code-dots">
            <span class="dot red"></span>
            <span class="dot yellow"></span>
            <span class="dot green"></span>
          </div>
          <span class="code-title">quantum-deploy.sh</span>
        </div>
        <div class="code-body">
          <pre><code><span class="code-comment"># Deploy to Quantum Core Cloud</span>
<span class="code-keyword">$</span> quantum deploy --env production
<span class="code-success">✓ Infrastructure provisioned</span>
<span class="code-success">✓ Services deployed (3/3)</span>
<span class="code-success">✓ Health checks passed</span>
<span class="code-success">✓ SSL certificates active</span>
<span class="code-info">→ Live at quantum-app.core.tech</span>

<span class="code-comment"># Real-time metrics</span>
<span class="code-keyword">$</span> quantum status
<span class="code-muted">CPU: ████████░░ 78%</span>
<span class="code-muted">MEM: ██████░░░░ 56%</span>
<span class="code-muted">NET: ███░░░░░░░ 24%</span></code></pre>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="features" id="features">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-label">Platform</span>
        <h2 class="section-title">Everything you need to<br><span class="gradient-text">ship at scale</span></h2>
        <p class="section-desc">Our platform handles the complexity so your team can focus on building products that matter.</p>
      </div>
      <div class="features-grid">
        <div class="feature-card reveal" id="feature-ai">
          <div class="feature-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M2 17L12 22L22 17" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M2 12L12 17L22 12" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="feature-title">AI-Powered Infrastructure</h3>
          <p class="feature-desc">Intelligent auto-scaling, predictive maintenance, and anomaly detection built into every layer of your stack.</p>
        </div>
        <div class="feature-card reveal" id="feature-cloud">
          <div class="feature-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M18 10H16.74C16.3659 8.55181 15.5928 7.23586 14.5086 6.2044C13.4245 5.17293 12.0727 4.46599 10.6069 4.16428C9.14112 3.86256 7.62022 3.97804 6.21427 4.49759C4.80832 5.01714 3.57394 5.92024 2.64617 7.10462C1.71839 8.28901 1.13364 9.70618 0.957278 11.1983C0.780914 12.6904 1.01991 14.2013 1.6479 15.5635C2.2759 16.9258 3.26888 18.0869 4.51759 18.9161C5.76631 19.7453 7.22249 20.2105 8.72 20.26" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M22 13C22 14.3261 21.4732 15.5979 20.5355 16.5355C19.5979 17.4732 18.3261 18 17 18H16" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M16 13L12 17L16 21" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="feature-title">Cloud-Native Architecture</h3>
          <p class="feature-desc">Deploy globally with multi-region support. Kubernetes-native with zero-downtime deployments and instant rollbacks.</p>
        </div>
        <div class="feature-card reveal" id="feature-security">
          <div class="feature-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M12 22S20 18 20 12V5L12 2L4 5V12C4 18 12 22 12 22Z" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M9 12L11 14L15 10" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="feature-title">Enterprise Security</h3>
          <p class="feature-desc">SOC 2 Type II compliant. End-to-end encryption, SSO, RBAC, and comprehensive audit logging out of the box.</p>
        </div>
        <div class="feature-card reveal" id="feature-analytics">
          <div class="feature-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M18 20V10" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M12 20V4" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M6 20V14" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </div>
          <h3 class="feature-title">Real-Time Analytics</h3>
          <p class="feature-desc">Deep observability with custom dashboards, distributed tracing, and AI-driven insights across your entire infrastructure.</p>
        </div>
        <div class="feature-card reveal" id="feature-api">
          <div class="feature-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <path d="M16 18L22 12L16 6" stroke-linecap="round" stroke-linejoin="round"/>
              <path d="M8 6L2 12L8 18" stroke-linecap="round" stroke-linejoin="round"/>
              <line x1="14" y1="4" x2="10" y2="20" stroke-linecap="round"/>
            </svg>
          </div>
          <h3 class="feature-title">Developer-First API</h3>
          <p class="feature-desc">RESTful and GraphQL APIs with comprehensive SDKs. Webhooks, CLI tools, and IDE plugins for seamless integration.</p>
        </div>
        <div class="feature-card reveal" id="feature-quantum">
          <div class="feature-icon">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
              <circle cx="12" cy="12" r="3"/>
              <circle cx="12" cy="12" r="8" stroke-dasharray="4 2"/>
              <circle cx="12" cy="4" r="1.5" fill="currentColor"/>
              <circle cx="4" cy="16" r="1.5" fill="currentColor"/>
              <circle cx="20" cy="16" r="1.5" fill="currentColor"/>
            </svg>
          </div>
          <h3 class="feature-title">Quantum Ready</h3>
          <p class="feature-desc">Future-proof your infrastructure with quantum-resistant encryption and hybrid classical-quantum computing workflows.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Solutions Section -->
  <section class="solutions" id="solutions">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-label">Solutions</span>
        <h2 class="section-title">Trusted by teams building<br><span class="gradient-text">the next big thing</span></h2>
      </div>
      <div class="solutions-grid">
        <div class="solution-card solution-card-large reveal" id="solution-fintech">
          <div class="solution-content">
            <span class="solution-tag">Fintech</span>
            <h3>Financial Infrastructure</h3>
            <p>Low-latency trading systems, regulatory compliance automation, and real-time fraud detection at scale.</p>
            <ul class="solution-features">
              <li>Sub-millisecond transaction processing</li>
              <li>PCI DSS & SOX compliance built-in</li>
              <li>AI-powered fraud prevention</li>
            </ul>
          </div>
          <div class="solution-visual">
            <div class="metric-card">
              <span class="metric-value">0.3ms</span>
              <span class="metric-label">Transaction Latency</span>
              <div class="metric-trend positive">↑ 99.7% improvement</div>
            </div>
          </div>
        </div>
        <div class="solution-card reveal" id="solution-health">
          <span class="solution-tag">Healthcare</span>
          <h3>Health Data Platform</h3>
          <p>HIPAA-compliant data processing with end-to-end encryption and real-time patient analytics.</p>
        </div>
        <div class="solution-card reveal" id="solution-saas">
          <span class="solution-tag">SaaS</span>
          <h3>Multi-Tenant Platform</h3>
          <p>Tenant isolation, usage-based billing, and global edge caching for enterprise SaaS applications.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- About / Trust Section -->
  <section class="trust" id="about">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-label">About</span>
        <h2 class="section-title">Why teams choose<br><span class="gradient-text">Quantum Core</span></h2>
      </div>
      <div class="trust-grid">
        <div class="trust-card reveal">
          <div class="trust-number">10B+</div>
          <p>API requests processed monthly across our global infrastructure</p>
        </div>
        <div class="trust-card reveal">
          <div class="trust-number">142</div>
          <p>Countries served with edge nodes for ultra-low latency worldwide</p>
        </div>
        <div class="trust-card reveal">
          <div class="trust-number">24/7</div>
          <p>Dedicated support engineering with 15-minute response SLA</p>
        </div>
        <div class="trust-card reveal">
          <div class="trust-number">&lt;1%</div>
          <p>Annual customer churn rate across our enterprise client base</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Newsletter Section -->
  <section class="newsletter" id="newsletter">
    <div class="container">
      <div class="newsletter-card reveal">
        <div class="newsletter-content">
          <h2>Stay ahead of the curve</h2>
          <p>Get the latest updates on quantum computing, AI infrastructure, and platform releases delivered to your inbox.</p>
        </div>
        <form class="newsletter-form" id="newsletter-form">
          <div class="input-group">
            <input type="email" id="subscribe-email" placeholder="Enter your email" required autocomplete="email">
            <button type="submit" class="btn btn-primary">
              Subscribe
              <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                <path d="M3 8H13M13 8L9 4M13 8L9 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
          </div>
          <div class="form-message" id="subscribe-message"></div>
          <p class="form-note">No spam. Unsubscribe anytime.</p>
        </form>
      </div>
    </div>
  </section>

  <!-- Contact Section -->
  <section class="contact" id="contact">
    <div class="container">
      <div class="section-header reveal">
        <span class="section-label">Contact</span>
        <h2 class="section-title">Let's build something<br><span class="gradient-text">extraordinary</span></h2>
        <p class="section-desc">Tell us about your project and our team will get back to you within 24 hours.</p>
      </div>
      <div class="contact-grid">
        <form class="contact-form reveal" id="contact-form">
          <div class="form-row">
            <div class="form-group">
              <label for="contact-name">Full Name</label>
              <input type="text" id="contact-name" name="name" placeholder="John Doe" required>
            </div>
            <div class="form-group">
              <label for="contact-email">Work Email</label>
              <input type="email" id="contact-email" name="email" placeholder="john@company.com" required>
            </div>
          </div>
          <div class="form-group">
            <label for="contact-company">Company</label>
            <input type="text" id="contact-company" name="company" placeholder="Your company name">
          </div>
          <div class="form-group">
            <label for="contact-message">Message</label>
            <textarea id="contact-message" name="message" rows="5" placeholder="Tell us about your project..." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary btn-lg btn-full">
            Send Message
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
              <path d="M14 2L7 9" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
              <path d="M14 2L9.5 14L7 9L2 6.5L14 2Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
          <div class="form-message" id="contact-message-status"></div>
        </form>
        <div class="contact-info reveal">
          <div class="info-card">
            <h4>Headquarters</h4>
            <p>1 Quantum Plaza<br>San Francisco, CA 94105</p>
          </div>
          <div class="info-card">
            <h4>Email</h4>
            <p>hello@quantumcore.tech<br>sales@quantumcore.tech</p>
          </div>
          <div class="info-card">
            <h4>Engineering Hub</h4>
            <p>200 Innovation Drive<br>Austin, TX 78701</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-grid">
        <div class="footer-brand">
          <a href="index.php" class="nav-logo">
            <div class="logo-icon">
              <svg width="28" height="28" viewBox="0 0 32 32" fill="none">
                <rect width="32" height="32" rx="8" fill="url(#logo-gradient-footer)"/>
                <path d="M10 16L14 12L18 16L14 20Z" fill="white" opacity="0.9"/>
                <path d="M14 12L22 12L18 16Z" fill="white" opacity="0.6"/>
                <path d="M14 20L22 20L18 16Z" fill="white" opacity="0.4"/>
                <defs>
                  <linearGradient id="logo-gradient-footer" x1="0" y1="0" x2="32" y2="32">
                    <stop stop-color="#6366f1"/>
                    <stop offset="1" stop-color="#8b5cf6"/>
                  </linearGradient>
                </defs>
              </svg>
            </div>
            <span>Quantum Core</span>
          </a>
          <p>Building the infrastructure for tomorrow's quantum-powered enterprises.</p>
        </div>
        <div class="footer-links">
          <h4>Product</h4>
          <a href="#features">Features</a>
          <a href="#">Pricing</a>
          <a href="#">Documentation</a>
          <a href="#">Changelog</a>
        </div>
        <div class="footer-links">
          <h4>Company</h4>
          <a href="#about">About</a>
          <a href="#">Careers</a>
          <a href="#">Blog</a>
          <a href="#contact">Contact</a>
        </div>
        <div class="footer-links">
          <h4>Legal</h4>
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Service</a>
          <a href="#">Security</a>
          <a href="#">Compliance</a>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; 2026 Quantum Core Technologies. All rights reserved.</p>
        <div class="footer-social">
          <a href="#" aria-label="GitHub">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 0C5.374 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg>
          </a>
          <a href="#" aria-label="Twitter">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
          </a>
          <a href="#" aria-label="LinkedIn">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
          </a>
        </div>
      </div>
    </div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>
<?php
}
?>
