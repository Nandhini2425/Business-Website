<html>
<head>
<title>Admin</title>
</head>
<body>

<?php

$name=@$_POST['name'];
$pwd=@$_POST['pwd'];
$con=mysql_connect("localhost","root","")or die(mysql_error());
$seldb=mysql_select_db("details1",$con);

$q = mysql_query("SELECT * FROM info1 WHERE name ='".$name."' AND pwd ='".$pwd."'") or die(mysql_error()); 


if($row=mysql_fetch_array($q))
{

echo include("demo.html");
}

else
{
echo "('Please Check the Password')";


}



?>
</body>
</html>