<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>To-Do Book</title>
    <style>
        body {
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #f3e5f5, #e1bee7);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .book {
            background-color: #fff;
            width: 400px;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 25px rgba(128, 90, 213, 0.1);
            border: 4px solid #ce93d8;
            position: relative;
        }

        .book::before {
            content: '';
            position: absolute;
            left: -10px;
            top: 20px;
            width: 8px;
            height: 80%;
            background: repeating-linear-gradient(
                to bottom,
                #d1c4e9,
                #d1c4e9 4px,
                transparent 4px,
                transparent 8px
            );
        }

        h1 {
            text-align: center;
            font-size: 2.2rem;
            color: #6a1b9a;
            margin-bottom: 25px;
        }

        .button {
            display: block;
            width: 100%;
            padding: 12px;
            background-color: #ba68c8;
            color: #fff;
            font-weight: bold;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            box-shadow: 0 5px 12px rgba(186, 104, 200, 0.3);
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .button:hover {
            background-color: #ab47bc;
            transform: translateY(-2px);
        }

        .button:active {
            transform: translateY(1px);
        }

        form {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="book">
        <h1>Welcome!!!</h1>
        <form action="page2.php" method="get">
            <button class="button" type="submit">Mulai ✍️</button>
        </form>
    </div>
</body>
</html>
