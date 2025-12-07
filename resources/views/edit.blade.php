<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>LARAVEL / JAVASCRIPT</title>
  <style>
   body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f4;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        margin: 0;
    }
    .registration-container {
        background-color: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        width: 350px;
    }
    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #333;
    }
    .form-group {
        margin-bottom: 15px;
    }
    label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #555;
    }
    input[type="text"],
    input[type="email"],
    input[type="password"] {
        width: calc(100% - 22px);
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 4px;
        box-sizing: border-box;
    }
    button {
        background-color: #007bff;
        color: white;
        padding: 12px 20px;
        border: none;
        border-radius: 4px;
        cursor: pointer;
        width: 100%;
        font-size: 16px;
        margin:10px
    }
    .buttonHolder{
        display: flex;
    
    }
    button:hover {
        background-color: #0056b3;
    }
</style>
</head>
<body>
  <div class="registration-container">
    <h1>Edit Item</h1>
   <form action="{{ route('items.update', $item->id) }}" method="POST">
    @csrf
    @method('PUT') {{-- Use PUT for updates laravel action --not javascript --}}

            <label for="name">Name:</label>
            <input type="text" id="name" name="name" value="{{ $item->name }}"><br><br>

            <label for="email">Email:</label>
            <input type="text" id="email" name="email" value="{{ $item->email }}" ><br><br>

            <button type="submit">Update</button>
        </form>
  </div>
</body>
</html>