<?php session_start() ?>
<html>
	<body>
		<?php
		$cn=mysqli_connect("localhost:3307","root","","project") or die("check connection");
		$product_name=$_POST['product_name'];
        $product_size=$_POST['product_size'];
        $product_quantity=$_POST['product_quantity'];
        $category_id=$_POST['category_id'];
        $product_price=$_POST['product_price'];
		$Movie_image = $_FILES['file']['name'];
		
		if(isset($_FILES['file']))
		{
			$targetfile="../images/".$_FILES['file']['name'];
			$exe=strtolower(pathinfo($_FILES['file']['name'], PATHINFO_EXTENSION));
			$flag=0;
			
			if($exe == "png" || $exe == "jpg" || $exe == "jpeg")
			{
				$flag=0;
				if(file_exists($targetfile))
				{
					echo json_encode(["error" => "the file already exists.\nData Inserted."]);
					$flag = 1;
				}		
			}
			else
			{
				echo json_encode(["msg" => "Only png, jpg, jpeg Files are allowed."]);
				$flag=1;
			}
			if($flag==0)
			{
				move_uploaded_file($_FILES['file']['tmp_name'], $targetfile);
				echo json_encode(["msg" => "Data Inserted."]);
			}
		}
	
		$sql="INSERT INTO product(product_name,product_size,product_quantity,category_id,product_price) VALUES('$product_name','$product_size','$product_quantity','$category_id','$product_price')";
		$result=mysqli_query($cn,$sql);

		$sql="select max(product_id) AS max from product";
		$result=mysqli_query($cn,$sql);
		$res = mysqli_fetch_array( $result);
		$highestValue = $res['max'];
		echo $highestValue;
		
		$sql="insert into product_image(product_id,product_img) values ('$highestValue','$Movie_image')";
		$result=mysqli_query($cn,$sql);
	
		$_SESSION['msg']="product inserted";
		header("Location:product.php");
	?>
	</body>
</html>
