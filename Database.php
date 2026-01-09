<?php

$con = mysqli_connect("localhost","root","","MP04");             

if(!$con) {                                                                                               
    die('Cant connect'.mysql_error());
}

else if(isset($_POST['book'])){                                  
    $sql1 = "INSERT INTO books(BID,Title,Author,ISBN) VALUES ('$_POST[bid]', '$_POST[title]', '$_POST[author]', '$_POST[isbn]')";

    if (mysqli_query($con, $sql1)) {  
        $sql2 = "INSERT INTO availability(BID,Status) VALUES ('$_POST[bid]', 'Available')";
    }
    else {
    
    }

    if (mysqli_query($con, $sql2)) {  
                           
    }
    else {

    }
  header("Location: Library.php");                            
}

else if(isset($_POST['member'])) {                             
    $sql3 = "INSERT INTO member(MID,Name,NIC,Contact,Address) VALUES ('$_POST[mid]', '$_POST[name]', '$_POST[nic]', '$_POST[contact]', '$_POST[address]')";
    header("Location: Library.php");

    if (mysqli_query($con, $sql3)) {

    } 
    else {

    }                                       
}

else if(isset($_POST['loan'])) {
    $sql4 = "INSERT INTO loan(Loan_ID,MID,BID,Loan_Date,Due_Date) VALUES ('$_POST[lid]', '$_POST[mid]', '$_POST[bid]', '$_POST[ldate]', '$_POST[ddate]')";
    header("Location: Library.php");

    if (mysqli_query($con, $sql4)) {
        $sql5 = "UPDATE availability SET Status='Unavailable' WHERE BID='$_POST[bid]'";

    }  
    else {
      
    }  
    
    if (mysqli_query($con, $sql5)) {

    }  
    else {
      
    }  
}

else if(isset($_POST['view'])) {

    

}


mysqli_close($con);                                             //Close the Connection between Web page and Database

?>