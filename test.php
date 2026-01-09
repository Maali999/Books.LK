<?php

$con = mysqli_connect("localhost","root","","MP04");             

if(!$con) {                                                                                               
    die('Cant connect'.mysql_error());
}

$member = $_GET['memberid'];
$sql = "SELECT * FROM loan WHERE MID = '$member'";
$result = $con->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Borrowing History for Member ID: $member</h2>";
    while ($row = $result->fetch_assoc()) {
        echo "Book ID: " . $row["BID"] . " , Loan Date: " . $row["Loan_Date"] . " , Due Date: " . $row["Due_Date"] . " , Return Date: " . ($row["Return_Date"] ?: "Not Returned") . "<br>";
    }
} else {
    echo "No borrowing history for this member.";
}

$con->close();
?>


