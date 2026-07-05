<?php session_start() ?>
<html>
	<body>
		<?php
		$cn=mysqli_connect("localhost:3307","root","","project") or die("check connection");
		$category_id=$_POST['category_id'];
		$category_name=$_POST['category_name'];
		$sql="update category set category_name='$category_name' where category_id=$category_id";
		$result=mysqli_query($cn,$sql);
		$_SESSION['msg']="category updated";
		header("Location:category.php");
	?>
</body>
</html>
