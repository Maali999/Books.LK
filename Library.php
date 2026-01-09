<!DOCTYPE html>
<head>
    <title>Library Management System</title>

<style>

/* General styling for the body */
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: #333;
    margin: 0;
    padding: 20px;
}

/* Styling for the main heading */
h1 {
    text-align: center;
    color: #4CAF50;
}

/* Styling for all forms */
form {
    background-color: #fff;
    padding: 20px;
    margin:  auto;
    border-radius: 8px;
    width: 80%;
    max-width: 500px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
}

/* Label styling */
label {
    font-size: 1.1em;
    margin-bottom: 8px;
    display: block;
}

input[type="text"], input[type="date"], input[type="submit"] {
    width: 100%;
    padding: 10px;
    margin: 10px 0 15px;
    border: 1px solid #ccc;
    border-radius: 4px;
    box-sizing: border-box;
    font-size: 1em;
}

input[type="submit"] {
    background-color: #4CAF50;
    color: white;
    border: none;
    cursor: pointer;
    font-size: 1.1em;
}

input[type="submit"]:hover {
    background-color: #45a049;
}

hr {
    border: 0;
    border-top: 2px solid #ccc;
    margin: 30px 0;
}

h2 {
    color: #4CAF50;
    text-align: center;
}

body, ul, li {
    margin: 0;
    padding: 0;
    list-style: none;
}

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #333;
    padding: 10px 20px;
}

.logo {
    color: #fff;
    font-size: 24px;
    font-weight: bold;
}

.nav-links {
    display: flex;
    gap: 15px;
}

.nav-links li a {
    text-decoration: none;
    color: #fff;
    font-size: 16px;
    padding: 5px 10px;
    transition: background-color 0.3s;
}

.nav-links li a:hover {
    background-color: #555;
    border-radius: 4px;
}

</style>

</head>
<body>

    <nav class="navbar">
        <div class="logo">Books.LK</div>
        <ul class="nav-links">
            <li><a href="http://localhost/MP04/Library.php">Home</a></li>
            <li><a href="http://localhost/MP04/Books.php">Book Availability</a></li>
        </ul>
    </nav>

    <!-- Loan Book -->
    <h2>Loan a Book</h2>
    <form action="Database.php" method="post">
        <label>Loan ID:</label><br>
        <input type="text" name="lid" required><br>
        <label>Member ID:</label><br>
        <input type="text" name="mid" required><br>
        <label>Book ID:</label><br>
        <input type="text" name="bid" required><br>
        <label>Loan Date:</label><br>
        <input type="date" name="ldate" required><br>
        <label>Due Date:</label><br>
        <input type="date" name="ddate" required><br>
        <input type="submit" name="loan" value="Loan Book">
    </form>

    <hr>
    
    <!-- Add Book -->
    <h2>Add a New Book</h2>
    <form action="Database.php" method="post">
        <label>BID:</label><br>
        <input type="text" name="bid" required><br>
        <label>Title:</label><br>
        <input type="text" name="title" required><br>
        <label>Author:</label><br>
        <input type="text" name="author" required><br>
        <label>ISBN:</label><br>
        <input type="text" name="isbn" required><br>
        <input type="submit" name="book" value="Add Book">
    </form>

    <hr>

    <!-- Add Member -->
    <h2>Add a New Member</h2>
    <form action="Database.php" method="post">
        <label>MID:</label><br>
        <input type="text" name="mid" required><br>
        <label>Name:</label><br>
        <input type="text" name="name" required><br>
        <label>NIC:</label><br>
        <input type="text" name="nic" required><br>
        <label>Contact:</label><br>
        <input type="text" name="contact" required><br>
        <label>Address:</label><br>
        <input type="text" name="address" required><br>
        <input type="submit" name="member" value="Add Member">
    </form>

    <hr>



    <!-- View Member History -->
    <h2>View Member Borrowing History</h2>
    <form action="test.php" method="get">
        <label>Enter Member ID:</label><br>
        <input type="text" name="memberid" required><br>
        <input type="submit" name="view" value="View History">
    </form>

    <hr>

    <!-- Overdue Books -->
    <h2>Overdue Books</h2>

<?php

$con = mysqli_connect("localhost","root","","MP04");             

if(!$con) {                                                                                               
    die('Cant connect'.mysql_error());
}

$sql = "SELECT * FROM loan WHERE Due_Date < CURDATE() AND Return_Date IS NULL";
$result = $con->query($sql);

if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
        echo "Loan ID: " . $row["Loan_ID"] . " - Member ID: " . $row["MID"] . " - Book ID: " . $row["BID"] . " - Due Date: " . $row["Due_Date"] . "<br>";
    }
} else {
    echo "No overdue books.";
}

$con->close();
?> 

</body>
</html>
