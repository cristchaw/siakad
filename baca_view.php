<?php  
  session_start();	
  error_reporting(0);
  include "config/koneksi.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="utf-8" />
	<title>	POLITEKNIK PRESTASI PRIMA </title>
	<link rel="stylesheet" type="text/css" href="style/reset.css" />
	<link rel="stylesheet" type="text/css" href="style/style.css" />
	<link rel="stylesheet" type="text/css" href="style/media-queries.css" />
	<link rel="stylesheet" type="text/css" href="style/colom.css">
	<link rel="stylesheet" type="text/css" href="style/slider.css">
	<link rel="stylesheet" type="text/css" href="style/style_slider.css">
	<link rel="stylesheet" type="text/css" href="style/menu.css">
	<link rel="stylesheet" type="text/css" href="style/paging.css">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="shortcut icon" href="images/favicon.ico">

</head>

<body id="home">

	<div id="navigasi">
		<div class="menu-kiri">
			<a href="home"><strong> POLITEKNIK PRESTASI PRIMA </strong></a>
		</div>
       	<ul>
          	<li class="current"><a href="home#">Home</a></li>
            <?php 
			if (!$_SESSION['namauser'] == ''){
				echo "
            			<li><a href=logout.php>Logout</a></li>
					  ";
			}else{
				echo "
			            <li><a href=login.html>Login</a></li>";
			}
			
		?>
        </ul>
        
    </div><!-- End Navigasi -->
<div class="clearfix"></div>

<div>
	<div class="cycle-slideshow">
		<span class="cycle-prev">&#9001;</span> <!-- Untuk membuat tanda panah di kiri slider -->
		<span class="cycle-next">&#9002;</span> <!-- Untuk membuat tanda panah di kanan slider -->
		<span class="cycle-pager"></span>  <!-- Untuk membuat tanda bulat atau link pada slider -->
		<img class="slide" src="images/slide1.png" alt="Gambar Pertama">
		<img class="slide" src="images/slide2.jpg" alt="Gambar Kedua">
		<img class="slide" src="images/slide3.jpg" alt="Gambar Ketiga">
	</div>
</div>
	

	<nav>
  		<ul>
		    <li><a href="guru">Guru</a><li>
		    <li><a href="">Fasilitas</a><li>
		    <li><a href="learning">E-Learning</a><li>
  		</ul>
	</nav>

	<div class="clearfix"></div>

	<div id="wrapper"> 
		<!-- End Header-->
		<section id="main-content">
			
			<?php
                if (empty($_GET['link'])) {
                    include "kiri.php";
                } else {
                    include($_GET['link']);
                }                     
            ?> 

			 <!-- END Latest -->
			<div class="clearfix"></div>
			
		</section>	

	</div> <!-- END Wrapper -->
	<div class="head">
		<div class="foot">
			<h3>Alamat POLITEKNIK</h3><br>
			<p>Jl. Setu Cipayung No.89, RT.009/RW.05, Kel. Bambu Apus, kec. Cipayung, Kota Jakarta Timur. </p>
			<p>No. Telp : 0813 8000 8079</p>
			<p>Kode Pos : 13890</p>
			<p>Email : admin@prestasiprima.ac.id</p>
		</div>

		<div class="foot_right">
			<h3>Social Media</h3><br>
			<a href=""> <div class="google"></div></a>
			<a href=""> <div class="twitter"></div></a>
			<a href=""> <div class="fb"></div></a><br><br>
			<p>Website : <a href="https://prestasiprima.ac.id/#">www.prestasiprima.ac.id</a></p>

		</div>
	</div>
<div class="clearfix"></div>
	<div class="head">
		<footer>
			<p style="font-weight:bold; color:blue;">&copy; 2024 - POLITEKNIK PRESTASI PRIMA </p>
		</footer>
	</div>
	
</body>
<script type="text/javascript" src="js/jQuery-2.1.4.min.js"></script>
	<script type="text/javascript" src="js/jquery.cycle2.min.js"></script>
</html>