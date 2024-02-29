<?php
require('fpdf186\fpdf.php');
include("../database/connection.php");

// Fetch data from database
$sql = "SELECT * FROM expenses";
$result = mysqli_query($conn, $sql);
$data = array();
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

// Create new PDF document
$pdf = new FPDF();
$pdf->AddPage();

// Set font
$pdf->SetFont('Arial', 'B', 16);

// Title
$pdf->Cell(0, 10, 'Expenses', 0, 1, 'C');

// Date and time of generation
date_default_timezone_set('Asia/Kolkata'); // replace with your timezone
$pdf->SetFont('Arial', '', 12);
$pdf->Cell(0, 10, 'Generated on: ' . date('Y-m-d H:i:s'), 0, 1, 'C');

// Column headers
$pdf->SetFont('Arial', 'B', 12);
$x = $pdf->GetX();
$y = $pdf->GetY();
$headers = array('No', 'Date', 'Category', 'Pay to', 'Amount', 'Method', 'Payee');
$pdf->Cell(8, 7, $headers[0], 1, 0, 'C'); // Set the width of the "id" cell to 20
$pdf->Cell(20, 7, $headers[1], 1, 0, 'C'); // Set the width of the "date" cell to 20
$pdf->Cell(25, 7, $headers[2], 1, 0, 'C'); // Set the width of the "category" cell to 20
$pdf->Cell(47, 7, $headers[3], 1, 0, 'C'); // Set the width of the "description" cell to 20
$pdf->Cell(25, 7, $headers[4], 1, 0, 'C'); // Set the width of the "amount" cell to 20
$pdf->Cell(20, 7, $headers[5], 1, 0, 'C'); // Set the width of the "payment_method" cell to 20
$pdf->Cell(45, 7, $headers[6], 1, 0, 'C'); // Set the width of the "payee" cell to 20
$pdf->Ln();

// Data
$pdf->SetFont('Arial', '', 10);
foreach($data as $row) {
    $pdf->Cell(8, 6, $row["id"], 1, 0, 'L'); // Set the width of the "id" cell to 20
    $pdf->Cell(20, 6, $row["date"], 1, 0, 'L');
    $pdf->Cell(25, 6, $row["category"], 1, 0, 'L');
    $pdf->Cell(47, 6, $row["description"], 1, 0, 'L');
    $pdf->Cell(25, 6, $row["amount"], 1, 0, 'L');
    $pdf->Cell(20, 6, $row["payment_method"], 1, 0, 'L');
    $pdf->Cell(45, 6, $row["payee"], 1, 0, 'L');
    $pdf->Ln();
}

// Output PDF
$pdf->Output();
?>