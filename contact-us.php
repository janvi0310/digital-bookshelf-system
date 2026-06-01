<?php
session_start();
error_reporting(0);
?>
<?php include('includes/header.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
	<!-- BOOTSTRAP STYLES -->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />

    <!-- FONT AWESOME STYLES -->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />

    <!-- CUSTOM STYLE (your own CSS file) -->
    <link href="assets/css/style.css" rel="stylesheet" />
	
    <title>Contact Us - District Library Amreli</title>
    <!--<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">-->
    <style>
        body {
            background-color: #f8f9fa;
        }
		.library-img {
			width: 400px;          
			height: 250px;         
			object-fit: cover;     
			border-radius: 20px;
			margin: 10px;
			box-shadow: 0 2px 8px rgba(0,0,0,0.2);
		}
		.image-row {
			display: flex;
			justify-content: center; 
			align-items: center;
			gap: 20px; 
			flex-wrap: wrap; 
		}
        .contact-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4 text-center">📚 District Library Amreli</h2>

    <!-- Library Image -->
    <div class="text-center">
        
    </div>

    <!-- Contact Information -->
    <div class="image-row">
    <img src="admin/bookimg/library.jpg" class="library-img" alt="Library Image 1">
    <img src="admin/bookimg/library2.jpg" class="library-img" alt="Library Image 2">
	</div><br>
	<div class="contact-box">
        <h4>Contact Information</h4><br>
        <p>
            <center>📍 District Library, Amreli, Gujarat - 365601</center> <br>
            <center>📞 Phone: +91-12345-67890</center> <br>
            <center>📧 Email: info@amrelilibrary.in</center>
        </p>
		<br>
    </div>
</div>
<br>
<br>
</body>
</html>
<?php include('includes/footer.php'); ?>