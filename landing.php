<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LegalLens — Know What You're Signing</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Inter:wght@400;500&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    :root{
      --navy:#0f172a;
      --navy2:#1e293b;
      --amber:#f59e0b;
      --amber2:#fbbf24;
      --text:#0f172a;
      --muted:#64748b;
      --border:#e2e8f0;
      --surface:#f8fafc;
      --white:#ffffff;
    }
    body{font-family:'Inter',sans-serif;background:var(--white);color:var(--text)}

    /* NAV */
    .nav{
      position:fixed;top:0;left:0;right:0;z-index:100;
      background:rgba(15,23,42,.95);
      backdrop-filter:blur(12px);
      height:60px;
      display:flex;align-items:center;justify-content:space-between;
      padding:0 2rem;
      border-bottom:1px solid rgba(255,255,255,.08);
    }
    .nav-brand{
      font-family:'Sora',sans-serif;font-weight:700;
      font-size:1.1rem;color:#fff;
      display:flex;align-items:center;gap:.5rem;
      text-decoration:none;
    }
    .nav-brand span{color:var(--amber)}
    .nav-links{display:flex;align-items:center;gap:1.5rem}
    .nav-links a{font-size:.82rem;color:#94a3b8;text-decoration:none;transition:color .2s}
    .nav-links a:hover{color:#fff}
    .nav-cta{
      background:var(--amber);color:var(--navy);
      padding:.35rem .9rem;border-radius:7px;
      font-weight:700;font-size:.82rem;
      text-decoration:none;
    }
    .nav-cta:hover{background:var(--amber2);color:var(--navy)}

    /* HERO */
    .hero{
      background:var(--navy);
      min-height:100vh;
      display:flex;align-items:center;justify-content:center;
      text-align:center;
      padding:6rem 1.5rem 4rem;
      position:relative;
      overflow:hidden;
    }
    .hero::before{
      content:'';
      position:absolute;inset:0;
      background:radial-gradient(ellipse at 50% 0%,rgba(245,158,11,.15) 0%,transparent 60%);
    }
    .hero-content{position:relative;max-width:760px}
    .hero-badge{
      display:inline-block;
      background:rgba(245,158,11,.15);
      color:var(--amber);
      border:1px solid rgba(245,158,11,.3);
      border-radius:20px;
      padding:.3rem .9rem;
      font-size:.75rem;
      font-weight:600;
      letter-spacing:.06em;
      text-transform:uppercase;
      margin-bottom:1.5rem;
    }
    .hero h1{
      font-family:'Sora',sans-serif;
      font-size:clamp(2.2rem,5vw,3.8rem);
      font-weight:800;
      color:#fff;
      line-height:1.15;
      margin-bottom:1.25rem;
    }
    .hero h1 em{color:var(--amber);font-style:normal}
    .hero p{
      font-size:1.05rem;color:#94a3b8;
      max-width:540px;margin:0 auto 2rem;
      line-height:1.7;
    }
    .hero-btns{display:flex;gap:1rem;justify-content:center;flex-wrap:wrap}
    .btn-primary-hero{
      background:var(--amber);color:var(--navy);
      padding:.8rem 2rem;border-radius:10px;
      font-family:'Sora',sans-serif;font-weight:700;
      font-size:.95rem;text-decoration:none;
      transition:all .2s;display:inline-block;
    }
    .btn-primary-hero:hover{background:var(--amber2);transform:translateY(-1px)}
    .btn-secondary-hero{
      background:rgba(255,255,255,.08);color:#fff;
      padding:.8rem 2rem;border-radius:10px;
      font-family:'Sora',sans-serif;font-weight:600;
      font-size:.95rem;text-decoration:none;
      border:1px solid rgba(255,255,255,.15);
      transition:all .2s;display:inline-block;
    }
    .btn-secondary-hero:hover{background:rgba(255,255,255,.15);color:#fff}

    /* STATS BAR */
    .stats-bar{
      background:var(--navy2);
      border-top:1px solid rgba(255,255,255,.06);
      border-bottom:1px solid rgba(255,255,255,.06);
      padding:1.25rem 2rem;
      display:flex;align-items:center;justify-content:center;
      gap:3rem;flex-wrap:wrap;
    }
    .stat-item{text-align:center}
    .stat-num{
      font-family:'Sora',sans-serif;font-weight:700;
      font-size:1.6rem;color:var(--amber);
    }
    .stat-label{font-size:.72rem;color:#64748b;text-transform:uppercase;letter-spacing:.06em}

    /* HOW IT WORKS */
    .section{padding:5rem 1.5rem;max-width:1100px;margin:0 auto}
    .section-badge{
      display:inline-block;
      background:rgba(245,158,11,.1);color:var(--amber);
      border-radius:20px;padding:.25rem .8rem;
      font-size:.72rem;font-weight:600;
      letter-spacing:.08em;text-transform:uppercase;
      margin-bottom:1rem;
    }
    .section-title{
      font-family:'Sora',sans-serif;font-size:clamp(1.6rem,3vw,2.2rem);
      font-weight:700;color:var(--navy);margin-bottom:.75rem;
    }
    .section-sub{font-size:.95rem;color:var(--muted);max-width:500px;line-height:1.7}

    .steps{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:1.5rem;margin-top:3rem}
    .step-card{
      background:var(--surface);border:1px solid var(--border);
      border-radius:14px;padding:1.5rem;
      position:relative;
    }
    .step-num{
      width:36px;height:36px;
      background:var(--navy);color:var(--amber);
      border-radius:10px;
      display:flex;align-items:center;justify-content:center;
      font-family:'Sora',sans-serif;font-weight:700;font-size:.9rem;
      margin-bottom:1rem;
    }
    .step-title{font-family:'Sora',sans-serif;font-weight:600;font-size:.95rem;color:var(--navy);margin-bottom:.4rem}
    .step-desc{font-size:.8rem;color:var(--muted);line-height:1.6}

    /* FEATURES */
    .features-bg{background:var(--surface);padding:5rem 1.5rem}
    .features-inner{max-width:1100px;margin:0 auto}
    .features-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:1.25rem;margin-top:3rem}
    .feature-card{
      background:#fff;border:1px solid var(--border);
      border-radius:14px;padding:1.4rem;
      transition:box-shadow .2s,transform .2s;
    }
    .feature-card:hover{box-shadow:0 8px 30px rgba(0,0,0,.08);transform:translateY(-2px)}
    .feature-icon{
      font-size:1.5rem;margin-bottom:.75rem;
      width:44px;height:44px;
      background:rgba(245,158,11,.1);
      border-radius:10px;
      display:flex;align-items:center;justify-content:center;
    }
    .feature-title{font-family:'Sora',sans-serif;font-weight:600;font-size:.9rem;color:var(--navy);margin-bottom:.3rem}
    .feature-desc{font-size:.78rem;color:var(--muted);line-height:1.6}

    /* CLAUSE TYPES */
    .clauses-section{padding:5rem 1.5rem;max-width:1100px;margin:0 auto}
    .clauses-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:.75rem;margin-top:2rem}
    .clause-pill{
      background:#fff;border:1px solid var(--border);
      border-radius:10px;padding:.75rem 1rem;
      display:flex;align-items:center;gap:.6rem;
      font-size:.8rem;font-weight:500;color:var(--navy);
    }
    .clause-dot{width:8px;height:8px;border-radius:50%;flex-shrink:0}
    .clause-dot.red{background:#ef4444}
    .clause-dot.amber{background:#f97316}
    .clause-dot.green{background:#22c55e}

    /* CTA */
    .cta-section{
      background:var(--navy);
      padding:5rem 1.5rem;
      text-align:center;
    }
    .cta-section h2{
      font-family:'Sora',sans-serif;font-size:clamp(1.8rem,3vw,2.4rem);
      font-weight:700;color:#fff;margin-bottom:1rem;
    }
    .cta-section h2 em{color:var(--amber);font-style:normal}
    .cta-section p{font-size:.95rem;color:#94a3b8;margin-bottom:2rem;max-width:460px;margin-left:auto;margin-right:auto}

    /* FOOTER */
    .footer{
      background:var(--navy2);
      border-top:1px solid rgba(255,255,255,.06);
      padding:2rem;
      display:flex;align-items:center;justify-content:space-between;
      flex-wrap:wrap;gap:1rem;
    }
    .footer-brand{font-family:'Sora',sans-serif;font-weight:700;color:#fff;font-size:.9rem}
    .footer-brand span{color:var(--amber)}
    .footer-links{display:flex;gap:1.5rem}
    .footer-links a{font-size:.75rem;color:#64748b;text-decoration:none}
    .footer-links a:hover{color:#94a3b8}
    .footer-copy{font-size:.72rem;color:#475569;width:100%;text-align:center;margin-top:.5rem}

    /* DISCLAIMER */
    .disclaimer{
      background:rgba(245,158,11,.08);
      border:1px solid rgba(245,158,11,.2);
      border-radius:10px;
      padding:.75rem 1rem;
      font-size:.75rem;color:#92400e;
      max-width:600px;margin:1.5rem auto 0;
      text-align:center;
    }

    @media(max-width:600px){
      .stats-bar{gap:1.5rem}
      .nav-links .hide-mobile{display:none}
      .footer{flex-direction:column;text-align:center}
      .footer-links{justify-content:center}
    }
  </style>
</head>
<body>

  <!-- NAVBAR -->
  <nav class="nav">
    <a href="landing.php" class="nav-brand">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2.5">
        <path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>
      </svg>
      Legal<span>Lens</span>
    </a>
    <div class="nav-links">
      <a href="#how-it-works" class="hide-mobile">How It Works</a>
      <a href="#features" class="hide-mobile">Features</a>
      <a href="#clauses" class="hide-mobile">Clauses</a>
      <a href="auth/login.php">Sign In</a>
      <a href="index.php" class="nav-cta">Try Free →</a>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-content">
      <div class="hero-badge">⚖️ Free Legal Document Analyser</div>
      <h1>Stop signing contracts<br>you don't <em>understand</em></h1>
      <p>LegalLens scans any legal document and flags risky clauses in plain English — instantly. No lawyer needed for a first read.</p>
      <div class="hero-btns">
        <a href="index.php" class="btn-primary-hero">Analyse a Document Free →</a>
        <a href="#how-it-works" class="btn-secondary-hero">See How It Works</a>
      </div>
      <div class="disclaimer">
        ⚠️ LegalLens is an educational tool — not a substitute for legal advice. Always consult a qualified lawyer before signing.
      </div>
    </div>
  </section>

  <!-- STATS BAR -->
  <div class="stats-bar">
    <div class="stat-item">
      <div class="stat-num">30+</div>
      <div class="stat-label">Clause Types Detected</div>
    </div>
    <div class="stat-item">
      <div class="stat-num">PDF</div>
      <div class="stat-label">DOCX · TXT · Paste</div>
    </div>
    <div class="stat-item">
      <div class="stat-num">0–100</div>
      <div class="stat-label">Risk Score System</div>
    </div>
    <div class="stat-item">
      <div class="stat-num">Free</div>
      <div class="stat-label">No Account Needed</div>
    </div>
  </div>

  <!-- HOW IT WORKS -->
  <div id="how-it-works">
    <div class="section">
      <div class="section-badge">How It Works</div>
      <div class="section-title">Three steps to understand<br>any legal document</div>
      <div class="section-sub">No legal background needed. LegalLens does the heavy lifting.</div>
      <div class="steps">
        <div class="step-card">
          <div class="step-num">1</div>
          <div class="step-title">Paste or Upload</div>
          <div class="step-desc">Paste your legal text directly or upload a PDF, Word document, or TXT file — up to 5MB.</div>
        </div>
        <div class="step-card">
          <div class="step-num">2</div>
          <div class="step-title">Instant Analysis</div>
          <div class="step-desc">Our rule engine scans every sentence against 30+ legal risk patterns and scores each one.</div>
        </div>
        <div class="step-card">
          <div class="step-num">3</div>
          <div class="step-title">Understand the Risks</div>
          <div class="step-desc">See flagged clauses highlighted in the document with plain English explanations of what each one means.</div>
        </div>
        <div class="step-card">
          <div class="step-num">4</div>
          <div class="step-title">Share the Report</div>
          <div class="step-desc">Copy the report, print it, or share a unique link with your lawyer, family, or employer.</div>
        </div>
      </div>
    </div>
  </div>

  <!-- FEATURES -->
  <div id="features" class="features-bg">
    <div class="features-inner">
      <div class="section-badge">Features</div>
      <div class="section-title">Everything you need for<br>a confident first read</div>
      <div class="section-sub">Built for students, freelancers, and anyone who signs contracts without a legal team.</div>
      <div class="features-grid">
        <div class="feature-card">
          <div class="feature-icon">🔍</div>
          <div class="feature-title">Smart Clause Detection</div>
          <div class="feature-desc">Rule-based engine built in PHP matches 30+ legal risk patterns across employment, rental, NDA, and ToS documents.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🎨</div>
          <div class="feature-title">Highlighted Document View</div>
          <div class="feature-desc">Risky sentences are colour-coded inline in your document — red for high risk, amber for medium, green for low.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">📊</div>
          <div class="feature-title">0–100 Risk Score</div>
          <div class="feature-desc">Every document gets an overall risk score with a breakdown of High, Medium, and Low risk clause counts.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">📁</div>
          <div class="feature-title">File Upload</div>
          <div class="feature-desc">Upload PDF, Word (.docx), or TXT files directly. Text is extracted automatically — no copy-pasting needed.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🔗</div>
          <div class="feature-title">Shareable Reports</div>
          <div class="feature-desc">Every scan gets a unique URL you can share with your lawyer, family, or employer for a second opinion.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🌙</div>
          <div class="feature-title">Dark Mode</div>
          <div class="feature-desc">Full dark mode support for comfortable reading at any time of day.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">👤</div>
          <div class="feature-title">Scan History</div>
          <div class="feature-desc">Create a free account to save all your past scans and access them anytime from any device.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🌐</div>
          <div class="feature-title">REST API</div>
          <div class="feature-desc">Developer-friendly API with rate limiting so other applications can integrate LegalLens clause detection.</div>
        </div>
        <div class="feature-card">
          <div class="feature-icon">🖨️</div>
          <div class="feature-title">Print & Export</div>
          <div class="feature-desc">Print your report or copy it as plain text to share over email or WhatsApp.</div>
        </div>
      </div>
    </div>
  </div>

  <!-- CLAUSE TYPES -->
  <div id="clauses">
    <div class="clauses-section">
      <div class="section-badge">Detection Coverage</div>
      <div class="section-title">30+ clause types detected</div>
      <div class="section-sub">From auto-renewal traps to class action waivers — LegalLens covers the most common risky patterns.</div>
      <div class="clauses-grid">
        <div class="clause-pill"><span class="clause-dot red"></span>Auto Renewal</div>
        <div class="clause-pill"><span class="clause-dot red"></span>Liability Waiver</div>
        <div class="clause-pill"><span class="clause-dot red"></span>Non-Compete</div>
        <div class="clause-pill"><span class="clause-dot red"></span>Class Action Waiver</div>
        <div class="clause-pill"><span class="clause-dot red"></span>No Refund Policy</div>
        <div class="clause-pill"><span class="clause-dot red"></span>Waiver of Claims</div>
        <div class="clause-pill"><span class="clause-dot red"></span>Price Change</div>
        <div class="clause-pill"><span class="clause-dot red"></span>Automatic Deduction</div>
        <div class="clause-pill"><span class="clause-dot red"></span>Early Termination Fee</div>
        <div class="clause-pill"><span class="clause-dot red"></span>Content Ownership</div>
        <div class="clause-pill"><span class="clause-dot red"></span>Surveillance</div>
        <div class="clause-pill"><span class="clause-dot red"></span>Unilateral Termination</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Arbitration Clause</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Unilateral Changes</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Data Sharing</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Intellectual Property</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Indemnification</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Termination Without Cause</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Confidentiality</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Exclusivity</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Assignment of Contract</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Right to Suspend</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Unlimited License</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Penalty Clause</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Trial Period Terms</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Governing Jurisdiction</div>
        <div class="clause-pill"><span class="clause-dot amber"></span>Limitation of Liability Cap</div>
        <div class="clause-pill"><span class="clause-dot green"></span>Governing Law</div>
        <div class="clause-pill"><span class="clause-dot green"></span>Force Majeure</div>
        <div class="clause-pill"><span class="clause-dot green"></span>Background Check</div>
      </div>
    </div>
  </div>

  <!-- CTA -->
  <div class="cta-section">
    <h2>Ready to read your contract<br><em>the smart way?</em></h2>
    <p>Free to use. No account required for your first scan. Takes less than 30 seconds.</p>
    <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap">
      <a href="index.php" class="btn-primary-hero">Analyse a Document →</a>
      <a href="auth/register.php" class="btn-secondary-hero">Create Free Account</a>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-brand">⚖️ Legal<span>Lens</span></div>
    <div class="footer-links">
      <a href="index.php">App</a>
      <a href="auth/login.php">Sign In</a>
      <a href="auth/register.php">Register</a>
      <a href="admin/">Admin</a>
    </div>
    <div class="footer-copy">
      Built by ADITI · 2025–26 ·
      Educational tool only — not legal advice
    </div>
  </footer>

</body>
</html>