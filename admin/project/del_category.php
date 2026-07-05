<?php session_start() ?>
<html>
	<body>
		<?php
		$cn=mysqli_connect("localhost:3307","root","","project") or die("check connection");
		$category_id=$_GET['category_id'];
		$sql="delete from category where category_id='$category_id'";
		$result=mysqli_query($cn,$sql);
		$_SESSION['msg']="category deleted";
		header("Location:category.php");
	?>
</body>
</html>
