# ⚖️ LegalLens — Legal Clause Simplifier

A full-stack web application that analyses legal documents and flags risky clauses in plain English. Built as a Second Year MCA project covering all 6 syllabus units.

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat&logo=php)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?style=flat&logo=mysql)
![AngularJS](https://img.shields.io/badge/AngularJS-1.8-E23237?style=flat&logo=angularjs)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat&logo=bootstrap)

---

## 🎯 What It Does

Most people sign rental agreements, employment contracts, and terms of service without understanding what they're agreeing to. LegalLens solves this by:

- Scanning any pasted legal text instantly
- Flagging risky clauses like auto-renewal, liability waivers, arbitration clauses
- Explaining each flagged clause in plain English
- Giving an overall risk score from 0–100
- Showing a highlighted view of the document with colour-coded risks

---

## ✨ Features

| Feature | Description |
|---|---|
| 🔍 Clause Detection | Rule-based PHP engine matches 10+ legal risk patterns |
| 🎨 Highlighted View | Risky sentences highlighted inline in the document |
| 📊 Risk Scoring | 0–100 risk score with animated progress bar |
| 🌙 Dark Mode | Full dark mode toggle |
| 🔗 Shareable Reports | Unique URL for every scan result |
| 👤 User Accounts | Register/login to save scan history permanently |
| ⚙️ Admin Panel | Add, edit, delete detection rules from browser |
| 🌐 REST API | Web service endpoint with rate limiting (10 req/hour) |
| 📋 Copy/Print | Export report to clipboard or printer |

---

## 🗂️ Project Structure

legal-clause-simplifier/
│
├── index.php              ← Main application page
├── scan.php               ← Shareable scan report page
├── README.md
│
├── config/
│   └── db.php             ← Database connection
│
├── backend/
│   ├── RuleEngine.php     ← Core clause detection engine
│   ├── scan.php           ← AJAX scan handler
│   └── history.php        ← Scan history fetcher
│
├── api/
│   └── check.php          ← REST API with rate limiting
│
├── admin/
│   ├── index.php          ← Admin login
│   ├── dashboard.php      ← Rule management panel
│   ├── save_rule.php      ← Add/edit rule handler
│   ├── delete_rule.php    ← Delete rule handler
│   └── logout.php
│
├── auth/
│   ├── register.php       ← User registration
│   ├── login.php          ← User login
│   └── logout.php
│
└── assets/
├── css/style.css      ← Custom styles
└── js/app.js          ← AngularJS controller

---

## 🗃️ Database Schema

```sql
users          → id, name, email, password_hash, session_token
clause_rules   → id, category, pattern_keywords, risk_score, plain_english, flag_color
scans          → id, user_id, session_token, raw_text, overall_score, doc_type, share_token
scan_flags     → id, scan_id, rule_id, matched_clause, clause_score, position_index
rate_limits    → id, ip_address, hit_time
```

---

## 🌐 API Reference

**Endpoint:** `GET /api/check.php?text=your+legal+text`

**POST** `api/check.php`
```json
{
  "text": "This contract auto-renews automatically...",
  "doc_type": "rental",
  "token": "optional-session-token"
}
```

**Response:**
```json
{
  "scan_id": 1,
  "overall_score": 80,
  "risk_level": "High Risk",
  "total_flags": 3,
  "flagged": [
    {
      "sentence": "This contract auto-renews automatically",
      "category": "Auto Renewal",
      "risk_score": 8,
      "flag_color": "red",
      "plain_english": "This contract renews automatically unless you cancel before the deadline."
    }
  ],
  "api_version": "1.0",
  "rate_limit": {
    "limit": 10,
    "window": "3600 seconds"
  }
}
```

**Rate Limit:** 10 requests per IP per hour. Exceeding returns HTTP `429`.

---

## 📚 Syllabus Coverage

| Unit | Topic | Implementation |
|---|---|---|
| Unit I | HTML5 + CSS | Semantic markup, custom CSS variables, responsive layout |
| Unit II | JavaScript | AngularJS two-way binding, jQuery AJAX, DOM manipulation |
| Unit III | Bootstrap + WordPress | Bootstrap 5 grid, components, dark mode |
| Unit IV | AngularJS + jQuery | MVC controller, AJAX calls, highlight rendering |
| Unit V | PHP + MySQL | Rule engine, PDO-safe queries, session handling |
| Unit VI | Web Services | REST API, rate limiting, JSON responses, HTTP status codes |

---

## 🚀 Setup Instructions

### Requirements
- XAMPP (Apache + MySQL + PHP 8.x)
- VS Code or any editor

### Steps

**1. Clone or copy** the project into:
C:\xampp\htdocs\legal-clause-simplifier\

**2. Start XAMPP** — Start Apache and MySQL

**3. Create database** — Open `http://localhost/phpmyadmin`, create a database named `legal_clause_db`

**4. Import SQL** — Run the SQL from `database.sql` in the SQL tab

**5. Open the app:**
http://localhost/legal-clause-simplifier/

**6. Admin panel:**
http://localhost/legal-clause-simplifier/admin/
Username: admin
Password: legallens123

---

## 🔍 Detection Rules

| Category | Risk Score | Color |
|---|---|---|
| Auto Renewal | 8/10 | 🔴 Red |
| Liability Waiver | 9/10 | 🔴 Red |
| Non-Compete | 8/10 | 🔴 Red |
| Unilateral Changes | 7/10 | 🔴 Red |
| Arbitration Clause | 7/10 | 🟠 Amber |
| Intellectual Property | 7/10 | 🟠 Amber |
| Data Sharing | 6/10 | 🟠 Amber |
| Termination Without Cause | 6/10 | 🟠 Amber |
| Indemnification | 6/10 | 🟠 Amber |
| Governing Law | 3/10 | 🟢 Green |

---

## 🛣️ Roadmap (V2)

- [ ] Browser extension that calls the API on any webpage
- [ ] PDF upload and text extraction
- [ ] Multi-language support
- [ ] AI-enhanced clause explanation
- [ ] Comparison mode — compare two contract versions

---

## ⚠️ Disclaimer

LegalLens is a educational tool and does not constitute legal advice.
Always consult a qualified lawyer before signing any legal document.

---

## 👨‍💻 Built By

ADITI KAMBLE