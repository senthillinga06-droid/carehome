<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="title" content="Care Home Survey - Reliable Reviews & Insights for Quality Care">
    <meta name="description" content=" Discover in-depth reviews, ratings, and expert insights on care homes with Care Home Survey. Helping you find the best quality care for your loved ones across the UK.">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Care Home Survey - Reliable Reviews & Insights for Quality Care</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to bottom right, #f0f8ff, #add8e6);
            background-size:cover;
            background-position:center;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;

        }


        h1 {
            color: #20b0e0;
            font-size: 36px;
            font-family: 'Lobster', cursive;
            margin: 0 0 20px;
        }


    </style>
</head>
<body>
<div class="container d-flex flex-column justify-content-center align-items-center bg-white p-2 rounded m-2 border shadow">
    <div class="d-flex overflow-hidden justify-content-around flex-wrap">
        <img src="{{ asset('logo.jpg') }}" alt="logo" class="img-fluid mx-2">
        <img src="{{ asset('images/ssl3.jpg') }}" alt="logo" class="img-fluid mx-2">
        <img src="{{ asset('images/orchid-logo.png') }}" alt="logo" class="img-fluid mx-2">
    </div>
    <div class="my-3 gap-2 d-flex flex-column flex-lg-row">
        <a href="{{ url('/auth-survey/staff') }}"><button class="btn btn-primary w-100">Staff Survey</button></a>
        <a href="{{ url('/auth-survey/relative') }}"><button class="btn btn-primary w-100">Relatives Survey</button></a>
        <a href="{{ url('/auth-survey/user') }}"><button class="btn btn-primary w-100">Service Users Survey</button></a>
    </div>
</div>
</body>
</html>
