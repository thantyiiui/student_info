<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Students Information</h2>
 <ul>
    @foreach($users as $student)
    <li>{{ $student->name }} - {{ $student->email }}</li>
    @endforeach
 </ul>
</body>
</html>