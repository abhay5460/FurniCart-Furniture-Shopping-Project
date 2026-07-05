<?php session_start() ?>
<html>
	<body>
		<?php
		$cn=mysqli_connect("localhost:3307","root","","project") or die("check connection");
		$state_name=$_POST['state_name'];
		$country_id=$_POST['country_id'];
		
		$sql="insert into state(state_name,country_id)
		values ('$state_name','$country_id')";
		$result=mysqli_query($cn,$sql);
		$_SESSION['msg']="state inserted";
		header("Location:state.php");
	?>
</body>
</html>
