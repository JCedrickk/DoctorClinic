<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<h1>Edit Doctor</h1>

<div>
    <form action="{{ route('dashboard.update', $doctors->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="{{ $doctors->name }}" required><br><br>
        <label for="specialization">Specialization:</label>
        <input type="text" id="specialization" name="specialization" value="{{ $doctors->specialization }}" required><br><br>

        <button type="submit">Update Doctor</button>




    </form>
</div>

    
</body>
</html>