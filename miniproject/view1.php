<html>
<title>view</title>
<head>
<link rel="stylesheet" type="text/css" href="nav1.css"/>
<link rel="stylesheet" href="searchdemo.css">

<style>
table {
  border-collapse: collapse;
  width: 100%;
}

th,td {
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #D6EEEE;
}
</style>

</head>
<body>
<nav>
<h2 class="logo">SAMI LABOUR ENGINEERING WORKS</h2>
<ul><li><a href="demo.html">HOME</a></li>
<li><a href="view1.php">VIEW</a></li>
<li><a href="search1.html">SEARCH</a></li>
<li><a href="delete1.html">DELETE</a></li>
<li><a href="index.html">LOGOUT</a></li>
</ul></nav>
<br></br><br></br><br></br><br></br>
<body>
<h1 align="center">DOORSTEP SERVICES FORM DETAILS</h1><br><br>
<table class="table">
<tr>
<th align="center" width="70"><b>CID2</b></td>
<th align="center" width="70"><b>CNAME</b></td>
<th align="center" width="70"><b>ADDRESS</b></td>
<th align="center" width="70"><b>PINCODE</b></td>
<th align="center" width="70"><b>WK</b></td>

</tr>

<?php


$con=mysqli_connect("localhost","root","","details1")or die(mysql_error());

		
$sql=mysqli_query($con, "SELECT * FROM details2 ");

mysqli_close($con);



 
  while ($row = mysqli_fetch_array($sql)) {


echo "<tr>
<td align='center'>$row[Cid2]</td>

<td align='center'>$row[cname]</td>
<td align='center'>$row[address]</td>

<td align='center'>$row[pincode]</td>
<td align='center'>$row[wk]</td>

</tr>";



}


?>
</table>
</body>
</html>
