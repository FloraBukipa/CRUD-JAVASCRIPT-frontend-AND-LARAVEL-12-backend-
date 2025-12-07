<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>JAVASCRIPT / LARAVEL </title>
<style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items:flex-start;
            min-height: 100vh;
            
            margin-top: 20px;
        }
	      .user-container {
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 80%;
        }	
		
  table {
  border-collapse: collapse; /* Collapses borders between cells */
  width: 100%; /* Sets table width */
}

th, td {
  border: 1px solid #ddd; /* Adds borders to cells */
  padding: 8px; /* Adds padding inside cells */
  text-align: left; /* Aligns text to the left */
}

th {
  background-color: #f2f2f2; /* Sets background color for header cells */
}
.btn-edit{
  background-color:blue;
  border-radius: 10px;
  padding: 5px;
  color:white;
  border:none;
  min-width:50px;
  margin:10px;
}
.btn-delete{
  background-color:red;
  border-radius: 10px;
  padding: 5px;
  color:white;
  border:none;
  min-width:50px;
    margin:10px;
}
</style>

</head>
<body>


<div class="user-container">
    <div style="float:left; "><a href="{{url('/register')}}"><button style="background-color:green;margin:20px;padding:10px;color:white;border-radius:10px;border:none;">Register</button></a></div>
    <div><h2>User Information</h2></div>
  <table id="dataTable">
  <thead>
    <tr>
       <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Action</th>
    </tr>
  </thead>
  <tbody>
   <!--data from javascript -->

  </tbody>
</table>
</div>

<script>
     document.addEventListener('DOMContentLoaded', function() {
                fetch('items/data') // Fetch data from Laravel backend
                 .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json();
        })
                    .then(data => {
                        const tableBody = document.querySelector('#dataTable tbody');
                        data.forEach(item => {
                            const row = document.createElement('tr');

                            const idCell = document.createElement('td');
                            idCell.textContent = item.id;
                            row.appendChild(idCell);

                            const nameCell = document.createElement('td');
                            nameCell.textContent = item.name;
                            row.appendChild(nameCell);

                            const descCell = document.createElement('td');
                            descCell.textContent = item.email;
                            row.appendChild(descCell);

                            const actionsCell = document.createElement('td');
                            const editButton = document.createElement('button');
                            editButton.textContent = 'Edit';
                            editButton.className = 'btn-edit'; 
                            editButton.addEventListener('click', () => {
                                window.location.href = `items/${item.id}/edit`; 
                            });
                            actionsCell.appendChild(editButton);

    const deleteButton = document.createElement('button');
            deleteButton.textContent = 'Delete';
            deleteButton.className = 'btn-delete'; 
            deleteButton.addEventListener('click', () => {
              // Implement delete functionality here
              
              deleteItem(item.id);
           
              console.log(`Delete item with ID: ${item.id}`);
            });
            actionsCell.appendChild(deleteButton);


                            row.appendChild(actionsCell);

                            tableBody.appendChild(row);
                        });
                    })
                    .catch(error => console.error('Error fetching data:', error));
            });




//delete function
       function deleteItem(id) {
        if (confirm(`Are you sure you want to delete item with ID: ${id}?`)) {
            fetch(`delete/${id}`, {
                method: 'GET',
            })
            .then(response => {
                if (response.ok) {
                    console.log(`Item with ID: ${id} deleted successfully.`);
                    // Optionally, refresh the table or remove the row from the DOM
                 window.location.href = `home`; // Redirect to home page
                  } else {
                    console.error('Failed to delete item:', response.statusText);
                }
            })
            .catch(error => console.error('Error deleting item:', error));
        }
    }
</script>

</body>
</html>