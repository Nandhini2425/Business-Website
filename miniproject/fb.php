<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>feedback</title>
</head>
<body>

   <?php

$uname=$_POST['uname'];
$email=$_POST['email'];
$phone=$_POST['phone'];
$satisfy=$_POST['satisfy'];
$msg=$_POST['msg'];


$con=mysql_connect("localhost","root","")or die(mysql_error());
$seldb=mysql_select_db("details1",$con);

$query="insert into fb1 values('$uname','$email','$phone','$satisfy','$msg')";

$result=mysql_query($query);

   ?>


<form name="frm1" action="feedback.html" method="post">
<center>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<h1>[....THANK YOU FOR YOUR FEEDBACK....]</h1>

<input type="submit" value="submit" name="submit"/>

</center>
</form>
</body>
</html>