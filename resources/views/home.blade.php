<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<body>
    
    <div class ="navigation bg-primary">

    <div class = "home-view">
        <ul>
            <h1>  Welcome to the Home page </h1>
            <li>
                <a href="{{route('cart')}}">Cart Page</a>
                <a href="route('/cart')">Cart Page</a>
            </li>
            <li>
                <a href="{{route('/shop')}}">Shope Page </a>
                <a href="route('/shop')">Shope Page </a>
            </li>
        </ul>
</div>
</body>
</html>