<?php

$host="localhost"; // Host name
$username="root"; // Mysql username
$password="pjc"; // Mysql password 
$tbl_name="forum_answer"; // Table name
$db_name="forum_test"; // Database name

// Get value of id that sent from hidden field
$id=$_POST['id'];
echo $id . "</BR>";

// get value of id that sent from address bar -12/03/16 up to here check value passed
//$id=$_GET['id'];

//$id = $_GET["id"];
if (isset($id)) {
echo "ID is " . $id . "</BR>" ;
} else {
echo "Line 21 No value passed." . "</BR>";
}


// Connect to server and select database.
$conn = new mysqli("$host", "$username", "$password", "$db_name");
// Check connection
if ($conn->connect_error) {
     die("Connection failed: " . $conn->connect_error);
}
$sql3="SELECT view FROM forum_question WHERE id='$id'";
// select view from forum_question where id =

$result3 = $conn->query($sql3);
$rows = mysqli_fetch_array($result3);

$view=$rows['view'];
echo "line 38 view is " . $view . "</BR>";

// get values that sent from form
$a_name=$_POST['a_name'];
echo "line 53 a_name is " . $a_name . "</BR>";
$a_id = $_POST['$Max_id'];
echo "line 42 Max_id is " . $Max_id . "</BR>";
$a_email=$_POST['a_email'];
echo "line 55 a_email is " . $a_email . "</BR>";
$a_answer=$_POST['a_answer'];
echo "line 57 a_answer is " . $a_answer . "</BR>";
$datetime=date("d/m/y H:i:s"); // create date and time 
echo "line 58 datetime is " . $datetime . "</BR>";
// Insert answer
$sql2="INSERT INTO $tbl_name(question_id, a_id, a_name, a_email, a_answer, a_datetime)VALUES('$id', '$Max_id', '$a_name', '$a_email', '$a_answer', '$datetime')";
//$sql2="INSERT INTO $tbl_name(question_id, a_name, a_email, a_answer, a_datetime)VALUES('$id', '$a_name', '$a_email', '$a_answer', '$datetime')";
//$sql2="INSERT INTO forum_answer( a_name)VALUES('$a_name')";
if ($conn->query($sql2) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql2 . "<br>" . $conn->error;
}
/* 
$result2 = $conn->query($sql2);
echo "$result2 is " . $result2;

if($result2){
echo "Successful<BR>";
echo "<a href='view_topic.php?id=".$id."'>View your answer</a>";


// If added new answer, add value +1 in reply column
$tbl_name2="forum_question";
$sql3="UPDATE $tbl_name2 SET reply='$Max_id' WHERE id='$id'";
$result3 = $conn->query($sql3);

}
else {
echo "line 100 ERROR";
}
*/
// Close connection
$conn->close();

?>