<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee create</title>
</head>
<body>
    <h1> Employee Registration Form</h1>
     <form action="{{ route('post.update',$post->id)}} " method="post">
                @csrf
                @method('PUT')
        <input type="text" value=" {{ $post->emp_name; }}" name="emp_name" placeholder=" Employee Name"> </br></br>
        <input type="text" value="{{ $post->mobile; }}"name="mobile" placeholder="Mobile No"> </br></br>
        <textarea name="description" cols="30" rows="10" placeholder="Description"> {{ $post->description; }}</textarea></br></br>
        <button>Submit</button>
    </form>
</body>
</html>