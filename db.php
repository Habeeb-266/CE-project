<?php
$con = mysql_connect("localhost","root","");
if (!$con) { die("Connection failed: " . mysql_error()); }
if (!mysql_select_db("leavemanage",$con)) { die("Database selection failed: " . mysql_error()); }
?>
