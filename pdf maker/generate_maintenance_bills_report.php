<?php
require('fpdf186/fpdf.php');
include(__DIR__ . "/../database/connection.php");

// Fetch all maintenance bills with user details
$sql = "SELECT b.id, b.bill_title, CONCAT(f.block_number, '-', f.flat_number) AS flat_block, u.name AS owner_name, b.amount, b.month, b.paid_amount, DATE(b.due_date) AS due_date, b.status, b.paid_date
        FROM bills AS b
        JOIN flats AS f ON b.flat_id = f.id
        JOIN allotments AS a ON f.id = a.flat_id
        JOIN user AS u ON a.user_id = u.id
        WHERE b.category = 'Maintenance'
        ORDER BY b.due_date DESC";

$result = mysqli_query($conn, $sql);

$pdf = new FPDF('L', 'mm', 'A4');
$pdf->AddPage();

$pdf->SetFont('Arial', 'B', 16);
$pdf->Cell(0, 10, 'Maintenance Bills Report', 0, 1, 'C');

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 7, 'Generated on: ' . date('Y-m-d H:i:s'), 0, 1, 'C');
$pdf->Ln(5);

// Header row
$pdf->SetFont('Arial', 'B', 10);
$header = [
    ['w' => 10, 'text' => 'No'],
    ['w' => 30, 'text' => 'Flat No'],
    ['w' => 45, 'text' => 'Owner Name'],
    ['w' => 22, 'text' => 'Amount'],
    ['w' => 23, 'text' => 'Due Date'],
    ['w' => 23, 'text' => 'Payment Date'],
    ['w' => 20, 'text' => 'Status'],
    ['w' => 25, 'text' => 'Penalty'],
    ['w' => 40, 'text' => 'Bill Title']
];

foreach ($header as $col) {
    $pdf->Cell($col['w'], 8, $col['text'], 1, 0, 'C');
}
$pdf->Ln();

$pdf->SetFont('Arial', '', 10);

$i = 1;
$totalAmount = 0;
$totalPenalty = 0;

if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {
        $status = strtolower(trim($row['status']));
        $penaltyAmount = 0;
        if ($status === 'paid' && !empty($row['paid_date']) && !empty($row['due_date']) && strtotime($row['paid_date']) > strtotime($row['due_date'])) {
            $penaltyAmount = 500;
            $totalPenalty += 500;
        }

        $totalAmount += floatval($row['amount']) + $penaltyAmount;

        $pdf->Cell(10, 7, $i++, 1, 0, 'C');
        $pdf->Cell(30, 7, $row['flat_block'], 1, 0, 'C');
        $pdf->Cell(45, 7, $row['owner_name'], 1, 0, 'L');
        $pdf->Cell(22, 7, 'Rs. ' . number_format($row['amount'], 2), 1, 0, 'R');
        $pdf->Cell(23, 7, $row['due_date'], 1, 0, 'C');
        $pdf->Cell(23, 7, $row['paid_date'] ? $row['paid_date'] : '-', 1, 0, 'C');
        $pdf->Cell(20, 7, ucfirst($row['status']), 1, 0, 'C');
        $pdf->Cell(25, 7, $penaltyAmount ? 'Rs. ' . number_format($penaltyAmount,2) : '-', 1, 0, 'R');
        $pdf->Cell(40, 7, $row['bill_title'] ?: '-', 1, 0, 'L');
        $pdf->Ln();

        if ($pdf->GetY() > 180) {
            $pdf->AddPage();
            foreach ($header as $col) {
                $pdf->Cell($col['w'], 8, $col['text'], 1, 0, 'C');
            }
            $pdf->Ln();
        }
    }
} else {
    $pdf->Cell(array_sum(array_column($header, 'w')), 10, 'No maintenance bills found.', 1, 1, 'C');
}

$pdf->Ln(5);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 8, 'Total Paid+Penalties: Rs. ' . number_format($totalAmount, 2), 0, 1, 'R');
$pdf->Cell(0, 8, 'Total Penalty Amount: Rs. ' . number_format($totalPenalty, 2), 0, 1, 'R');

$filename = 'Maintenance_Bills_Report_' . date('Ymd_His') . '.pdf';
$pdf->Output('D', $filename);

mysqli_close($conn);
?>