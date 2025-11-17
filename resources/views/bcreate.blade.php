<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>create form</title>
    <style>
        body{
            text-transform: capitalize;
            text-align:center;
            align-items:center;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }
        form{
            display: flex;
            align-items:center;
            gap:15px;
            flex-direction: column;
        }

        .input-group {
            position: relative;
            margin-bottom: 10px;
        }

        form label{
            font-size:20px;
            display: block;
            margin-bottom: 8px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        form input{
            width:210px;
            height:30px;
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 0 10px;
            transition: all 0.3s ease;
        }

        form input:focus{
            box-shadow: 3px 4px 7px 2px #adadad;
            border: 1px solid #000;
            outline: none;
        }

        /* خط زیر label وقتی input فعال است */
        .input-group.active label {
            color: #000;
            position: relative;
        }

        .input-group.active label::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            width: 80%;
            height: 2px;
            background: #000;
            animation: underlineSlide 0.3s ease forwards;
        }

        @keyframes underlineSlide {
            from {
                width: 0%;
            }
            to {
                width: 80%;
            }
        }

        form button{
            margin-top:25px;
            width:70px;
            height:30px;
            background:white;
            color:black;
            font-size:14.5px;
            border: 1px solid black;
            border-radius:5px;
            cursor: pointer;
            transition:0.5s;
        }
        form button:hover{
            background: #000;
            color:white;
            box-shadow:3px 4px 7px 2px #adadad;
        }
    </style>
</head>
<body>
    <h2>welcome bake master</h2><br>
    <form action="{{ route('data.store') }}" method="POST">
        @csrf

        <div class="input-group">
            <label for="name">name</label>
            <input type="text" name="name" id="name">
        </div>

        <div class="input-group">
            <label for="email">email</label>
            <input type="text" name="email" id="email">
        </div>

        <button type="submit">submit</button>
    </form>

    <script>
        // انتخاب تمام input‌ها
        const inputs = document.querySelectorAll('input');

        inputs.forEach(input => {
            const inputGroup = input.parentElement;

            // وقتی روی input کلیک شد
            input.addEventListener('focus', function() {
                inputGroup.classList.add('active');
            });

            // وقتی از input خارج شد
            input.addEventListener('blur', function() {
                // اگر input خالی باشد، کلاس active رو بردار
                if (this.value === '') {
                    inputGroup.classList.remove('active');
                }
            });

            // اگر input از قبل مقداری داشت (مثلاً در حالت edit)
            if (input.value !== '') {
                inputGroup.classList.add('active');
            }
        });
    </script>
</body>
</html>
