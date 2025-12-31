<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Start Survey</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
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
            overscroll-behavior: none;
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
    <form class="container bg-white border rounded shadow p-3 m-3" action="{{route('survey.start',['type' => $type])}}" method="post">
        @csrf
        <div class="d-flex overflow-hidden flex-lg-row justify-content-around flex-wrap">
        <img src="{{ asset('logo.jpg') }}" alt="logo" class="img-fluid mx-2">
        <img src="{{ asset('images/ssl3.jpg') }}" alt="logo" class="img-fluid mx-2">
        <img src="{{ asset('images/orchid-logo.png') }}" alt="logo" class="img-fluid mx-2">
        </div>
        <div class="d-flex flex-column">
        <div>
            <label class="form-label">Full Name:</label>
            <input class="form-control" name="full_name" type="text" required/>
        </div>
        <div>
            <label>Email:</label>
            <input class="form-control" name="email" type="text" required/>
        </div>
        <div>
            <label>Telephone Number:</label>
            <input class="form-control" name="tel" type="text" required/>
        </div>
        @if($type == 'staff')
        <div>
            <label>Job Title:</label>
            <input class="form-control" name="job_title" type="text" required/>
        </div>
        <div>
            <label>Department:</label>
            <input class="form-control" name="department" type="text" required/>
        </div>
        @endif
        <button class="btn btn-primary p-2 m-2 ">Start Survey</button>
        </div>
    </form>
</body>
</html>
