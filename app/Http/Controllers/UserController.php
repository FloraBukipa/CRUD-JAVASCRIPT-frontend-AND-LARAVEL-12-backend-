<?php
namespace App\Http\Controllers;

use App\Models\User;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Validator;

use Illuminate\Validation\ValidationException;

class UserController extends Controller
{

    public function index()
        {
            $items = User::all(); // Fetch all items
            return view('index', compact('items')); // Pass to your view
        }

    public function getData()
        {
            $items = User::all();
            return response()->json($items); // Return as JSON for Javascript
        }

 public function show($id)
        {
            $item = User::findOrFail($id);
            return view('edit', compact('item')); // Pass single item to edit view
        }


       public function update(Request $request, $id)
    {
            $data[] = $request->all();
            
        
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6', // Password is optional for update
        ]);

        $user = User::findOrFail($id);
        $user->fill($request->all());

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password); // Hash the password if provided
        }

        $user->save(); // Save the updated user
        return redirect()->route('home')->with('success', 'User updated successfully!');
      
    }

    public function destroy($id)
    {
       
        $user = User::findOrFail($id);
        $user->delete();
       return response()->json(['message' => 'User deleted successfully!']);
        
    }










    public function register(Request $request)
    {
        
        $data[] = $request->all();

             $validator = Validator::make($request->all(), [
          'name' => 'required |string|min:3|max:30',
          'email' => 'required | email |unique:users,email',
          'password' => 'required',   
           
      ], [         
            'name.required' => 'NAME is required',
            'email.required' => 'EMAIL is required',
            'password.required' => 'PASSWORD  is required',
          ]);
          
      // Return the message
      if($validator->fails()){
      
        return response()->json($validator->errors(), 404);

        }
        // Hash the password before saving
       $validatedData = $validator->validated();

       $validatedData['password'] = bcrypt($validatedData['password']);
        
        // Create a new user
        User::create($validatedData);

        // Return a success response
        return response()->json(['message' => 'Registration Successful'], 201);
       
    }
















}


