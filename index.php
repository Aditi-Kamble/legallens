<?php
session_start();
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}
$token    = $_SESSION['token'];
$userName = $_SESSION['user_name'] ?? null;
?>
<!DOCTYPE html>
<html lang="en" ng-app="clauseApp">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>LegalLens — Legal Clause Simplifier</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
</head>
<body ng-controller="ClauseController" ng-class="{'dark': darkMode}">

  <!-- NAVBAR -->
  <nav class="navbar d-flex align-items-center justify-content-between px-4" style="height:56px">
    <a href="landing.php" class="navbar-brand mb-0" style="text-decoration:none">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#f59e0b" stroke-width="2.5" style="margin-right:6px;vertical-align:middle">
        <path d="M12 2L2 7l10 5 10-5-10-5z"/><path d="M2 17l10 5 10-5"/><path d="M2 12l10 5 10-5"/>
      </svg>
      Legal<span class="accent">Lens</span>
    <</a>
    <div class="d-flex align-items-center gap-3">
      <span class="nav-tag d-none d-md-block">Legal Clause Simplifier</span>
      <?php if (isset($_SESSION['user_id'])): ?>
        <span style="font-size:.78rem;color:#94a3b8">
          👤 <?= htmlspecialchars($_SESSION['user_name']) ?>
        </span>
        <a href="auth/logout.php" style="font-size:.75rem;color:#94a3b8;text-decoration:none">Sign Out</a>
      <?php else: ?>
        <a href="auth/login.php" style="font-size:.75rem;color:#94a3b8;text-decoration:none">Sign In</a>
        <a href="auth/register.php" style="font-size:.75rem;background:var(--amber);color:var(--navy);padding:.25rem .75rem;border-radius:6px;text-decoration:none;font-weight:600">Register</a>
      <?php endif; ?>
      <button class="dark-toggle" ng-click="toggleDark()">
        {{ darkMode ? '☀️ Light' : '🌙 Dark' }}
      </button>
    </div>
  </nav>

  <!-- HERO -->
  <div class="hero-strip">
    <h1>Know what you're <em>actually</em> signing</h1>
    <p>Paste any contract or agreement. LegalLens flags risky clauses and explains them in plain language — instantly.</p>
  </div>

  <!-- MAIN GRID -->
  <div class="main-grid">

    <!-- LEFT: Input Panel -->
    <div class="left-panel">
      <div class="card">
        <div class="card-header">
          <div class="card-header-title">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
            Your document
          </div>
          <select class="doc-select" ng-model="docType">
            <option value="unknown">Document type</option>
            <option value="rental">Rental Agreement</option>
            <option value="employment">Employment Contract</option>
            <option value="tos">Terms of Service</option>
            <option value="nda">NDA</option>
            <option value="freelance">Freelance Contract</option>
          </select>
        </div>
        <div class="card-body">

          <!-- Input mode tabs -->
          <div class="view-toggle mb-3">
            <button class="view-btn" ng-class="{active: inputMode==='paste'}" ng-click="inputMode='paste'">
              📋 Paste Text
            </button>
            <button class="view-btn" ng-class="{active: inputMode==='file'}" ng-click="inputMode='file'">
              📁 Upload File
            </button>
          </div>

          <!-- PASTE MODE -->
          <div ng-if="inputMode==='paste'">
            <div class="view-toggle mb-2" ng-if="result">
              <button class="view-btn" ng-class="{active: viewMode==='raw'}" ng-click="viewMode='raw'">Raw Text</button>
              <button class="view-btn" ng-class="{active: viewMode==='highlight'}" ng-click="viewMode='highlight'">Highlighted</button>
            </div>
            <textarea
              class="input-area"
              ng-if="!result || viewMode==='raw'"
              placeholder="Paste your legal text here — rental agreement, employment contract, terms of service, NDA..."
              ng-model="inputText"
              ng-paste="handlePaste($event)"
              ng-keyup="inputText=$event.target.value">
            </textarea>
            <div class="hl-viewer"
                 ng-if="result && viewMode==='highlight'"
                 ng-bind-html="highlighted">
            </div>
          </div>

          <!-- FILE UPLOAD MODE -->
          <div ng-if="inputMode==='file'">
            <div class="upload-box" id="upload-box">
              <div id="upload-placeholder">
                <div style="font-size:2rem;margin-bottom:.5rem">📄</div>
                <div style="font-family:'Sora',sans-serif;font-weight:600;font-size:.9rem;color:var(--navy);margin-bottom:.3rem">
                  Drop file here or click to browse
                </div>
                <div style="font-size:.75rem;color:var(--muted)">
                  Supports PDF, DOCX, DOC, TXT — Max 5MB
                </div>
              </div>
              <div id="upload-preview" style="display:none">
                <div id="upload-icon" style="font-size:2rem;margin-bottom:.5rem">📄</div>
                <div id="upload-name" style="font-family:'Sora',sans-serif;font-weight:600;font-size:.9rem;color:var(--navy)"></div>
                <div id="upload-size" style="font-size:.75rem;color:var(--muted);margin-top:.3rem"></div>
                <div id="upload-status" style="font-size:.72rem;color:#22c55e;margin-top:.3rem"></div>
              </div>
            </div>
            <input type="file" id="file-input" accept=".pdf,.docx,.doc,.txt" style="display:none">
            <div id="upload-error-box" style="display:none" class="upload-error"></div>
            <div style="font-size:.75rem;color:var(--muted);margin-top:.6rem;text-align:center">
              For image files (JPG, PNG) — use Paste Text mode instead
            </div>
          </div>

          <!-- BUTTONS -->
          <div class="d-flex gap-2 mt-3">
            <button class="btn-analyse" ng-click="analyse()" ng-disabled="loading">
              <span class="btn-dot" ng-if="!loading"></span>
              <span ng-if="!loading">Analyse Document</span>
              <span ng-if="loading">Analysing...</span>
            </button>
            <button class="btn-clear-custom" ng-click="clearAll()">Clear</button>
          </div>

          <div class="word-count" ng-if="inputText">
            {{ inputText.trim().split(/\s+/).length }} words
          </div>
        </div>
      </div>
    </div>

    <!-- RIGHT: Results Panel -->
    <div>

      <!-- Score Panel -->
      <div class="score-panel" ng-if="result">
        <div class="score-top">
          <div>
            <div class="score-eyebrow">Risk Score</div>
            <div class="score-number">
              {{ result.overall_score }}<span class="score-denom">/100</span>
            </div>
            <div class="score-badge-custom" ng-class="scoreClass()">
              {{ result.risk_level }}
            </div>
          </div>
          <div class="score-right">
            <div class="score-stat">
              <strong>{{ result.total_flags }}</strong> clauses flagged
            </div>
            <div class="score-stat">
              <strong>{{ result.sentence_count }}</strong> sentences scanned
            </div>
            <a href="#" class="copy-link" ng-click="copyReport($event)">📋 Copy</a>
            &nbsp;
            <a href="#" class="copy-link" ng-click="printReport()">🖨️ Print</a>
            &nbsp;
            <a class="copy-link" ng-href="{{ result.share_url }}" target="_blank" ng-if="result.share_url">🔗 Share</a>
          </div>
        </div>
        <!-- Progress Bar -->
        <div class="score-bar-wrap">
          <div class="score-bar" id="score-bar" ng-class="scoreClass()"></div>
        </div>
      </div>

      <!-- Severity Summary -->
      <div class="severity-row" ng-if="result && result.total_flags > 0">
        <div class="sev-pill sev-high">
          <span class="sev-count">{{ severitySummary().high }}</span>
          High Risk
        </div>
        <div class="sev-pill sev-mid">
          <span class="sev-count">{{ severitySummary().medium }}</span>
          Medium Risk
        </div>
        <div class="sev-pill sev-low">
          <span class="sev-count">{{ severitySummary().low }}</span>
          Low Risk
        </div>
      </div>

      <!-- Flagged Clauses -->
      <div class="card mb-3" ng-if="result && result.flagged.length > 0">
        <div class="card-header">
          <div class="card-header-title">
            <svg viewBox="0 0 24 24"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            Flagged Clauses
          </div>
        </div>
        <div class="p-0">
          <div ng-repeat="flag in result.flagged"
               class="flag-item"
               ng-class="flag.flag_color === 'red' ? 'flag-red' : flag.flag_color === 'amber' ? 'flag-amber' : 'flag-green'">
            <div class="flag-top">
              <span class="flag-badge-label"
                    ng-class="flag.flag_color === 'red' ? 'red' : flag.flag_color === 'amber' ? 'amber' : 'green'">
                {{ flag.category }}
              </span>
              <span class="flag-score-text">Risk: {{ flag.risk_score }}/10</span>
            </div>
            <div class="flag-quote">"{{ flag.sentence }}"</div>
            <div class="flag-explain">
              <strong>What this means:</strong> {{ flag.plain_english }}
            </div>
          </div>
        </div>
      </div>

      <!-- Clean result -->
      <div class="card text-center py-5"
           ng-if="result && result.flagged.length === 0">
        <div style="font-size:2.5rem">✅</div>
        <div style="font-family:'Sora',sans-serif;font-weight:600;margin-top:.75rem;color:var(--text)">
          No major red flags found
        </div>
        <div style="font-size:.8rem;color:var(--muted);margin-top:.3rem">
          Always consult a lawyer for important decisions.
        </div>
      </div>

      <!-- Placeholder -->
      <div class="card" ng-if="!result">
        <div class="placeholder-box">
          <div class="placeholder-icon">
            <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
          </div>
          <h3>Paste a document to begin</h3>
          <p>Rental agreements, employment contracts,<br>NDAs, Terms of Service — any legal text.</p>
        </div>
      </div>

      <!-- History -->
      <?php if (isset($_SESSION['user_id'])): ?>
      <div class="card mt-3" ng-if="history.length > 0">
        <div class="card-header">
          <div class="card-header-title">
            <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            Your Recent Scans
          </div>
        </div>
        <div ng-repeat="h in history" class="hist-item">
          <div>
            <div class="hist-type">{{ h.doc_type }}</div>
            <div class="hist-meta">{{ h.flag_count }} flags</div>
          </div>
          <div style="display:flex;align-items:center;gap:.75rem">
            <div class="hist-score"
                 ng-class="h.overall_score >= 70 ? 'high' : h.overall_score >= 40 ? 'mid' : 'low'">
              {{ h.overall_score }}/100
            </div>
            <a ng-if="h.share_token"
               ng-href="scan.php?id={{ h.share_token }}"
               target="_blank"
               style="font-size:.7rem;color:var(--amber);text-decoration:none">
              View
            </a>
          </div>
        </div>
      </div>
      <?php else: ?>
      <div class="card mt-3">
        <div style="padding:1.2rem;text-align:center">
          <div style="font-size:.82rem;color:var(--muted);margin-bottom:.75rem">
            Sign in to save and view your scan history
          </div>
          <div style="display:flex;gap:.5rem;justify-content:center">
            <a href="auth/login.php"
               style="font-size:.78rem;background:var(--navy);color:#fff;padding:.4rem 1rem;border-radius:7px;text-decoration:none;font-weight:600">
              Sign In
            </a>
            <a href="auth/register.php"
               style="font-size:.78rem;background:transparent;color:var(--navy);padding:.4rem 1rem;border-radius:7px;text-decoration:none;font-weight:600;border:1.5px solid var(--border)">
              Register
            </a>
          </div>
        </div>
      </div>
      <?php endif; ?>

    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.3/angular.min.js"></script>
  <script src="https://ajax.googleapis.com/ajax/libs/angularjs/1.8.3/angular-sanitize.min.js"></script>
  <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
  <script src="assets/js/app.js"></script>
  <script>window.SESSION_TOKEN = '<?= $token ?>';</script>
</body>
</html>