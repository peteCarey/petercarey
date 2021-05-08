<?php

$host="localhost"; // Host name
//$host="newbrightononline.org.uk"; // Host name
$username="root"; // Mysql username
$password="pjc"; // Mysql password
$db_name="forum_test"; // Database name
$tbl_name="forum_question"; // Table name

// Connect to server and select database.
$conn = new mysqli("$host", "$username", "$password", "$db_name");
// Check connection
if ($conn->connect_error) {
     die("Connection failed: " . $conn->connect_error);
}

// get value of id that sent from address bar - check value passed
$id=$_GET['id'];

//$id = $_GET["id"];
if (isset($id)) {
echo "id is " . $id . "</br>";
} else {
echo "No value passed.";
}

$sql="SELECT * FROM $tbl_name WHERE id='$id'";
//$result=mysql_query($sql);
$result = $conn->query($sql);

$rows=mysqli_fetch_array($result);
//$conn->close();
?>

<table width="400" border="0" align="center" cellpadding="0" cellspacing="1" bgcolor="#CCCCCC">
<tr>
<td><table width="100%" border="0" cellpadding="3" cellspacing="1" bordercolor="1" bgcolor="#FFFFFF">
<tr>
<td bgcolor="#F8F7F1"><strong><?php echo $rows['topic']; ?></strong></td>
</tr>

<tr>
<td bgcolor="#F8F7F1"><?php echo $rows['detail']; ?></td>
</tr>

<tr>
<td bgcolor="#F8F7F1"><strong>By :</strong> <?php echo $rows['name']; ?> <strong>Email : </strong><?php echo $rows['email'];?></td>
</tr>

<tr>
<td bgcolor="#F8F7F1"><strong>Date/time : </strong><?php echo $rows['datetime']; ?></td>
</tr>
</table></td>
</tr>
</table>
<BR>
<?php

$tbl_name2="forum_answer"; // Switch to table "forum_answer"

$sql2="SELECT * FROM $tbl_name2 WHERE question_id='$id'";
$result2 = $conn->query($sql2);
echo "result2 is " . "</BR>";
if ($result2->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
        echo "a_id: " . $row["a_name"]. " - Name: " . $row["a_email"]. " " . $row["a_answer"]. " . " . $row["a_datetime"]. "<br>";
    }
} else {
    echo "0 results" . "</BR>";
}

while($rows=mysqli_fetch_array($result2)){

?>
<table width="400" border="0" align="center" cellpadding="0" cellspacing="1" bgcolor="#CCCCCC">
  <tr>
<td><table width="100%" border="0" cellpadding="3" cellspacing="1" bgcolor="#FFFFFF">
<tr>
<td bgcolor="#F8F7F1"><strong>ID</strong></td>
<td bgcolor="#F8F7F1">:</td>
<td bgcolor="#F8F7F1"><?php echo $rows['a_id']; ?></td>
</tr>
<tr>
<td width="18%" bgcolor="#F8F7F1"><strong>Name</strong></td>
<td width="5%" bgcolor="#F8F7F1">:</td>
<td width="77%" bgcolor="#F8F7F1"><?php echo $rows['a_name']; ?></td>
</tr>
<tr>
<td bgcolor="#F8F7F1"><strong>Email</strong></td>
<td bgcolor="#F8F7F1">:</td>
<td bgcolor="#F8F7F1"><?php echo $rows['a_email']; ?></td>
</tr>
<tr>
<td bgcolor="#F8F7F1"><strong>Answer</strong></td>
<td bgcolor="#F8F7F1">:</td>
<td bgcolor="#F8F7F1"><?php echo $rows['a_answer']; ?></td>
</tr>
<tr>
<td bgcolor="#F8F7F1"><strong>Date/Time</strong></td>
<td bgcolor="#F8F7F1">:</td>
<td bgcolor="#F8F7F1"><?php echo $rows['a_datetime']; ?></td>
</tr>
</table></td>
</tr>
</table><br>

 

<?php
}

$sql3="SELECT view FROM $tbl_name WHERE id='$id'";
// select view from forum_question where id =

$result3 = $conn->query($sql3);
$rows=mysqli_fetch_array($result3);

$view=$rows['view'];
echo "view is " . $view;
 
// 28/03/16 up to here check view

// if have no counter value set counter = 1
if(empty($view)){
$view=1;
$sql4="INSERT INTO $tbl_name(view) VALUES('$view') WHERE id='$id'";
echo "view is " . $view;
$result4 = $conn->query($sql4);

}

 

// count more value
$addview=$view+1;
$sql5="update $tbl_name set view='$addview' WHERE id='$id'";
$result5 = $conn->query($sql5);

//mysqli_close();
$conn->close();
?>


<BR>
<table width="400" border="0" align="center" cellpadding="0" cellspacing="1" bgcolor="#CCCCCC">
<tr>
<!-- form name="form1" method="post" action="add_answer.php"  -->
<form name="form1" method="post" action="test_insert1.php">
<td>
<table width="100%" border="0" cellpadding="3" cellspacing="1" bgcolor="#FFFFFF">
<tr>
<td width="18%"><strong>Name</strong></td>
<td width="3%">:</td>
<td width="79%"><input name="a_name" type="text" id="a_name" size="45"></td>
</tr>
<tr>
<td><strong>Email</strong></td>
<td>:</td>
<td><input name="a_email" type="text" id="a_email" size="45"></td>
</tr>
<tr>
<td valign="top"><strong>Answer</strong></td>
<td valign="top">:</td>
<td><textarea name="a_answer" cols="45" rows="3" id="a_answer"></textarea></td>
</tr>
<tr>
<td>&nbsp;</td>
<td> <input name="id" type="hidden" value="<? echo $id; ?>"></td>
<td><input type="submit" name="Submit" value="Submit">  <input type="reset" name="Submit2" value="Reset"></td>
</tr>
</table>
</td>
</form>
</tr>
</table>