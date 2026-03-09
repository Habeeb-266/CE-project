<?php
ob_start();
include('Head.php');
session_start();
include("../Assets/Connection/connection.php");


?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyComplaint</title>
</head>
<body>
<h1><center>view complaint</center></h1>
<div align="center">
    <table width="200" border="2" cellspacing="5" cellpadding="5">
      <tr>
        <td width="44">SL.NO</td>
        <td width="7">Complaint Type</td>
        <td width="10">Complaint Title</td>
        <td width="10">Content</td>
        <td width="10">Consignment</td>
        <td width="14">User</td>
        <td width="14">Reply</td>
      </tr>
     <?php
	  $selqry="select * from tbl_complaint c inner join tbl_user u on c.user_id=u.user_id where u.user_id=".$_SESSION['uid'];
		 $data=mysql_query($selqry);
		 $i=0;
		while($row=mysql_fetch_array($data))
		 {
			 $i++;
			?>	
         <tr>
                  <td height="54"><?php echo $i?></td>
                  <td><?php echo $row["complaintype_id"]?></td>                
                  <td><?php echo $row["complaint_title"]?></td>                
                  <td><?php echo $row["complaint_content"]?></td>
                  <td><?php echo $row["consignment_id"]?></td>
                  <td><?php echo $row["user_name"]?></td>
                  <td><?php echo $row["complaint_reply"]?></td>

            <?php 
		 }
		?>

         
    </table>
  </div>
</body>
<?php
include('Foot.php');
ob_flush();
?>
</html>