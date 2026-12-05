


<?php

include("db_connect.php");

$name = $_POST["name"];

$sql = "SELECT ChatText FROM Chat

        WHERE Name = '$name'";

$result = $conn->query($sql);

if ($row = $result->fetch_assoc()) 
    
    {

    echo $row["ChatText"];

} 

else 
    
    {

    echo "User not found.";

}

?>




