<?php
ob_start();
error_reporting(0);
require('fpdf186/fpdf.php');

if (!is_dir('upload')) {
    mkdir('upload', 0777, true);
}

$name = $_POST['name'] ?? '';
$email = $_POST['email'] ?? '';
$phone = $_POST['phone'] ?? '';
$address = $_POST['address'] ?? '';
$summary = $_POST['summary'] ?? '';
$education = $_POST['education'] ?? '';
$experience = $_POST['experience'] ?? '';
$skills = $_POST['skills'] ?? '';
$template = $_POST['template'] ?? 'classic';


$profile_picture = "";
if (isset($_FILES['profile_picture']) && $_FILES['profile_picture']['error'] == 0) {
    $upload_dir = "upload/";
    $file_name = basename($_FILES['profile_picture']['name']);
    $target_file = $upload_dir . $file_name;
    move_uploaded_file($_FILES['profile_picture']['tmp_name'], $target_file);
    $profile_picture = $target_file;
}

// ------------------------------------------
// CLASSIC TEMPLATE (default FPDF design)
// ------------------------------------------
class ClassicPDF extends FPDF {
    function Header() {
        global $profile_picture, $name, $email, $phone, $address;
        $this->SetFillColor(240, 248, 255); // Alice Blue
    $this->Rect(0, 0, 210, 297, 'F');
        if (!empty($profile_picture)) {
            $this->Image($profile_picture, 10, 10, 25);
            $this->SetXY(10, 40);
        }
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, $name, 0, 1, 'L');
        $this->SetFont('Arial', '', 12);
        $this->Cell(0, 10, "Email: " . $email, 0, 1);
        $this->Cell(0, 10, "Phone: " . $phone, 0, 1);
        $this->Cell(0, 10, "Address: " . $address, 0, 1);
        $this->Ln(5);
    }

    function addTitle($title) {
        $this->SetFont('Arial', 'B', 13);
        $this->SetTextColor(0, 0, 128);
        $this->Cell(0, 8, strtoupper($title), 0, 1, 'L');
        $this->Ln(2);
    }

    function addContent($content) {
        $this->SetFont('Arial', '', 11);
        $this->SetTextColor(0, 0, 0);
        $this->MultiCell(0, 6, $content);
        $this->Ln(3);
    }
}

// ------------------------------------------
// MODERN TEMPLATE (colored header bar)
// ------------------------------------------
class ModernPDF extends FPDF {
    function Header() {
        global $name, $email, $phone, $address, $profile_picture;
        $this->SetFillColor(255, 255, 255); // white
    $this->Rect(0, 0, 210, 297, 'F');

        // Colored header
        $this->SetFillColor(30, 144, 255);
        $this->Rect(0, 0, 210, 40, 'F');
        if (!empty($profile_picture)) {
            $this->Image($profile_picture, 10, 8, 25);
        }
        $this->SetXY(40, 10);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, $name, 0, 1, 'L');
        $this->SetFont('Arial', '', 12);
        $this->Cell(0, 8, "Email: $email | Phone: $phone", 0, 1, 'L');
        $this->Cell(0, 8, "Address: $address", 0, 1, 'L');
        $this->Ln(15);
        $this->SetTextColor(0, 0, 0);
    }

    function addTitle($title) {
        $this->SetFont('Arial', 'B', 13);
        $this->SetTextColor(30, 144, 255);
        $this->Cell(0, 8, $title, 0, 1, 'L');
        $this->Ln(2);
    }

    function addContent($content) {
        $this->SetFont('Arial', '', 11);
        $this->SetTextColor(0, 0, 0);
        $this->MultiCell(0, 6, $content);
        $this->Ln(3);
    }
}

// ------------------------------------------
// MINIMAL TEMPLATE (clean & simple)
// ------------------------------------------
class MinimalPDF extends FPDF {
    function Header() {
        global $name, $email, $phone, $address;
         $this->SetFillColor(255, 255, 255);
    $this->Rect(0, 0, 210, 297, 'F');

    // Light gray name bar
    $this->SetFillColor(230, 230, 230);
    $this->Rect(0, 0, 210, 25, 'F');
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, $name, 0, 1, 'C');
        $this->SetFont('Arial', '', 11);
        $this->Cell(0, 8, "$email | $phone", 0, 1, 'C');
        $this->Cell(0, 8, $address, 0, 1, 'C');
        $this->Ln(10);
    }

    function addTitle($title) {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 8, $title, 0, 1, 'C');
        $this->Ln(1);
    }

    function addContent($content) {
        $this->SetFont('Arial', '', 10);
        $this->MultiCell(0, 6, $content, 0, 'C');
        $this->Ln(3);
    }
}

// Select template
if ($template == "modern") {
    $pdf = new ModernPDF();
} elseif ($template == "minimal") {
    $pdf = new MinimalPDF();
} else {
    $pdf = new ClassicPDF();
}

$pdf->AddPage();

// Add content
$pdf->addTitle("Profile Summary");
$pdf->addContent($summary);

$pdf->addTitle("Education");
$pdf->addContent($education);

$pdf->addTitle("Experience");
$pdf->addContent($experience);

$pdf->addTitle("Skills");
$pdf->addContent($skills);

$pdf->Output();
ob_end_flush();
?>
