<!DOCTYPE html>
<html>
<head>
    <title>Student Registration</title>
</head>
<body>

<h2>Student Registration</h2>

<form action="{{ route("sd_store") }}" method="POST">
    @csrf

    <label>First Name:</label><br>
    <input type="text" name="first_name" required><br><br>

    <label>Last Name:</label><br>
    <input type="text" name="last_name" required><br><br>

    <label>Phone Number:</label><br>
    <input type="text" name="mobile" required><br><br>

    <label>Department:</label><br>
    <select name="dep" required>
        <option value="" disabled selected>Select Department</option>
        @foreach($dep as $department)
            <option value="{{ $department->id }}">{{ $department->department }}</option>
        @endforeach
    </select><br><br>

    <button type="submit">Submit</button>
</form>

</body>
</html>
