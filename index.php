<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Interview Coach</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            text-align: center;
            background: white;
            padding: 50px 40px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            max-width: 500px;
            width: 90%;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
            font-size: 2.5em;
        }

        p {
            color: #666;
            margin-bottom: 30px;
            font-size: 1.1em;
            line-height: 1.6;
        }

        .btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 40px;
            border: none;
            border-radius: 50px;
            font-size: 1.2em;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            text-decoration: none;
            display: inline-block;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
        }

        .btn:active {
            transform: translateY(0);
        }

        .emoji {
            font-size: 4em;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <?php
    // Check if user clicked "Get Started"
    if (isset($_GET['start']) && $_GET['start'] == 'true') {
        // Show the embedded interview coach
        ?>
        <div style="width: 100%; height: 100vh; margin: 0; padding: 0;">
            <iframe 
                src="https://v0-interview-coach-agent-lime.vercel.app" 
                style="width: 100%; height: 100%; border: none;"
                title="Interview Coach">
            </iframe>
        </div>
        <?php
    } else {
        // Show the greeting page
        ?>
        <div class="container">
            <div class="emoji">👔</div>
            <h1>Welcome!</h1>
            <p>Get ready to ace your next interview with our AI-powered Interview Coach. Practice your skills and build confidence!</p>
            <a href="?start=true" class="btn">Get Started</a>
        </div>
        <?php
    }
    ?>
</body>
</html>
