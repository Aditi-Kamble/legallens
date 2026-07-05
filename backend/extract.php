<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once __DIR__ . '/../config/db.php';

// Load composer autoloader
$autoload = __DIR__ . '/../vendor/autoload.php';
if (!file_exists($autoload)) {
    echo json_encode(['error' => 'Dependencies not installed. Run composer install.']);
    exit;
}
require_once $autoload;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['error' => 'Only POST allowed']);
    exit;
}

if (!isset($_FILES['document'])) {
    echo json_encode(['error' => 'No file uploaded']);
    exit;
}

$file     = $_FILES['document'];
$fileName = $file['name'];
$fileTmp  = $file['tmp_name'];
$fileSize = $file['size'];
$fileExt  = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

// Max 5MB
if ($fileSize > 5 * 1024 * 1024) {
    echo json_encode(['error' => 'File too large. Max 5MB allowed.']);
    exit;
}

$allowedExt = ['pdf', 'docx', 'doc', 'txt'];
if (!in_array($fileExt, $allowedExt)) {
    echo json_encode(['error' => 'Only PDF, DOCX, DOC, TXT files allowed. For images use the camera button.']);
    exit;
}

$extractedText = '';

try {
    if ($fileExt === 'pdf') {
        // Extract text from PDF
        $parser  = new \Smalot\PdfParser\Parser();
        $pdf     = $parser->parseFile($fileTmp);
        $extractedText = $pdf->getText();

    } elseif (in_array($fileExt, ['docx', 'doc'])) {
        // Extract text from Word document
        $phpWord = \PhpOffice\PhpWord\IOFactory::load($fileTmp);
        $text    = '';
        foreach ($phpWord->getSections() as $section) {
            foreach ($section->getElements() as $element) {
                if (method_exists($element, 'getElements')) {
                    foreach ($element->getElements() as $childElement) {
                        if (method_exists($childElement, 'getText')) {
                            $text .= $childElement->getText() . ' ';
                        }
                    }
                } elseif (method_exists($element, 'getText')) {
                    $text .= $element->getText() . ' ';
                }
            }
            $text .= "\n";
        }
        $extractedText = trim($text);

    } elseif ($fileExt === 'txt') {
        $extractedText = file_get_contents($fileTmp);
    }

    $extractedText = trim($extractedText);

    if (strlen($extractedText) < 20) {
        echo json_encode(['error' => 'Could not extract enough text from this file. Try copy-pasting the text directly.']);
        exit;
    }

    echo json_encode([
        'success'    => true,
        'text'       => $extractedText,
        'word_count' => str_word_count($extractedText),
        'file_name'  => $fileName,
        'file_type'  => $fileExt
    ]);

} catch (Exception $e) {
    echo json_encode(['error' => 'Failed to read file: ' . $e->getMessage()]);
}
?>