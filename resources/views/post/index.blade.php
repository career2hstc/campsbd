<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Employees List</title>
</head>
<body>
    <table border="1" width="100%">
        <thead>
            <th> ID</th>
            <th> Name</th>
            <th> Mobile</th>
            <th> Description</th>
            <th> Action</th>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td> {{ $post->id;  }}</td>
                <td> {{ $post->emp_name;  }}</td>
                <td> {{$post->mobile; }}</td>
                <td> {{$post->description; }}</td>
                <td><a href=" {{ route('post.show',$post->id) }}"> View </a> ||
                <a href="{{ route('post.edit',$post->id) }}>" >Edit</a>||
                <td> <form action=" {{ route('post.destroy',$post->id) }}" method="post">
                @csrf
                @method('DELETE')
                
                <button>Delete</button>
            </form>
           </td>
            </tr>
            @endforeach
            <tr> <h1> <a href="<?php echo route('post.create') ?>"> New Employee </a></h1></tr>
        </tbody>
    </table>
    
</body>
</html>