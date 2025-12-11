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
<nav>
<h2 class="logo">SAMI LABOUR ENGINEERING WORKS</h2><br></br><br></br>
<br></br>
<br></br>
<ul><li><a href="demo.html">HOME</a></li>
<li><a href="view.php">VIEW</a></li>
<li><a href="sdemo.html">SEARCH</a></li>
<li><a href="delete.html">DELETE</a></li>
<li><a href="index.html">LOGOUT</a></li>
</ul>
</nav>
<
<h1 align="center">ORDERS FORM DETAILS</h1><br><br>
<table class="table">
<tr>
<td align="center" width="70"><b>CID1</b></td>
<td align="center" width="70"><b>NAME</b></td>
<td align="center" width="70"><b>ADDRESS</b></td>
<td align="center" width="70"><b>EMIL</b></td>
<td align="center" width="70"><b>OP</b></td>
<td align="center" width="70"><b>OP1</b></td>
<td align="center" width="70"><b>PH</b></td>
</tr>

<?php


$con=mysqli_connect("localhost","root","","details1")or die(mysql_error());

		
$sql=mysqli_query($con, "SELECT * FROM details");

mysqli_close($con);



 
  while ($row = mysqli_fetch_array($sql)) {

echo "<tr>
<td align='center'>$row[Cid1]</td>
<td align='center'>$row[name]</td>
<td align='center'>$row[address]</td>
<td align='center'>$row[email]</td>
<td align='center'>$row[op]</td>
<td align='center'>$row[op1]</td>
<td align='center'>$row[ph]</td>
</tr>";

}


?>
</table>
</body>
</html>
