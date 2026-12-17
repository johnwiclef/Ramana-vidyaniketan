<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: #ffffff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
        }

        .upload-section h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        label {
            font-weight: bold;
            color: #555;
        }

        input, select, button, a {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            outline: none;
            text-decoration: none;
            text-align: center;
        }

        input:focus, select:focus {
            border-color: #4CAF50;
        }

        .password-container {
            position: relative;
            display: flex;
            align-items: center;
        }

        .password-container input {
            flex: 1;
        }

        .password-container button {
            position: absolute;
            right: 10px;
            background: none;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }
    </style>
    <script>
        function validateLogin(event) {
            event.preventDefault();
            
            const correctUsername = "John";
            const correctPassword = "Ramana@2025";
            
            const enteredUsername = document.getElementById("username").value;
            const enteredPassword = document.getElementById("enter-password").value;
            
            if (enteredUsername === correctUsername && enteredPassword === correctPassword) {
                alert("Login successful!");
                window.location.href = "Admin.html";
            } else {
                alert("Invalid username, or password!");
            }
        }

        function togglePasswordVisibility() {
            const passwordField = document.getElementById("enter-password");
            const eyeIcon = document.getElementById("toggle-password");
            
            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.textContent = "👁️";
            } else {
                passwordField.type = "password";
                eyeIcon.textContent = "👁️‍🗨️";
            }
        }
    </script>
</head>
<body>
    <div class="container">
        <div class="upload-section">
            <h2>Admin Login</h2>
            <form id="admin-settings-form" onsubmit="validateLogin(event)">
                <label for="username">Username:</label>
                <input type="text" id="username" placeholder="Enter username" required>
                
                <label for="enter-password">Enter Password:</label>
                <div class="password-container">
                    <input type="password" id="enter-password" placeholder="Enter password" required>
                    <button type="button" id="toggle-password" onclick="togglePasswordVisibility()">👁️‍🗨️</button>
                </div>
                
                <button type="submit" id="login-btn" style="background-color: #4CAF50; color: white; border: none; cursor: pointer; transition: background-color 0.3s ease; padding: 10px; border-radius: 5px; font-size: 14px;">Login</button>
            </form>
        </div>
    </div>
</body>
</html>
