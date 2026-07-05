
<?php session_start() ?>
<html>
	<body>
		<?php
		$cn=mysqli_connect("localhost:3307","root","","project") or die("check connection");
		$city_name=$_POST['city_name'];
		$state_id=$_POST['state_id'];
		
		$sql="insert into city(city_name,state_id)
		values ('$city_name','$state_id')";
		$result=mysqli_query($cn,$sql);
		$_SESSION['msg']="state inserted";
		header("Location:city.php");
	?>
</body>
</html>

