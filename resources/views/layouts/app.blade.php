<!DOCTYPE html>
<html lang="mk">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Првиот роденден на Ханна')</title>
    <link rel="icon" type="image/png" href="{{ asset('bow-icon.png') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>

<body>
    @yield('content')
    <footer class="site-footer">Направено со љубов од <a href="https://www.linkedin.com/in/david-janakievski/"
            rel="noopener noreferrer" target="_blank">
            D.Janakievski. </a></footer>
    @stack('scripts')
</body>

</html>
