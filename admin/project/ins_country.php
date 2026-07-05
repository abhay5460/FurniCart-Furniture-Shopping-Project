<?php session_start() ?>
<html>
	<body>
		<?php
		$cn=mysqli_connect("localhost:3307","root","","project") or die("check connection");
		$country_name=$_POST['country_name'];
		$sql="insert into country (country_name)values ('$country_name')";
		$result=mysqli_query($cn,$sql);
		$_SESSION['msg']="country inserted";
		header("Location:country.php");
	?>
</body>
</html>
