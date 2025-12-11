<html>
<head>
<link rel="stylesheet" type="text/css" href="s1.css"/>
<link rel="stylesheet" href="searchdemo.css">
</head> 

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


<body>
<div id="topbar">
</div>
<div id="container">
<div id="header">
<h3 align="left">SAMI LABOUR ENGINEERING WORKS </h3>
<ul><li><a href="demo.html">HOME</a></li>
<li><a href="view1.php">VIEW</a></li>
<li><a href="search1.html">SEARCH</a></li>
<li><a href="delete1.html">DELETE</a></li>
<li><a href="index.html">LOGOUT</a></li>
</ul>

</div>
<br></br>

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


if(($Cid1=$_POST['Cid1'])&&($Cid1=$_POST['Cid1']))
{


$con=mysql_connect("localhost","root","")or die(mysql_error());
$seldb=mysql_select_db("details1",$con);

$q = mysql_query("SELECT * FROM details where Cid1 ='".$Cid1."'AND Cid1 ='".$Cid1."'");

if($row=mysql_fetch_array($q))
{


echo "<tr>
<td align='center'>$Cid1=$row['Cid1'];
</td>

<td align='center'>$name=$row['name'];
 </td>
<td align='center'>$row[address]</td>

<td align='center'>$row[pincode]</td>
<td align='center'>$row[wk]</td>

</tr>";



}





$Cid1=$row['Cid1'];
$name=$row['name'];
$address=$row['address'];
$email=$row['email'];
$op=$row['op'];
$op1=$row['op1'];
$ph=$row['ph'];
}
else if($query_num_rows==0)
{
echo "Please Check.........";
}
}
else
{
echo "Please Check.........";
}
?>	

<form id="registration_form1" action="up.php" method="post">
<p>
						<input value="<?php echo"$Cid1";?>" name="Cid1" type="text" tabindex="1" required autofocus>
	                        </p>


<p>
						<input value="<?php echo"$name";?>" name="name" type="text" tabindex="1" required autofocus>
	                        </p>

<p>
						<input value="<?php echo"$address";?>" name="address" type="text" tabindex="1" required autofocus>
					</p>
<p>
						<input value="<?php echo"$email";?>" name="email" type="text" tabindex="1" required autofocus>
					</p>

<p>
						<input value="<?php echo"$op";?>" name="op" type="text" tabindex="1" required autofocus>
					</p>

<p>
						<input value="<?php echo"$op1";?>" name="op1" type="text" tabindex="1" required autofocus>
					</p>

<p>
						<input value="<?php echo"$ph";?>" name="ph" type="text" tabindex="1" required autofocus>
					</p>

				
<form name="frm1" action="admin2.html" method="post"><br><br>
<input type="submit" value="UPDATE" name="update"/>
</form><br>
<form name="frm1" action="index.html" method="post">
<input type="submit" value="CANCEL" name="cancel"/>    
</form>
</body>
</html>
