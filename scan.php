<?php
require_once 'config/db.php';
$db = getDB();

$token = isset($_GET['id']) ? trim($_GET['id']) : '';
if (!$token) {
    header('Location: index.php'); exit;
}

$stmt = $db->prepare("SELECT * FROM scans WHERE share_token = ?");
$stmt->bind_param('s', $token);
$stmt->execute();
$scan = $stmt->get_result()->fetch_assoc();

if (!$scan) {
    header('Location: index.php'); exit;
}

$stmt2 = $db->prepare(
    "SELECT sf.*, cr.category, cr.plain_english, cr.flag_color, cr.risk_score
     FROM scan_flags sf
     JOIN clause_rules cr ON sf.rule_id = cr.id
     WHERE sf.scan_id = ?
     ORDER BY sf.position_index ASC"
);
$stmt2->bind_param('i', $scan['id']);
$stmt2->execute();
$flags = $stmt2->get_result()->fetch_all(MYSQLI_ASSOC);

$riskClass = $scan['overall_score'] >= 70 ? 'high' : ($scan['overall_score'] >= 40 ? 'mid' : 'low');
$riskLabel = $scan['overall_score'] >= 70 ? 'High Risk' : ($scan['overall_score'] >= 40 ? 'Medium Risk' : 'Low Risk');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Scan Report — LegalLens</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <style>
    body{background:var(--surface)}
    .share-nav{background:var(--navy);height:56px;display:flex;align-items:center;justify-content:space-between;padding:0 2rem;border-bottom:3px solid var(--amber)}
    .share-brand{font-family:'Sora',sans-serif;font-weight:700;color:#fff;font-size:1rem}
    .share-brand span{color:var(--amber)}
    .share-tag{font-size:.72rem;color:#94a3b8;background:rgba(255,255,255,.08);padding:.2rem .7rem;border-radius:4px}
    .report-wrap{max-width:780px;margin:2rem auto;padding:0 1.5rem}
    .report-header{background:var(--navy);border-radius:14px;padding:1.5rem 2rem;margin-bottom:1.5rem}
    .report-title{font-family:'Sora',sans-serif;font-size:1.1rem;font-weight:700;color:#fff;margin-bottom:1rem}
    .report-meta{display:flex;gap:1.5rem;flex-wrap:wrap}
    .meta-item{font-size:.78rem;color:#64748b}
    .meta-item strong{color:#94a3b8;display:block;font-family:'Sora',sans-serif;font-size:1.3rem;font-weight:700}
    .score-big{font-family:'Sora',sans-serif;font-size:3rem;font-weight:700;color:var(--amber);line-height:1}
    .score-big span{font-size:1.1rem;color:#475569;font-weight:400}
    .risk-badge{display:inline-block;margin-top:.5rem;padding:.25rem .75rem;border-radius:20px;font-size:.72rem;font-weight:600;letter-spacing:.05em;text-transform:uppercase}
    .risk-badge.high{background:rgba(239,68,68,.15);color:#fca5a5;border:1px solid rgba(239,68,68,.3)}
    .risk-badge.mid{background:rgba(245,158,11,.15);color:#fbbf24;border:1px solid rgba(245,158,11,.3)}
    .risk-badge.low{background:rgba(34,197,94,.15);color:#86efac;border:1px solid rgba(34,197,94,.3)}
    .bar-wrap{background:rgba(255,255,255,.1);border-radius:10px;height:6px;margin-top:1rem;overflow:hidden}
    .bar-fill{height:6px;border-radius:10px;background:linear-gradient(90deg,#f59e0b,#f97316);transition:width 1s}
    .flag-card{background:#fff;border:1px solid var(--border);border-radius:12px;overflow:hidden;margin-bottom:.75rem;border-left:3px solid transparent}
    .flag-card.red{border-left-color:#ef4444}
    .flag-card.amber{border-left-color:#f97316}
    .flag-card.green{border-left-color:#22c55e}
    .flag-inner{padding:.9rem 1.1rem}
    .flag-top{display:flex;justify-content:space-between;align-items:center;margin-bottom:.5rem}
    .flag-badge-label{font-size:.7rem;font-weight:600;padding:.2rem .65rem;border-radius:4px;text-transform:uppercase;letter-spacing:.05em}
    .flag-badge-label.red{background:#fef2f2;color:#dc2626}
    .flag-badge-label.amber{background:#fff7ed;color:#c2410c}
    .flag-badge-label.green{background:#f0fdf4;color:#15803d}
    .flag-score{font-size:.75rem;color:var(--muted)}
    .flag-quote{font-size:.78rem;background:#f8fafc;border-radius:6px;padding:.6rem .8rem;color:#475569;margin-bottom:.5rem;font-style:italic;border-left:2px solid #e2e8f0}
    .flag-explain{font-size:.78rem;color:var(--text);line-height:1.6}
    .flag-explain strong{color:var(--navy);font-weight:600}
    .share-box{background:#fff;border:1px solid var(--border);border-radius:12px;padding:1rem 1.2rem;margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between;gap:1rem;flex-wrap:wrap}
    .share-url{font-size:.78rem;color:var(--muted);font-family:monospace;word-break:break-all}
    .btn-copy-url{background:var(--navy);color:#fff;border:none;border-radius:7px;padding:.4rem 1rem;font-size:.78rem;font-weight:600;cursor:pointer}
    .back-link{display:inline-block;margin-bottom:1.5rem;font-size:.8rem;color:var(--muted);text-decoration:none}
    .severity-row{display:flex;gap:.5rem;margin-bottom:1.5rem}
    .sev-pill{flex:1;text-align:center;border-radius:8px;padding:.5rem;font-size:.72rem;font-weight:600}
    .sev-pill .sev-count{font-family:'Sora',sans-serif;font-size:1.3rem;font-weight:700;display:block}
    .sev-high{background:rgba(239,68,68,.08);color:#dc2626;border:1px solid rgba(239,68,68,.15)}
    .sev-mid{background:rgba(249,115,22,.08);color:#c2410c;border:1px solid rgba(249,115,22,.15)}
    .sev-low{background:rgba(34,197,94,.08);color:#15803d;border:1px solid rgba(34,197,94,.15)}
    .section-title{font-family:'Sora',sans-serif;font-size:.9rem;font-weight:600;color:var(--navy);margin-bottom:.75rem}
    .doc-preview{background:#fff;border:1px solid var(--border);border-radius:12px;padding:1rem 1.2rem;margin-bottom:1.5rem;font-size:.78rem;color:var(--muted);line-height:1.8;max-height:200px;overflow-y:auto;white-space:pre-wrap}
    @media print{.share-nav,.share-box,.back-link{display:none}}
  </style>
</head>
<body>
  <nav class="share-nav">
    <div class="share-brand">⚖️ Legal<span>Lens</span></div>
    <span class="share-tag">Shared Scan Report</span>
  </nav>

  <div class="report-wrap">
    <a href="index.php" class="back-link">← Analyse a new document</a>

    <div class="share-box">
      <div class="share-url" id="share-url"><?= 'http://' . $_SERVER['HTTP_HOST'] . '/legal-clause-simplifier/scan.php?id=' . $token ?></div>
      <button class="btn-copy-url" onclick="copyUrl()">📋 Copy Link</button>
    </div>

    <div class="report-header">
      <div class="report-title">📄 <?= ucfirst(htmlspecialchars($scan['doc_type'])) ?> — Scan Report</div>
      <div class="report-meta">
        <div>
          <div style="font-size:10px;letter-spacing:.1em;text-transform:uppercase;color:#64748b;margin-bottom:.3rem">Risk Score</div>
          <div class="score-big"><?= $scan['overall_score'] ?><span>/100</span></div>
          <div class="risk-badge <?= $riskClass ?>"><?= $riskLabel ?></div>
        </div>
        <div style="display:flex;gap:1.5rem;align-items:center;flex-wrap:wrap">
          <div class="meta-item"><strong><?= count($flags) ?></strong>Clauses Flagged</div>
          <div class="meta-item"><strong><?= date('d M Y', strtotime($scan['scanned_at'])) ?></strong>Scan Date</div>
          <div class="meta-item"><strong><?= str_word_count($scan['raw_text']) ?></strong>Words Analysed</div>
        </div>
      </div>
      <div class="bar-wrap">
        <div class="bar-fill" id="bar" style="width:0%"></div>
      </div>
    </div>

    <?php
    $high = 0; $mid = 0; $low = 0;
    foreach ($flags as $f) {
        if ($f['risk_score'] >= 7) $high++;
        elseif ($f['risk_score'] >= 5) $mid++;
        else $low++;
    }
    ?>

    <?php if (count($flags) > 0): ?>
    <div class="severity-row">
      <div class="sev-pill sev-high"><span class="sev-count"><?= $high ?></span>High Risk</div>
      <div class="sev-pill sev-mid"><span class="sev-count"><?= $mid ?></span>Medium Risk</div>
      <div class="sev-pill sev-low"><span class="sev-count"><?= $low ?></span>Low Risk</div>
    </div>
    <?php endif; ?>

    <div class="section-title">⚠️ Flagged Clauses</div>
    <?php if (empty($flags)): ?>
      <div style="text-align:center;padding:2rem;background:#fff;border-radius:12px;border:1px solid var(--border)">
        <div style="font-size:2rem">✅</div>
        <div style="font-family:'Sora',sans-serif;font-weight:600;margin-top:.5rem">No major red flags found</div>
      </div>
    <?php else: ?>
      <?php foreach ($flags as $flag): ?>
        <div class="flag-card <?= htmlspecialchars($flag['flag_color']) ?>">
          <div class="flag-inner">
            <div class="flag-top">
              <span class="flag-badge-label <?= htmlspecialchars($flag['flag_color']) ?>">
                <?= htmlspecialchars($flag['category']) ?>
              </span>
              <span class="flag-score">Risk: <?= $flag['risk_score'] ?>/10</span>
            </div>
            <div class="flag-quote">"<?= htmlspecialchars($flag['matched_clause']) ?>"</div>
            <div class="flag-explain">
              <strong>What this means:</strong> <?= htmlspecialchars($flag['plain_english']) ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <div class="section-title" style="margin-top:1.5rem">📝 Original Document</div>
    <div class="doc-preview"><?= htmlspecialchars($scan['raw_text']) ?></div>

    <div style="text-align:center;font-size:.72rem;color:var(--muted);padding:1rem 0">
      Generated by <strong>LegalLens</strong> · Always consult a qualified lawyer before signing any legal document.
    </div>
  </div>

  <script>
    setTimeout(function() {
      document.getElementById('bar').style.width = '<?= $scan['overall_score'] ?>%';
    }, 200);
    function copyUrl() {
      navigator.clipboard.writeText(document.getElementById('share-url').innerText)
        .then(function() { alert('Link copied!'); });
    }
  </script>
</body>
</html>