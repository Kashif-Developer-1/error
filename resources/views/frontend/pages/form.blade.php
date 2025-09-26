<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        input {
            width: 100%;
            height: 30px;
            border-radius: 20px;
            border: 2px solid red;
            outline-color: teal;

        }

        label {
            color: rgba(12, 76, 85, 0.849);

        }

        button {
            margin: 40px;
            padding: 20px;
            border-radius: 20px;
            background-color: rgba(0, 0, 128, 0.705);
            border: none;

        }

        button:hover {
            background-color: transparent;
            border: 2px solid navy
        }
    </style>
</head>

<body>
    <h1>This is my first Back End Form</h1>
    <form action="{{ route('formstore') }}" method="POST">
        @csrf
        <label for="name"><b> Name</b></label><br>
        <input type="text" n ame="name"><br>
        <label for ="email">Email</label><br>
        <input type="email" name="name" id="">
        <button type="submit"><b>Submit</b></button><br>
    </form>
</body>

</html>
