<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: index.php'); exit;
}
// Auto logout after 30 minutes of inactivity
if (isset($_SESSION['admin_last_activity'])) {
    if (time() - $_SESSION['admin_last_activity'] > 1800) {
        session_destroy();
        header('Location: index.php?timeout=1'); exit;
    }
}
$_SESSION['admin_last_activity'] = time();
require_once '../config/db.php';
$db = getDB();

// Fetch all rules
$rules = $db->query("SELECT * FROM clause_rules ORDER BY risk_score DESC")->fetch_all(MYSQLI_ASSOC);

// Fetch rule to edit if ID passed
$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $db->prepare("SELECT * FROM clause_rules WHERE id = ?");
    $stmt->bind_param('i', $_GET['edit']);
    $stmt->execute();
    $editing = $stmt->get_result()->fetch_assoc();
}

// Stats
$totalScans = $db->query("SELECT COUNT(*) as c FROM scans")->fetch_assoc()['c'];
$totalFlags = $db->query("SELECT COUNT(*) as c FROM scan_flags")->fetch_assoc()['c'];
$avgScore   = $db->query("SELECT ROUND(AVG(overall_score),1) as a FROM scans")->fetch_assoc()['a'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard — LegalLens</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="../assets/css/style.css" rel="stylesheet">
  <style>
    body{background:var(--surface)}
    .admin-nav{background:var(--navy);height:56px;display:flex;align-items:center;justify-content:space-between;padding:0 2rem;border-bottom:3px solid var(--amber)}
    .admin-nav-brand{font-family:'Sora',sans-serif;font-weight:700;color:#fff;font-size:1rem}
    .admin-nav-brand span{color:var(--amber)}
    .admin-nav-right{display:flex;align-items:center;gap:1rem}
    .admin-nav-right a{font-size:.78rem;color:#94a3b8;text-decoration:none}
    .admin-nav-right a:hover{color:#fff}
    .admin-badge{font-size:.7rem;background:rgba(245,158,11,.2);color:var(--amber);padding:.2rem .6rem;border-radius:4px;border:1px solid rgba(245,158,11,.3)}

    .content{max-width:1100px;margin:0 auto;padding:1.5rem 2rem}

    /* STAT CARDS */
    .stats-row{display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem}
    .stat-card{background:#fff;border:1px solid var(--border);border-radius:12px;padding:1.2rem 1.4rem}
    .stat-label{font-size:.72rem;text-transform:uppercase;letter-spacing:.08em;color:var(--muted);margin-bottom:.3rem}
    .stat-value{font-family:'Sora',sans-serif;font-size:2rem;font-weight:700;color:var(--navy)}
    .stat-sub{font-size:.75rem;color:var(--muted);margin-top:.2rem}

    /* FORM CARD */
    .form-card{background:#fff;border:1px solid var(--border);border-radius:14px;overflow:hidden;margin-bottom:1.5rem}
    .form-card-head{padding:.85rem 1.2rem;border-bottom:1px solid var(--border);background:#fff;display:flex;align-items:center;justify-content:space-between}
    .form-card-title{font-family:'Sora',sans-serif;font-size:.9rem;font-weight:600;color:var(--navy)}
    .form-card-body{padding:1.4rem}
    .form-label{font-size:.78rem;font-weight:600;color:var(--navy);margin-bottom:.3rem}
    .form-control,.form-select{font-size:.82rem;border-radius:8px;border:1.5px solid var(--border)}
    .form-control:focus,.form-select:focus{border-color:var(--amber);box-shadow:0 0 0 3px rgba(245,158,11,.1)}
    .form-hint{font-size:.72rem;color:var(--muted);margin-top:.3rem}
    .btn-save{background:var(--navy);color:#fff;border:none;border-radius:8px;padding:.6rem 1.4rem;font-family:'Sora',sans-serif;font-weight:600;font-size:.82rem;cursor:pointer}
    .btn-save:hover{background:var(--navy2)}
    .btn-cancel{background:transparent;color:var(--muted);border:1.5px solid var(--border);border-radius:8px;padding:.6rem 1rem;font-size:.82rem;cursor:pointer;text-decoration:none;display:inline-block}

    /* RULES TABLE */
    .rules-card{background:#fff;border:1px solid var(--border);border-radius:14px;overflow:hidden}
    .rules-head{padding:.85rem 1.2rem;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between}
    .rules-title{font-family:'Sora',sans-serif;font-size:.9rem;font-weight:600;color:var(--navy)}
    table{width:100%;border-collapse:collapse}
    th{font-size:.72rem;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);font-weight:600;padding:.7rem 1rem;border-bottom:1px solid var(--border);text-align:left;background:#fafafa}
    td{font-size:.8rem;padding:.8rem 1rem;border-bottom:1px solid #f1f5f9;color:var(--text);vertical-align:top}
    tr:last-child td{border-bottom:none}
    tr:hover td{background:#fafafa}

    .rule-category{font-weight:600;color:var(--navy);font-size:.82rem}
    .rule-keywords{font-size:.72rem;color:var(--muted);margin-top:.2rem;max-width:200px}

    .risk-pill{
      display:inline-block;
      font-size:.7rem;font-weight:700;
      padding:.2rem .6rem;border-radius:20px;
    }
    .risk-high{background:#fef2f2;color:#dc2626}
    .risk-mid{background:#fff7ed;color:#c2410c}
    .risk-low{background:#f0fdf4;color:#15803d}

    .color-dot{
      display:inline-block;width:10px;height:10px;
      border-radius:50%;margin-right:5px;vertical-align:middle;
    }
    .color-dot.red{background:#ef4444}
    .color-dot.amber{background:#f97316}
    .color-dot.green{background:#22c55e}

    .action-btn{
      font-size:.72rem;padding:.2rem .65rem;border-radius:5px;
      text-decoration:none;display:inline-block;margin-right:.3rem;
      border:1px solid transparent;cursor:pointer;
    }
    .btn-edit{background:#eff6ff;color:#2563eb;border-color:#bfdbfe}
    .btn-edit:hover{background:#dbeafe}
    .btn-del{background:#fef2f2;color:#dc2626;border-color:#fecaca}
    .btn-del:hover{background:#fee2e2}

    .empty-row td{text-align:center;padding:2rem;color:var(--muted);font-size:.82rem}

    .success-msg{background:#f0fdf4;color:#15803d;border-radius:8px;padding:.6rem 1rem;font-size:.8rem;margin-bottom:1rem;border:1px solid #bbf7d0}
  </style>
</head>
<body>

  <!-- ADMIN NAV -->
  <nav class="admin-nav">
    <div class="admin-nav-brand">⚖️ Legal<span>Lens</span> <span class="admin-badge">Admin</span></div>
    <div class="admin-nav-right">
      <a href="../index.php" target="_blank">View Site</a>
      <a href="logout.php">Sign Out</a>
    </div>
  </nav>

  <div class="content">

    <?php if (isset($_GET['saved'])): ?>
      <div class="success-msg">✅ Rule saved successfully!</div>
    <?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?>
      <div class="success-msg">🗑️ Rule deleted successfully!</div>
    <?php endif; ?>

    <!-- STATS -->
    <div class="stats-row">
      <div class="stat-card">
        <div class="stat-label">Total Rules</div>
        <div class="stat-value"><?= count($rules) ?></div>
        <div class="stat-sub">Active detection patterns</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Total Scans</div>
        <div class="stat-value"><?= $totalScans ?></div>
        <div class="stat-sub">Documents analysed</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Avg Risk Score</div>
        <div class="stat-value"><?= $avgScore ?></div>
        <div class="stat-sub">Across all scans</div>
      </div>
    </div>

    <!-- ADD / EDIT FORM -->
    <div class="form-card">
      <div class="form-card-head">
        <div class="form-card-title">
          <?= $editing ? '✏️ Edit Rule' : '➕ Add New Rule' ?>
        </div>
        <?php if ($editing): ?>
          <a href="dashboard.php" class="btn-cancel">Cancel</a>
        <?php endif; ?>
      </div>
      <div class="form-card-body">
        <form method="POST" action="save_rule.php">
          <?php if ($editing): ?>
            <input type="hidden" name="id" value="<?= $editing['id'] ?>">
          <?php endif; ?>
          <div class="row g-3">
            <div class="col-md-4">
              <label class="form-label">Category Name</label>
              <input type="text" name="category" class="form-control"
                     placeholder="e.g. Auto Renewal"
                     value="<?= $editing['category'] ?? '' ?>" required>
            </div>
            <div class="col-md-2">
              <label class="form-label">Risk Score (1-10)</label>
              <input type="number" name="risk_score" class="form-control"
                     min="1" max="10" placeholder="8"
                     value="<?= $editing['risk_score'] ?? '' ?>" required>
            </div>
            <div class="col-md-2">
              <label class="form-label">Flag Color</label>
              <select name="flag_color" class="form-select">
                <option value="red"   <?= isset($editing) && $editing['flag_color']==='red'   ? 'selected' : '' ?>>🔴 Red (High)</option>
                <option value="amber" <?= isset($editing) && $editing['flag_color']==='amber' ? 'selected' : '' ?>>🟠 Amber (Medium)</option>
                <option value="green" <?= isset($editing) && $editing['flag_color']==='green' ? 'selected' : '' ?>>🟢 Green (Low)</option>
              </select>
            </div>
            <div class="col-md-12">
              <label class="form-label">Trigger Keywords</label>
              <input type="text" name="pattern_keywords" class="form-control"
                     placeholder="auto-renew, automatic renewal, renews automatically"
                     value="<?= $editing['pattern_keywords'] ?? '' ?>" required>
              <div class="form-hint">Comma-separated. If ANY keyword is found in a sentence, this rule fires.</div>
            </div>
            <div class="col-md-12">
              <label class="form-label">Plain English Explanation</label>
              <textarea name="plain_english" class="form-control" rows="2"
                        placeholder="Explain in simple language what this clause means for the user..."
                        required><?= $editing['plain_english'] ?? '' ?></textarea>
            </div>
            <div class="col-12">
              <button type="submit" class="btn-save">
                <?= $editing ? '💾 Update Rule' : '➕ Add Rule' ?>
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- RULES TABLE -->
    <div class="rules-card">
      <div class="rules-head">
        <div class="rules-title">All Rules (<?= count($rules) ?>)</div>
      </div>
      <table>
        <thead>
          <tr>
            <th>Category</th>
            <th>Risk</th>
            <th>Color</th>
            <th>Plain English</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($rules)): ?>
            <tr class="empty-row"><td colspan="5">No rules yet. Add your first rule above.</td></tr>
          <?php else: ?>
            <?php foreach ($rules as $rule): ?>
              <tr>
                <td>
                  <div class="rule-category"><?= htmlspecialchars($rule['category']) ?></div>
                  <div class="rule-keywords"><?= htmlspecialchars(substr($rule['pattern_keywords'], 0, 60)) ?>...</div>
                </td>
                <td>
                  <span class="risk-pill <?= $rule['risk_score'] >= 7 ? 'risk-high' : ($rule['risk_score'] >= 5 ? 'risk-mid' : 'risk-low') ?>">
                    <?= $rule['risk_score'] ?>/10
                  </span>
                </td>
                <td>
                  <span class="color-dot <?= $rule['flag_color'] ?>"></span>
                  <?= ucfirst($rule['flag_color']) ?>
                </td>
                <td style="max-width:300px;font-size:.75rem;color:var(--muted)">
                  <?= htmlspecialchars(substr($rule['plain_english'], 0, 100)) ?>...
                </td>
                <td>
                  <a href="dashboard.php?edit=<?= $rule['id'] ?>" class="action-btn btn-edit">Edit</a>
                  <a href="delete_rule.php?id=<?= $rule['id'] ?>"
                     class="action-btn btn-del"
                     onclick="return confirm('Delete this rule?')">Delete</a>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

  </div>
</body>
</html>