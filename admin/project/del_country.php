<?php session_start() ?>
<html>
	<body>
		<?php
		$cn=mysqli_connect("localhost:3307","root","","project") or die("check connection");
		$country_id=$_GET['country_id'];
		$sql="delete from country where country_id='$country_id'";
		$result=mysqli_query($cn,$sql);
		$_SESSION['msg']="country deleted";
		header("Location:country.php");
	?>
</body>
</html>
