<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <meta name="csrf-token" content="{{ csrf_token() }}"/>
  <title>JavaScript / Laravel Registration</title>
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
   
    <h2>Register Account</h2>
    <div class="form-group">
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" required>
    </div>
    <div class="form-group">
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required>
    </div>
    <div class="form-group">
        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required>
    </div>
    <div class="buttonHolder">
   <button id="submitButton">Register</button>
    <a href="{{url('/home')}}"><button style="background-color:green;color:white;">Home</button></a></div>

</div>

<script>
document.getElementById('submitButton').addEventListener('click', async function() { 
    const name = document.getElementById("name").value;
    const email = document.getElementById("email").value;
    const password = document.getElementById("password").value;

    const formData = new FormData();
    formData.append('name', name); 
    formData.append('email', email); 
    formData.append('password', password); 

    const token = document.querySelector('meta[name="csrf-token"]').content;

   try {
    const response = await fetch("register", {
        method: 'POST',
        headers: {
            "X-CSRF-TOKEN": token
        },
        body:formData,
    });

  
    const result = await response.text();
    alert('Controller result: ' + result);
    console.log('Controller result: ', result);
    //redirect to index page
    window.location.href = "home";
    
} catch (error) {
    console.error('Error:', error.message);
}





});
</script>
</body>
</html>
