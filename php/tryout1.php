<!DOCTYPE html>
<html>
<head>
<style>
table, th, td {
     border: 1px solid black;
}
</style>
</head>
<body>

<?php
$host="localhost"; // Host name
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
	 
$sql="SELECT * FROM $tbl_name ORDER BY id DESC";	
$result = $conn->query($sql);



if ($result->num_rows > 0) {
     echo "<table><tr><th>id</th><th>Topic</th><th>Name</th><th>Question</th><th>DateTime</th></tr>";
     // output data of each row
     while($row = $result->fetch_assoc()) {
         echo "<tr><td>" . $row[id]. "</td>
		 <td><a href='view_topic.php? id=" . $row[id] . "'>"
		 . $row["topic"] . "</a></td>
		 <td>" . $row["name"].  "</td>
		 <td>" . $row["detail"]. "</td>
		 <td>" . $row["datetime"]. "</td></tr>";
		// <td>" . $row["a_answer"]. "</td>
		 // echo "</table>";
     }

} else {
     echo "0 results";
}

$tbl_name2="forum_answer"; // Switch to table "forum_answer"

//$sql2="SELECT * FROM $tbl_name2 WHERE question_id='$id'";
//$sql2 = "SELECT * FROM $tbl_name2 ORDER BY id DESC";
$sql2 = "SELECT a_answer FROM $tbl_name2 ";

$result2 = $conn->query($sql2);
// echo "answer is " . $row["a_answer"];
if ($result2->num_rows > 0) {
    // output data of each row
    while($row = $result->fetch_assoc()) {
        //echo "a_id: " . $row["a_name"]. " - Name: " . $row["a_email"]. " " . $row["a_answer"]. " . " . $row["a_datetime"]. "<br>";
	echo "a_answer: " . $row["a_answer"] . "<br>";
}
} else {
    echo "0 results";
}

$conn->close();
?> 
<tr>
<td colspan="5" align="right" bgcolor="#E6E6E6"><a href="create_topic.php"><strong>Create New Topic</strong> </a></td>
</tr>
</body>
</html>