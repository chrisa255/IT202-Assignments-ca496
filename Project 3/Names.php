


<?php

include("db_connect.php");

$sql = "SELECT Name FROM Chat";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) 
    
    {

    echo $row["Name"] . "<br>";

}

?>



