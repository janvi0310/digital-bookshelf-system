<?php
session_start();
include('includes/config.php');

if (!isset($_GET['bookid']) || !is_numeric($_GET['bookid'])) {
    echo "<h3>Invalid book ID.</h3>";
    exit;
}

$bookId = intval($_GET['bookid']);

// Fetch book details
$sql = "SELECT * FROM tblbooks WHERE b_id = :bookid";
$query = $dbh->prepare($sql);
$query->bindParam(':bookid', $bookId, PDO::PARAM_INT);
$query->execute();

$book = $query->fetch(PDO::FETCH_OBJ);

if (!$book) {
    echo "<h3>Book not found.</h3>";
    exit;
}

// ✅ If form submitted, insert into cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_order'])) {

    // ✅ Handle possible null BookFile
    $bookFile = $book->BookFile ?? '';

    $insert = "INSERT INTO cart 
        (BookName, CatId, AuthorId, ISBNNumber, BookPrice, BookFile, bookImage, isIssued, RegDate, UpdationDate, bookQty)
        VALUES 
        (:BookName, :CatId, :AuthorId, :ISBNNumber, :BookPrice, :BookFile, :bookImage, :isIssued, :RegDate, :UpdationDate, :bookQty)";

    $stmt = $dbh->prepare($insert);
    $stmt->bindParam(':BookName', $book->BookName);
    $stmt->bindParam(':CatId', $book->CatId);
    $stmt->bindParam(':AuthorId', $book->AuthorId);
    $stmt->bindParam(':ISBNNumber', $book->ISBNNumber);
    $stmt->bindParam(':BookPrice', $book->BookPrice);
    $stmt->bindParam(':BookFile', $bookFile); // ✅ Use the safe version
    $stmt->bindParam(':bookImage', $book->bookImage);
    $stmt->bindParam(':isIssued', $book->isIssued);
    $stmt->bindParam(':RegDate', $book->RegDate);
    $stmt->bindParam(':UpdationDate', $book->UpdationDate);
    $stmt->bindParam(':bookQty', $book->bookQty);

    if ($stmt->execute()) {
        echo "<script>alert('Book \"" . addslashes($book->BookName) . "\" order confirmed and added to cart!');</script>";
        echo "<script>setTimeout(function(){ window.location = 'bill.php?bookid=" . $bookId . "'; }, 800);</script>";
        exit;
    } else {
        echo "<h3>Error: Could not insert into cart.</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirm Book Order</title>
    <link rel="stylesheet" href="assets/css/bootstrap.css" />
    <style>
        .book-box {
            width: 60%;
            margin: 40px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 6px;
            text-align: center;
        }
        .book-box img {
            max-width: 150px;
        }
        .confirm-btn {
            margin-top: 20px;
            padding: 10px 20px;
            font-size: 16px;
        }
    </style>
</head>
<body>

<div class="book-box">
    <h2>Confirm Your Order</h2>
    <img src="admin/bookimg/<?php echo htmlentities($book->bookImage); ?>" alt="Book Image"><br><br>
    <h3><?php echo htmlentities($book->BookName); ?></h3>
    <p><strong>Author ID:</strong> <?php echo htmlentities($book->AuthorId); ?></p>
    <p><strong>Category ID:</strong> <?php echo htmlentities($book->CatId); ?></p>
    <p><strong>ISBN:</strong> <?php echo htmlentities($book->ISBNNumber); ?></p>
    <p><strong>Price:</strong> $<?php echo htmlentities($book->BookPrice); ?></p>

    <!-- ✅ Form posts to SAME file -->
    <form method="POST" action="?bookid=<?php echo $bookId; ?>">
        <input type="hidden" name="bookid" value="<?php echo $bookId; ?>">
        <button type="submit" name="confirm_order" class="btn btn-success confirm-btn">
            ✅ Confirm Order
        </button>
    </form>
</div>

</body>
</html>
