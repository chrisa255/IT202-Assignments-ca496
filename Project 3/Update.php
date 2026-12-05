


<?php

include("db_connect.php");

$name = $_POST["name"];

$password = $_POST["password"];

$message = $_POST["message"];

$sql = "UPDATE Chat

        SET ChatText = '$message'

        WHERE Name = '$name'

        AND Password = '$password'";

$conn->query($sql);

if ($conn->affected_rows > 0) 
    
    {

    echo "Chat was updated successfully.";

} 

else 
    
    {

    echo "Chat was not updated due to wrong credentials, try again.";

}


?>




