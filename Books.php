<html>
    <head> <title>Books</title> 

<style>

body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
    color: #333;
    margin: 0;
    padding: 0px;
}

.table {
    background-color: #fff;
    padding: 20px;
    margin:  auto;
    border-radius: 8px;
    width: 80%;
    max-width: 600px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);

}

/* Navbar styling */
.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background-color: #333;
    padding: 0px 20px;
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

h1{
    text-align: center;
    color: #4CAF50;
}

table{
    padding: 5;
    width: 100%;
    border-style: initial;
    margin-left: 0px;
    border: 1px initial white;
}

th {
    background: #4CAF50;
    color: white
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

<h1>Books Avilability</h1>
    
<div class="table">
<table border=1>  
<?php

$con = mysqli_connect("localhost","root","","MP04");             

if(!$con) {                                                                                               
    die('Cant connect'.mysql_error());
}

$sql = "SELECT * FROM availability";
$result = $con->query($sql);

echo "<tr><th>"."Book ID"."</th> <th>"."Status". "</th> </tr>";


if ($result->num_rows > 0) {

    while ($row = $result->fetch_assoc()) {
        echo " <br><tr><td>"    . $row["BID"] . "</td> <td>".$row["Status"] ."</td></tr>";
    }
} else {
    echo "No records";
}

$con->close();
?> 
</table>
</div>

</body>
</html>
