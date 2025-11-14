<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        body{
            font-family:-apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            text-transform:capitalize;
        }
        form div{
            display: flex;
            flex-direction: column;
            text-align:center;
            align-items: center;
            gap:10px;
        }
        div input{
            width:250px;
            height:34px;
        }
        div button {
            width:67px;
            height:30px;
            background: white;
            font-size: medium;
            padding:5px 5px;
            border-radius:5px;
            margin-top:25px;
        }
        div button:hover{
            color:white;
            background: #000;
            transition-duration: 0.5s;
            cursor:pointer;

        }
    </style>
</head>
<body>
    <h1>create</h1>
    <form method="post" action="{{ route('data.store') }}">
        <div class="container">
            @csrf

            <label for="name">name :</label>
            <input type="text" name="name">
            <label for="email">email :</label>
            <input type="text" name="email">
            <label for="name">discription :</label>
            <input type="text" name="discription">
            <button type="submit">Submit</button>
        </div>
    </form>
</body>
</html>
