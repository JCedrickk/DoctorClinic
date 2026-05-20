<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>


<H1>Create Schedule</H1>

<form method="POST" action="{{ route('schedule.store') }}">
@csrf

<br>
<label for="name">Name:</label>
<input type="text", id="name", required>

<br>
<label for="doctorSelect">Doctor:</label>
<label for="doctor_id">Doctor:</label>
<select name="doctor_id" id="doctor_id">
    @foreach ($doctors as $doctor)
        <option value="{{ $doctor->id }}">{{ $doctor->name }}</option>
    @endforeach
</select>
<br>

<label for="description">Type of Appointment</label>
<textarea  type="text" name="description" id="description"> </textarea>
    <br>

    <label for="start_time">Time In:</label>
    <input type="time" id="startTime" name="startTime">

<br>

<label for="end_time">Time Out:</label>
    <input type="time" id="end_time" name="end_time">

<br>


<button action="submit">Create</button>



</form>
    
</body>
</html>