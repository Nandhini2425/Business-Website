<html>
<title>view</title>
<head>

<style>
table {
  border-collapse: collapse;
  width: 100%;
}

td {
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #D6EEEE;
}
</style>

</head>
<body>
<h1 align="center">FEEDBACK FORM DETAILS</h1><br><br>
<img src="images\img\fimg.jpg" alt="w11" width="100%" height="500px">
<br></br>
<h1 align="center">WELCOME TO FEEDBACK FORM DETAILS</h1>
<br></br>
<table class="table">
<tr>
<td align="center" width="70"><b>UNAME</b></td>
<td align="center" width="70"><b>EMAIL</b></td>
<td align="center" width="70"><b>PHONE</b></td>
<td align="center" width="70"><b>SATISFY</b></td>
<td align="center" width="70"><b>MSG</b></td>
</tr>

<?php


$con=mysqli_connect("localhost","root","","details1")or die(mysql_error());

		
$sql=mysqli_query($con, "SELECT * FROM fb1");

mysqli_close($con);



 
  while ($row = mysqli_fetch_array($sql)) {

echo "<tr>
<td align='center'>$row[uname]</td>
<td align='center'>$row[email]</td>
<td align='center'>$row[phone]</td>
<td align='center'>$row[satisfy]</td>
<td align='center'>$row[msg]</td>
</tr>";

}


?>
</table>
<form name="frm1" action="demo.html" method="post"><br><br>
<input type="submit" value="BACK" name="BACK"/><p>&nbsp;</p>

</body>
</html>
