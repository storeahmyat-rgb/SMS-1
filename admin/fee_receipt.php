<?php
require_once __DIR__ . '/../includes/auth.php';
requireRole(['super_admin','accountant']);
require_once __DIR__ . '/../includes/db.php';
// attempt to use TCPDF if available
$useTCPDF = false;
if (file_exists(__DIR__ . '/../vendor/tcpdf/tcpdf.php')) {
    $useTCPDF = true;
    require_once __DIR__ . '/../vendor/tcpdf/tcpdf.php';
}

$pdo = getPDO();
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare('SELECT fp.*, s.full_name, s.admission_no, f.name AS fee_name FROM fee_payments fp LEFT JOIN students s ON fp.student_id=s.id LEFT JOIN fees f ON fp.fee_id=f.id WHERE fp.id = :id');
$stmt->execute([':id'=>$id]);
$p = $stmt->fetch();
if (!$p) { echo 'Payment not found'; exit; }

$html = '<h2>Fee Receipt</h2>';
$html .= '<p><strong>Receipt #: </strong>'.htmlspecialchars($p['id']).'</p>';
$html .= '<p><strong>Student: </strong>'.htmlspecialchars($p['admission_no'].' - '.$p['full_name']).'</p>';
$html .= '<p><strong>Fee: </strong>'.htmlspecialchars($p['fee_name']).'</p>';
$html .= '<p><strong>Amount: </strong>'.htmlspecialchars($p['amount']).'</p>';
$html .= '<p><strong>Paid On: </strong>'.htmlspecialchars($p['paid_on']).'</p>';

if ($useTCPDF) {
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->writeHTML($html, true, false, true, false, '');
    $pdf->Output('receipt_'.$p['id'].'.pdf', 'I');
    exit;
} else {
    require_once __DIR__ . '/../includes/header.php';
    echo $html;
    echo '<p><em>To enable PDF export, install TCPDF in /vendor/tcpdf/</em></p>';
    require_once __DIR__ . '/../includes/footer.php';
    exit;
}
