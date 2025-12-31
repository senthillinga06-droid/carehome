<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to bottom right, #f0f8ff, #add8e6);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        
        .container {
            text-align: center;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1.5s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        h1 {
            color: #20b0e0;
            font-size: 36px;
            font-family: 'Lobster', cursive;
            margin: 0 0 20px;
        }

        img {
            width: 300px;
            margin-bottom: 20px;
        }

        button {
            padding: 12px 24px;
            font-size: 18px;
            font-weight: bold;
            color: white;
            background-color: #93bfee;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(83, 150, 223, 0.4);
            transition: all 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
            box-shadow: 0 8px 20px rgba(0, 86, 179, 0.5);
            transform: translateY(-3px);
        }

        button:active {
            transform: translateY(1px);
            box-shadow: 0 5px 15px rgba(83, 150, 223, 0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Thank you for your Contribution</h1>
        <div class="d-flex overflow-hidden justify-content-around flex-wrap">
        <img src="{{ asset('logo.jpg') }}" alt="logo" class="img-fluid mx-2">
        <img src="{{ asset('images/ssl3.jpg') }}" alt="logo" class="img-fluid mx-2">
        <img src="{{ asset('images/orchid-logo.png') }}" alt="logo" class="img-fluid mx-2">
        </div>
        <button>
           <a href="mailto:Finance@woodlandscare.co.uk">CONTACT US</a>
        </button>

    </div>
</body>
</html>
