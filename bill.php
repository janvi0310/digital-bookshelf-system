<?php
session_start();
include('includes/config.php');
//require('fpdf.php');

if (!isset($_GET['bookid']) || !is_numeric($_GET['bookid'])) {
    echo "<h3>Invalid book ID.</h3>";
    exit;
}

$bookId = intval($_GET['bookid']);

// Fetch book details from cart
$sql = "SELECT * FROM cart WHERE ISBNNumber = (
            SELECT ISBNNumber FROM tblbooks WHERE b_id = :bookid
        ) ORDER BY id DESC LIMIT 1";
$query = $dbh->prepare($sql);
$query->bindParam(':bookid', $bookId, PDO::PARAM_INT);
$query->execute();
$cartItem = $query->fetch(PDO::FETCH_OBJ);

if (!$cartItem) {
    echo "<h3>No bill found for this book (not in cart).</h3>";
    exit;
}

// Generate PDF if requested
if (isset($_POST['generate_pdf'])) {
    $pdf = new FPDF();
    $pdf->AddPage();

    // ✅ Use built-in font: Arial instead of Helvetica
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->Cell(0, 10, 'Book Order Bill', 0, 1, 'C');
    $pdf->Ln(10);

    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(50, 10, 'Book Name:', 0, 0);
    $pdf->Cell(0, 10, $cartItem->BookName, 0, 1);

    $pdf->Cell(50, 10, 'ISBN:', 0, 0);
    $pdf->Cell(0, 10, $cartItem->ISBNNumber, 0, 1);

    $pdf->Cell(50, 10, 'Price:', 0, 0);
    $pdf->Cell(0, 10, '$' . $cartItem->BookPrice, 0, 1);

    $pdf->Cell(50, 10, 'Quantity:', 0, 0);
    $pdf->Cell(0, 10, $cartItem->bookQty, 0, 1);

    $pdf->Cell(50, 10, 'Date:', 0, 0);
    $pdf->Cell(0, 10, $cartItem->RegDate, 0, 1);

    // Add book image if it exists
    if (!empty($cartItem->bookImage) && file_exists('admin/bookimg/' . $cartItem->bookImage)) {
        $pdf->Ln(10);
        $pdf->Image('admin/bookimg/' . $cartItem->bookImage, 80, $pdf->GetY() + 10, 50);
    }

    $pdf->Ln(15);
    $pdf->Cell(0, 10, 'Thank you for your order!', 0, 1, 'C');

    $pdf->Output('D', 'Book_Bill_' . $cartItem->id . '.pdf'); // force download
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Bill</title>
    <link rel="stylesheet" href="assets/css/bootstrap.css" />
    <style>
        .bill-box {
            width: 60%;
            margin: 40px auto;
            padding: 20px;
            border: 2px solid #333;
            border-radius: 6px;
            text-align: left;
        }
        .bill-header {
            text-align: center;
            margin-bottom: 20px;
        }
        .bill-header h2 {
            margin: 0;
        }
        .bill-item {
            margin: 10px 0;
        }
        .bill-footer {
            margin-top: 20px;
            text-align: center;
            font-weight: bold;
        }
        .bill-box img {
            max-width: 120px;
            margin-top: 10px;
        }
        .pdf-btn {
            margin-top: 20px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="bill-box">
    <div class="bill-header">
        <h2>Book Order Bill</h2>
        <hr>
    </div>

    <div class="bill-item"><strong>Book Name:</strong> <?php echo htmlentities($cartItem->BookName); ?></div>
    <div class="bill-item"><strong>ISBN:</strong> <?php echo htmlentities($cartItem->ISBNNumber); ?></div>
    <div class="bill-item"><strong>Price:</strong> $<?php echo htmlentities($cartItem->BookPrice); ?></div>
    <div class="bill-item"><strong>Quantity:</strong> <?php echo htmlentities($cartItem->bookQty); ?></div>
    <div class="bill-item"><strong>Date:</strong> <?php echo htmlentities($cartItem->RegDate); ?></div>

    <?php if (!empty($cartItem->bookImage)) { ?>
        <div class="bill-item">
            <img src="admin/bookimg/<?php echo htmlentities($cartItem->bookImage); ?>" alt="Book Image">
        </div>
    <?php } ?>

    <div class="bill-footer">
        ✅ Thank you for your order!
    </div>

    <!--<form method="POST" class="pdf-btn">
        <input type="hidden" name="bookid" value="<?php echo $bookId; ?>">
        <button type="submit" name="generate_pdf" class="btn btn-primary">📄 Generate PDF Bill</button>
    </form>-->
</div>

</body>
</html>
