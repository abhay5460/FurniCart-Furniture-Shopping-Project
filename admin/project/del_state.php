<?php session_start() ?>
<html>
	<body>
		<?php
		$cn=mysqli_connect("localhost:3307","root","","project") or die("check connection");
		$state_id=$_GET['state_id'];
		$sql="delete from state where state_id='$state_id'";
		$result=mysqli_query($cn,$sql);
		$_SESSION['msg']="state deleted";
		header("Location:state.php");
	?>
</body>
</html>
