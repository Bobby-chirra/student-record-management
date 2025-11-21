<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Record System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Arial', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .container {
            background: white;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 40px;
            text-align: center;
            max-width: 500px;
            width: 90%;
        }

        .logo {
            font-size: 2.5rem;
            color: #333;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .tagline {
            color: #666;
            font-size: 1.1rem;
            margin-bottom: 30px;
        }

        .system-name {
            color: #4a5568;
            font-size: 1.8rem;
            margin-bottom: 20px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 15px;
        }

        .features {
            text-align: left;
            margin: 25px 0;
            padding: 0 20px;
        }

        .features h3 {
            color: #4a5568;
            margin-bottom: 15px;
            text-align: center;
        }

        .features ul {
            list-style: none;
        }

        .features li {
            padding: 8px 0;
            color: #666;
            border-bottom: 1px solid #f0f0f0;
        }

        .features li:before {
            content: "✓ ";
            color: #48bb78;
            font-weight: bold;
        }

        .login-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 1.1rem;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(102, 126, 234, 0.6);
        }

        .admin-access {
            margin-top: 15px;
            color: #888;
            font-size: 0.9rem;
        }

        .footer {
            margin-top: 30px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">🎓</div>
        <h1 class="system-name">Student Record System</h1>
        <p class="tagline">Efficient. Secure. Reliable Student Management</p>
        
        <div class="features">
            <h3>System Features</h3>
            <ul>
                <li>Student Registration & Management</li>
                <li>Course & Subject Management</li>
                <li>Academic Session Control</li>
                <li>Secure Admin Dashboard</li>
                <li>Real-time Data Analytics</li>
            </ul>
        </div>

        <form action="login.php" method="GET">
            <button type="submit" class="login-btn">
                🔐 Admin Login
            </button>
        </form>
        
        <p class="admin-access">Secure access for authorized administrators only</p>
    </div>

    <div class="footer">
        &copy; 2024 Student Record System. All rights reserved.
    </div>
</body>
</html>
