<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Details</title>
</head>
<body>
    User ID: {{ $post->id }}  </br>
    Name: {{ $post->emp_name }}   </br>
    Mobile: {{ $post->mobile}} </br> 
    Description:  {{ $post->description }} 
</body>
</html>