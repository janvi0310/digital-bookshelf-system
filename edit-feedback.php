<?php
// feedback.php
session_start();
error_reporting(0);
include('includes/config.php');

if(strlen($_SESSION['alogin'])==0)
{   
    header('location:index.php');
    exit;
}

if (isset($_POST['update'])) 
{
	$name = trim($_POST['name']);
    $message = trim($_POST['message']);
	$f_id=intval($_GET['f_id']);
	
	$sql="update fedback set name=:name,message=:message where f_id=:f_id";
	$query = $dbh->prepare($sql);
	$query->bindParam(':name',$name,PDO::PARAM_STR);
	$query->bindParam(':message',$message,PDO::PARAM_STR);
	$query->bindParam(':f_id',$f_id,PDO::PARAM_STR);
	$query->execute();
	if ($query->execute())
	{
		$_SESSION['updatemsg']="Feedback updated successfully";
	}
	else
	{
		$_SESSION['error']="error";
	}
	//header('location:manage-categories.php');
}
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1" />
    <meta name="description" content="" />
    <meta name="author" content="" />
    <title>Online Library Management System | Edit Categories</title>
    <!-- BOOTSTRAP CORE STYLE  -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
    <!-- FONT AWESOME STYLE  -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
    <!-- CUSTOM STYLE  -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <!-- GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />

</head>
<body>
<?php include('includes/header.php');?>
<!-- MENU SECTION END-->
    
							
	<div class="container mt-4">
    <h2>Edit Feedback</h2>

    <?php if(!empty($_SESSION['updatemsg'])) { ?>
        <div class="alert alert-success"><?php echo $_SESSION['updatemsg']; unset($_SESSION['updatemsg']); ?></div>
    <?php } else if(!empty($_SESSION['error'])) { ?>
        <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php } ?>

    <div class="panel-body">
        <form method="post" action="feedback.php">
            <div class="form-group">
                <label>Name:</label>
                <input type="text" name="name" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Message:</label>
                <textarea name="message" rows="5" class="form-control" required></textarea>
            </div>

            <button type="submit" name="update" class="btn btn-primary">Edit Feedback</button>
			
        </form>
    </div>
</div>
	
<?php include('includes/footer.php');?>
      <!-- FOOTER SECTION END-->
    <!-- JAVASCRIPT FILES PLACED AT THE BOTTOM TO REDUCE THE LOADING TIME  -->
    <!-- CORE JQUERY  -->
    <script src="assets/js/jquery-1.10.2.js"></script>
    <!-- BOOTSTRAP SCRIPTS  -->
    <script src="assets/js/bootstrap.js"></script>
      <!-- CUSTOM SCRIPTS  -->
    <script src="assets/js/custom.js"></script>
	
</body>
</html>