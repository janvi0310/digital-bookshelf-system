<?php
session_start();
include('includes/config.php');

if (isset($_GET['bookid'])) {
    $id = intval($_GET['bookid']);

    // Fetch file name from DB
    $sql = "SELECT pdf_file FROM tblbooks WHERE b_id=:id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':id', $id, PDO::PARAM_INT);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_OBJ);

    if ($result && !empty($result->pdf_file)) {
        // Path to file (assuming files are inside /library/pdfs folder)
        $file = __DIR__ . "/admin/pdfs/" . $result->pdf_file;

        if (file_exists($file)) {
            // Clear any previous output
            if (ob_get_length()) ob_end_clean();

            // Send headers to force download
            header('Content-Description: File Transfer');
            header('Content-Type: application/octet-stream');
            header('Content-Disposition: attachment; filename="'.basename($file).'"');
            header('Expires: 0');
            header('Cache-Control: must-revalidate');
            header('Pragma: public');
            header('Content-Length: ' . filesize($file));
            flush();
            readfile($file);
            exit;
        } else {
            echo "❌ File not found in folder!";
        }
    } else {
        echo "⚠️ No file linked with this book in DB.";
    }
} else {
    echo "⚠️ Invalid request!";
}
?>
