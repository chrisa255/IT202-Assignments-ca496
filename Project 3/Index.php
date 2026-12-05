


<!DOCTYPE html>

<html>
    
<head>

    <title>Chat App</title>

</head>

<body>


<h2>Current Names in Database Chat Table</h2>

<?php


include("Names.php");

?>



<hr>

<h2>Type a Message</h2>

Name:

<input type="text" id="name">

<br><br>

Password:

<input type="password" id="password">

<br><br>

Message:

<br>

<textarea id="message" rows="5" cols="40"></textarea>

<br>

<div id="status"></div>

<hr>

<h2>Listen to User</h2>

Enter Valid Name:

<input type="text" id="chatName">

<br><br>

Retrieve Message:

<br>

<textarea id="receivedMessage" rows="5" cols="40" readonly></textarea>


<script>

function updateChat() 

{

    var name = document.getElementById("name").value;

    var password = document.getElementById("password").value;

    var message = document.getElementById("message").value;

    var ajax = new XMLHttpRequest();

    ajax.open("POST", "Update.php", true);

    ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

    ajax.onreadystatechange = function() 
    
    {
        if (ajax.readyState == 4) 
        
        {

            document.getElementById("status").innerHTML = ajax.responseText;

        }

    };

    ajax.send("name=" + name + "&password=" + password + "&message=" + message);

}

document.getElementById("message").onkeyup = updateChat;




function receiveChat() 

{

    var name = document.getElementById("chatName").value;

    if (name != "")
        
        {

        var ajax = new XMLHttpRequest();

        ajax.open("POST", "Receiver.php", true);

        ajax.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        ajax.onload = function() 
        
        {

            document.getElementById("receivedMessage").value = ajax.responseText.trim();

            document.getElementById("receivedMessage").scrollTop = 0;

        };

        ajax.send("name=" + name);

    }

    setTimeout(receiveChat, 500);

}

receiveChat();



</script>

</body>

</html>







