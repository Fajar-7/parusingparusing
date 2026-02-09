<!DOCTYPE html>
<html>
<head>
    <title>Sistem Pengaduan</title>
    <style>
        body{font-family:Arial;margin:40px}
        .red{color:red}
        .yellow{color:orange}
        .green{color:green}
    </style>
</head>
<body>

@if(session('success'))
<div style="color:green">{{ session('success') }}</div>
@endif

@if(session('error'))
<div style="color:red">{{ session('error') }}</div>
@endif

@yield('content')

</body>
</html>