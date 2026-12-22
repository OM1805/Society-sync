<?php
require_once("../database/connection.php");
require_once("../session/session_start.php");
require_once("../session/session_check.php");
require_once(__DIR__ . "/../pdf maker/fpdf186/fpdf.php");

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    die('Invalid event id');
}

$sql = "SELECT events.id, events.title, events.description, events.start_date, events.end_date, events.location, events.category,
               user.name AS user_name, flats.flat_number, flats.block_number
        FROM events
        INNER JOIN allotments ON events.flat_id = allotments.flat_id
        INNER JOIN user ON allotments.user_id = user.id
        INNER JOIN flats ON allotments.flat_id = flats.id
        WHERE events.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
$stmt->execute();
$result = $stmt->get_result();
$event = $result->fetch_assoc();

if (!$event) {
    die('Event not found');
}

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 18);
$pdf->Cell(0, 10, 'Event Certificate', 0, 1, 'C');
$pdf->Ln(10);

$pdf->SetFont('Arial', '', 12);
$pdf->Cell(50, 10, 'Event ID:', 0, 0);
$pdf->Cell(0, 10, $event['id'], 0, 1);
$pdf->Cell(50, 10, 'User Name:', 0, 0);
$pdf->Cell(0, 10, $event['user_name'], 0, 1);
$pdf->Cell(50, 10, 'Flat Number:', 0, 0);
$pdf->Cell(0, 10, $event['flat_number'] . ($event['block_number'] ? ' - ' . $event['block_number'] : ''), 0, 1);
$pdf->Cell(50, 10, 'Title:', 0, 0);
$pdf->Cell(0, 10, $event['title'] ?: '-', 0, 1);
$pdf->Cell(50, 10, 'Category:', 0, 0);
$pdf->Cell(0, 10, $event['category'] ?: '-', 0, 1);
$pdf->Cell(50, 10, 'Location:', 0, 0);
$pdf->Cell(0, 10, $event['location'] ?: '-', 0, 1);
$pdf->Ln(5);
$pdf->MultiCell(0, 8, 'Event Details: ' . ($event['description'] ?: '-'));
$pdf->Ln(5);
$pdf->Cell(50, 10, 'Start Date:', 0, 0);
$pdf->Cell(0, 10, date('Y-m-d H:i:s', strtotime($event['start_date'])), 0, 1);
$pdf->Cell(50, 10, 'End Date:', 0, 0);
$pdf->Cell(0, 10, date('Y-m-d H:i:s', strtotime($event['end_date'])), 0, 1);

$pdf->Ln(15);
$pdf->Cell(0, 10, 'Authorized by Society Management', 0, 1, 'C');

$filename = 'Event_Certificate_' . $event['id'] . '.pdf';
header('Content-Type: application/pdf');
header('Content-Disposition: attachment; filename="' . $filename . '"');
$pdf->Output('D', $filename);
