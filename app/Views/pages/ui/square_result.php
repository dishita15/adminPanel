<!DOCTYPE html>
<html>

<head>
    <title>Square Result</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef3f7;
            text-align: center;
            padding: 40px;
        }

        h2 {
            color: #333;
        }

        .result-box {
            background: white;
            padding: 20px;
            width: 300px;
            margin: auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        p {
            font-size: 18px;
        }

        a {
            display: inline-block;
            margin-top: 15px;
            text-decoration: none;
            background: #007bff;
            color: #fff;
            padding: 8px 15px;
            border-radius: 5px;
            transition: 0.3s;
        }

        a:hover {
            background: #0056b3;
        }
    </style>
</head>

<body>

    <div class="result-box">
        <h2>Square Result</h2>

        <p>Original Number: <strong><?= $number ?></strong></p>
        <p>Squared Result: <strong><?= $squared ?></strong></p>

        <a href="<?= base_url('ui-alerts') ?>">Try Again</a>
    </div>

</body>

</html>