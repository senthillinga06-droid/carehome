<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome</title>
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

        .c-container {
            text-align: center;
            padding: 50px;
            width:80%;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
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
    <form class="container d-flex flex-column align-center justify-content-center bg-white rounded border shadow m-3 p-3" method="POST" action="{{route('auth.survey',['type' => $type])}}">
        @csrf
        <div class="d-flex overflow-hidden justify-content-around flex-wrap">
        <img src="{{ asset('logo.jpg') }}" alt="logo" class="img-fluid mx-2">
        <img src="{{ asset('images/ssl3.jpg') }}" alt="logo" class="img-fluid mx-2">
        <img src="{{ asset('images/orchid-logo.png') }}" alt="logo" class="img-fluid mx-2">
        </div>
        <div class="text-center">
        
        <input type="password" name="password" class="w-50 p-2 m-2" placeholder="Enter Your Passcode" minimum="4" required/><br/>
        @error('password')
        <div class="text-danger">{{$message}}</div>
        @enderror
        @if(session()->has('error'))
        <div class="text-danger">{{session()->get('error')}}</div>
        @endif
        <button class="btn btn-primary rounded-pill p-2 w-25">Submit</button>
        </div>
    </form>
</body>
</html>
