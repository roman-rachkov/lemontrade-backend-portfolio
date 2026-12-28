<!doctype html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <link rel="icon" href="/img/logo.png" type="image/png">

    <title>LemonTrade</title>

    <link rel="stylesheet" href="{{mix('css/app.css')}}">
    <script src="https://www.google.com/recaptcha/api.js?onload=vueRecaptchaApiLoaded&render=explicit" async defer>
    </script>
</head>
<body>

<div id="app">
    <main-component/>
</div>

<script src="{{mix('js/app.js')}}?hash={{(new \Illuminate\Http\File(public_path('js/app.js')))->hashName()}}"></script>
</body>
</html>
