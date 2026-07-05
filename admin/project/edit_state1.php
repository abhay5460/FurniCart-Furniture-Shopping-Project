<?php session_start() ?>
<html>
	<body>
		<?php
		$cn=mysqli_connect("localhost:3307","root","","project") or die("check connection");
		$state_id=$_POST['state_id'];
		$state_name=$_POST['state_name'];
		$country_id=$_POST['country_id'];
		
		
		$sql="update state set state_name='$state_name',country_id='$country_id'
		where state_id='$state_id'";
		$result=mysqli_query($cn,$sql);
		$_SESSION['msg']="state updated";
		header("Location:state.php");
	?>
</body> 
</html>
