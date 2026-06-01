<?php
// feedback.php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0) {   
    header('location:index.php');
    exit;
}

if (isset($_POST['submit'])) {
    $name = trim($_POST['name']);
    $message = trim($_POST['message']);

    if (!empty($name) && !empty($message)) {
        $sql = "INSERT INTO feedback (name, message) VALUES (:nm, :msg)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':nm', $name, PDO::PARAM_STR);
        $query->bindParam(':msg', $message, PDO::PARAM_STR);
        $query->execute();
        $lastInsertId = $dbh->lastInsertId();

        if ($lastInsertId) {
            $_SESSION['msg'] = "✅ Thank you! Feedback saved.";
        } else {
            $_SESSION['error'] = "⚠️ Something went wrong. Please try again.";
        }
    } else {
        $_SESSION['error'] = "⚠️ Please fill all fields.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Feedback</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
<?php include('includes/header.php');?>

<div class="container mt-4">
    <h2>Feedback Form</h2>

    <?php if(!empty($_SESSION['msg'])) { ?>
        <div class="alert alert-success"><?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?></div>
    <?php } else if(!empty($_SESSION['error'])) { ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php } ?>

    <div class="panel-body">
        <form method="post" action="#">
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Message:</label>
                <textarea name="message" rows="5" class="form-control" required></textarea>
            </div>

            <button type="submit" name="submit" class="btn btn-primary">Send Feedback</button>
			
        </form>
    </div>
</div>

<?php include('includes/footer.php'); ?>

<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/custom.js"></script>
</body>
</html>
