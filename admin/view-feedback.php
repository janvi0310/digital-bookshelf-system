<?php
// view-feedback.php
session_start();
//error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0) {   
    header('location:index.php');
    exit;
}

// Fetch feedback records
$sql = "SELECT f_id, name, message FROM feedback ORDER BY f_id ";
$query = $dbh->prepare($sql);
$query->execute();
$results = $query->fetchAll(PDO::FETCH_OBJ);
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>View Feedback</title>
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <link href="assets/css/style.css" rel="stylesheet" />
</head>
<body>
<?php include('includes/header.php');?>

<div class="container mt-4">
    <h2>All Feedback</h2>

    <div class="table-responsive">
        <table class="table table-bordered table-striped">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Message</th>
                </tr>
            </thead>
            <tbody>
            <?php 
            if($query->rowCount() > 0) {
                $cnt=1;
                foreach($results as $row) { ?>
                    <tr>
                        <td><?php echo htmlentities($cnt); ?></td>
                        <td><?php echo htmlentities($row->name); ?></td>
                        <td><?php echo htmlentities($row->message); ?></td>
                        <!--<td><?php //echo htmlentities($row->created_at); ?></td>-->
                    </tr>
            <?php $cnt++; }
            } else { ?>
                <tr>
                    <td colspan="4" class="text-center">No feedback found.</td>
                </tr>
            <?php } ?>
            </tbody>
        </table>
    </div>
</div>

<?php include('includes/footer.php');?>

<script src="assets/js/jquery-1.10.2.js"></script>
<script src="assets/js/bootstrap.js"></script>
<script src="assets/js/custom.js"></script>
</body>
</html>
