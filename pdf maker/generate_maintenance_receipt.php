<?php
require('fpdf186/fpdf.php');
include(__DIR__ . "/../database/connection.php");

if (!isset($_GET['bill_id'])) {
    die("Bill ID not provided");
}

$bill_id = $_GET['bill_id'];

// Fetch bill data
$sql = "SELECT b.*, u.name, CONCAT(f.block_number, '-', f.flat_number) AS flat_block
        FROM bills b
        JOIN flats f ON b.flat_id = f.id
        JOIN allotments a ON f.id = a.flat_id
        JOIN user u ON a.user_id = u.id
        WHERE b.id = ? AND b.category = 'Maintenance'";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $bill_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) == 0) {
    die("Bill not found");
}

$bill = mysqli_fetch_assoc($result);

// Fetch chairman name (admin user)
$chairman_sql = "SELECT name FROM user WHERE role = 'admin' LIMIT 1";
$chairman_result = mysqli_query($conn, $chairman_sql);
$chairman_row = mysqli_fetch_assoc($chairman_result);
$chairman_name = $chairman_row ? $chairman_row['name'] : 'Chairman';

// Create new PDF document
$pdf = new FPDF();
$pdf->AddPage();

// Set font
$pdf->SetFont('Arial', 'B', 20);

// Title
$pdf->Cell(0, 20, 'Maintenance Payment Receipt', 0, 1, 'C');

// Line break
$pdf->Ln(10);

// Set font for content
$pdf->SetFont('Arial', '', 12);

// Receipt details
$pdf->Cell(50, 10, 'Receipt No:', 0, 0);
$pdf->Cell(0, 10, 'MR-' . str_pad($bill['id'], 6, '0', STR_PAD_LEFT), 0, 1);

$pdf->Cell(50, 10, 'Date:', 0, 0);
$pdf->Cell(0, 10, date('Y-m-d'), 0, 1);

$pdf->Ln(10);

// Payee details
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Payee Details', 0, 1);
$pdf->SetFont('Arial', '', 12);

$pdf->Cell(50, 10, 'Name:', 0, 0);
$pdf->Cell(0, 10, $bill['name'], 0, 1);

$pdf->Cell(50, 10, 'Flat Number:', 0, 0);
$pdf->Cell(0, 10, $bill['flat_block'], 0, 1);

$pdf->Ln(10);

// Payment details
$pdf->SetFont('Arial', 'B', 14);
$pdf->Cell(0, 10, 'Payment Details', 0, 1);
$pdf->SetFont('Arial', '', 12);

$pdf->Cell(50, 10, 'Amount:', 0, 0);
$pdf->Cell(0, 10, 'Rs. ' . number_format($bill['amount'], 2), 0, 1);

$pdf->Cell(50, 10, 'Payment Date:', 0, 0);
$pdf->Cell(0, 10, $bill['paid_date'] ? $bill['paid_date'] : 'N/A', 0, 1);

$pdf->Cell(50, 10, 'Due Date:', 0, 0);
$pdf->Cell(0, 10, $bill['due_date'], 0, 1);

$pdf->Cell(50, 10, 'Status:', 0, 0);
$pdf->Cell(0, 10, ucfirst($bill['status']), 0, 1);

// Calculate total amount
$total_amount = $bill['amount'];
$has_penalty = false;

if ($bill['status'] == 'paid' && $bill['paid_date'] && $bill['due_date']) {
    if (strtotime($bill['paid_date']) > strtotime($bill['due_date'])) {
        $has_penalty = true;
        $pdf->Cell(50, 10, 'Late Fee:', 0, 0);
        $pdf->Cell(0, 10, 'Rs. 500.00', 0, 1);
        $total_amount += 500;
    }
}

$pdf->Cell(50, 10, 'Total Amount:', 0, 0);
$pdf->Cell(0, 10, 'Rs. ' . number_format($total_amount, 2), 0, 1);

$pdf->Ln(20);

// Chairman signature
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Chairman Signature', 0, 1, 'R');
$pdf->Ln(5);
$pdf->Cell(0, 10, '___________________________', 0, 1, 'R');
$pdf->SetFont('Arial', '', 10);
$pdf->Cell(0, 10, $chairman_name, 0, 1, 'R');
$pdf->Cell(0, 10, 'Chairman, Society Management', 0, 1, 'R');

// Footer
$pdf->Ln(20);
$pdf->SetFont('Arial', 'I', 8);
$pdf->Cell(0, 5, 'This is a computer generated receipt. No signature required.', 0, 1, 'C');

// Output PDF
$filename = 'Maintenance_Receipt_' . $bill['flat_block'] . '_' . date('Y-m-d') . '.pdf';
$pdf->Output('D', $filename);

mysqli_stmt_close($stmt);
mysqli_close($conn);
?>