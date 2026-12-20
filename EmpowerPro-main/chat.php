<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Chatbot</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        body { font-family: Arial, sans-serif; text-align: center; }
        #chatbox { width: 50%; margin: auto; border: 1px solid #ccc; padding: 10px; height: 400px; overflow-y: scroll; }
        input { width: 70%; padding: 10px; }
        button { padding: 10px; cursor: pointer; }
    </style>
</head>
<body>
    <h2>HR Chatbot</h2>
    <div id="chatbox"></div>
    <input type="text" id="userMessage" placeholder="Ask HR...">
    <button onclick="sendMessage()">Send</button>

    <script>
        function sendMessage() {
            var userMessage = $("#userMessage").val().trim();
            if (userMessage === "") return;

            $("#chatbox").append("<p><strong>You:</strong> " + userMessage + "</p>");
            $("#userMessage").val("");

            $.ajax({
                url: "http://127.0.0.1:5000/chat", // Ensure the correct URL
                type: "POST",
                contentType: "application/json",
                data: JSON.stringify({ message: userMessage }),
                success: function(response) {
                    $("#chatbox").append("<p><strong>HR Bot:</strong> " + response.reply + "</p>");
                },
                error: function(xhr, status, error) {
                    $("#chatbox").append("<p><strong>HR Bot:</strong> Error - " + xhr.responseText + "</p>");
                }
            });
        }
    </script>
</body>
</html>
