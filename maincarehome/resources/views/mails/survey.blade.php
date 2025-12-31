<html>
    <head>
        <title>Survey Response</title>
        <style>
            .container{
                padding:10px;
                text-align:center
            }
            table{
                border-collapse: collapse;
                width:100%;
                
            }
            tr,th{
                border: 2px solid #ddd;
            }
            button{
                background:green;
                padding:10px;
                color:white;
                font-weight:bold;
                border:1px solid black;
                border-radius:10px;
            }
        </style>
    </head>
    <body>
        <div style="background:blue;color:white;" class="container">
        <h2>A Survey Response Recived from a {{$data['type']}}</h2>
        </div>
        <div>
            <table cellpadding="5">
                <tr>
                    <th>Name:</th>
                    <td>{{$data['full_name']}}</td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td>{{$data['email']}}</td>
                </tr>
                <tr>
                    <th>Phone:</th>
                    <td>{{$data['tel']}}</td>
                </tr>
                <tr>
                    <th>Service:</th>
                    <td>{{$data['q1']}}</td>
                </tr>
            </table>
            <div class="container">
                 <p><b>You can view full details in following link:</b></p>
                 <a href="{{url('/response/'.$data['id'])}}"><button>View Response</button></a>
            </div>
            
        </div>
    </body>
</html>