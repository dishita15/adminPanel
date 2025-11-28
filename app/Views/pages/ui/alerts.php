<!DOCTYPE html>
<html>

<head>
    <title>Square Number</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .container {
            background: white;
            padding: 25px;
            border-radius: 10px;
            width: 350px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.15);
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input {
            width: 80%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #aaa;
            border-radius: 5px;
            font-size: 16px;
        }

        button {
            width: 85%;
            padding: 10px;
            background: #0066ff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 17px;
        }

        button:hover {
            background: #004ecc;
        }
    </style>
</head>

<body>

    <div class="container">
        <h2>Enter a Number</h2>

        <form action="<?= base_url('square_result') ?>" method="post">
            <input type="number" name="number" placeholder="Enter any number" required>
            <button type="submit">Square It</button>
        </form>
    </div>

</body>

</html>