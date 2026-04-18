<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee create</title>
</head>
<body>
    <h1> <a href="{{ route('post.index') }}"> User List </a></h1>
    <h1> Employee Registration Form</h1>
    <form action=" {{route('post.store') }}" method="post">
        @csrf
        <input type="text" name="emp_name" placeholder=" Employee Name"> </br></br>
        <input type="text" name="mobile" placeholder="Mobile No"> </br></br>
        <textarea name="description" cols="30" rows="10" placeholder="Description"></textarea></br></br>
        <button>Submit</button>
    </form>
</body>
</html>