<?php  
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// DB credentials
$host = 'localhost';
$db   = 'library';
$user = 'root';
$pass = '';

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Handle file upload
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['pdf_file'])) {
    $title = $_POST['title'];
    $file = $_FILES['pdf_file'];

    if ($file['type'] === 'application/pdf') {
        $uploadDir = 'pdfs/';
        $uniqueName = time() . '_' . basename($file['name']);
        $targetPath = $uploadDir . $uniqueName;

        // Ensure directory exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        if (move_uploaded_file($file['tmp_name'], $targetPath)) {
            $stmt = $conn->prepare("INSERT INTO tblbooks (title, pdf_file) VALUES (?, ?)");
            if ($stmt) {
                $stmt->bind_param("ss", $title, $targetPath);
                if ($stmt->execute()) {
                    $message = "✅ PDF uploaded and saved to database.";
                } else {
                    $message = "❌ Failed to insert into database: " . $stmt->error;
                }
            }
        }
    }
} 

// Fetch list of PDFs
$id = intval($_GET['b_id'] ?? 0);
$result = $conn->query("SELECT title, file_path FROM pdf_files WHERE b_id=$id");
    
?>

<?php if (!empty($pdfs)): ?>
    <h3>Uploaded PDFs</h3>
            <?php foreach ($pdfs as $pdf): ?>
                <tr>
                    <td><?= $pdf['b_id'] ?></td>
                    <td><?= htmlspecialchars($pdf['title']) ?></td>
                    <td><a class="read-btn" href="<?= htmlspecialchars($pdf['b_id']) ?>" target="_blank">Read</a></td>
                </tr>
            <?php endforeach; ?>
        
<?php endif; ?>