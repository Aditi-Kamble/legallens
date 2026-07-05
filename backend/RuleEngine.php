<?php
require_once __DIR__ . '/../config/db.php';

class RuleEngine {

    private $db;
    private $rules = [];

    public function __construct() {
        $this->db = getDB();
        $this->loadRules();
    }

    private function loadRules() {
        $result = $this->db->query("SELECT * FROM clause_rules ORDER BY risk_score DESC");
        while ($row = $result->fetch_assoc()) {
            $this->rules[] = $row;
        }
    }

    private function tokenize($text) {
        $sentences = preg_split('/(?<=[.!?])\s+/', trim($text));
        return array_filter($sentences, fn($s) => strlen(trim($s)) > 10);
    }

    private function matchSentence($sentence) {
        $matches = [];
        $lowerSentence = strtolower($sentence);

        foreach ($this->rules as $rule) {
            $keywords = array_map('trim', explode(',', strtolower($rule['pattern_keywords'])));
            foreach ($keywords as $keyword) {
                if (str_contains($lowerSentence, $keyword)) {
                    $matches[] = [
                        'rule_id'         => $rule['id'],
                        'category'        => $rule['category'],
                        'plain_english'   => $rule['plain_english'],
                        'risk_score'      => $rule['risk_score'],
                        'flag_color'      => $rule['flag_color'],
                        'matched_keyword' => $keyword
                    ];
                    break;
                }
            }
        }
        return $matches;
    }

    public function analyse($text, $docType = 'unknown', $sessionToken = '') {
        $sentences   = array_values($this->tokenize($text));
        $flagged     = [];
        $totalScore  = 0;
        $maxPossible = count($sentences) * 10;

        foreach ($sentences as $index => $sentence) {
            $matches = $this->matchSentence($sentence);
            if (!empty($matches)) {
                foreach ($matches as $match) {
                    $flagged[] = [
                        'sentence'      => trim($sentence),
                        'position'      => $index,
                        'category'      => $match['category'],
                        'plain_english' => $match['plain_english'],
                        'risk_score'    => $match['risk_score'],
                        'flag_color'    => $match['flag_color'],
                        'rule_id'       => $match['rule_id']
                    ];
                    $totalScore += $match['risk_score'];
                }
            }
        }

        $overallScore = $maxPossible > 0
            ? min(100, round(($totalScore / $maxPossible) * 100))
            : 0;

        $scanId = $this->saveScan($text, $overallScore, $docType, $sessionToken, $flagged);

        return [
            'scan_id'        => $scanId,
            'overall_score'  => $overallScore,
            'risk_level'     => $this->riskLabel($overallScore),
            'total_flags'    => count($flagged),
            'flagged'        => $flagged,
            'sentence_count' => count($sentences)
        ];
    }

    private function riskLabel($score) {
        if ($score >= 70) return 'High Risk';
        if ($score >= 40) return 'Medium Risk';
        return 'Low Risk';
    }

    private function saveScan($text, $score, $docType, $token, $flagged) {
        $stmt = $this->db->prepare(
            "INSERT INTO scans (session_token, raw_text, overall_score, doc_type) VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param('ssis', $token, $text, $score, $docType);
        $stmt->execute();
        $scanId = $this->db->insert_id;
        $stmt->close();

        foreach ($flagged as $flag) {
            $stmt2 = $this->db->prepare(
                "INSERT INTO scan_flags (scan_id, rule_id, matched_clause, clause_score, position_index)
                 VALUES (?, ?, ?, ?, ?)"
            );
            $stmt2->bind_param('iisii', $scanId, $flag['rule_id'], $flag['sentence'], $flag['risk_score'], $flag['position']);
            $stmt2->execute();
            $stmt2->close();
        }

        return $scanId;
    }
}
?>