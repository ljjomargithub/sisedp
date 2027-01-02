<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Models\User;
use App\Mail\NewAccountLink;

class Profile extends Controller
{

    public function __construct()
    {
        $this->middleware('auth'); 
    }

    public function index() {
        
        $user = auth()->user()?->toArray(); 
        return view('profile-settings', compact('user'));
    }

    public function update(Request $request) {

            $user = Auth::user();

            $request['name'] = strtoupper($request['name']);
            // If validation fails, Laravel flashes data back to old() automatically
            $validated = $request->validate([
                'name' => 'required|string|max:50'
            ]);

            // 'email' => 'required|string|email|max:255|unique:users,email,' . Auth::id()

            $user->update($validated);
            return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function UpdatePassword(Request $request) {

            // 1. Validate the password inputs
            $validated = $request->validate([
                'current_password' => 'required|current_password',
                'password'          => 'required|confirmed|min:8', //  Use 'confirmed' here
            ]);

            // 2. Hash and update the password
            Auth::user()->update([
                'password' => Hash::make($validated['password']),
            ]);

            // 3. Redirect back with a success message
            return redirect()->back()->with('success', 'Password updated successfully!');
    }

     public function updatePhoto(Request $request) {

        // 1. Validate that it is an image file and within size limits (e.g., max 2MB)
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $user = Auth::user();

        // 2. If the user already has a custom photo, delete the old file first
        if ($user->photo_path) {
            Storage::disk('public')->delete($user->photo_path);
        }

        // 3. Store the new file in the 'profile-photos' folder inside the public disk
        $path = $request->file('photo')->store('profile-photos', 'public');

        // 4. Save the relative path string into the user's database row
        $user->update([
            'photo_path' => $path
        ]);

        return redirect()->back()->with('success', 'Profile photo updated successfully!');
    }

    public function destroyPhoto() {
        $user = auth()->user();

        // 1. Double check that a custom photo actually exists in the database
        if ($user->photo_path) {
            
            // 2. Delete the physical image asset from the server storage disk
            Storage::disk('public')->delete($user->photo_path);

            // 3. Reset the user table record back to null
            $user->update([
                'photo_path' => null
            ]);

            return redirect()->back()->with('success', 'Profile photo deleted successfully.');
        }

        return redirect()->back()->with('error', 'No custom profile photo found to remove.');
    }

    public function TeachersPage() {
        
        $user = auth()->user()?->toArray();
        $teachers = User::whereIn('role', [1, 2])->get();
        //$teachers = User::exceptMe()->orderBy('name', 'asc');
        //$teachers = User::exceptMe()->orderBy('name', 'asc')->paginate(10);
        //dd($teachers);

        return view('teachers', compact('user','teachers'));
    }

    public function SendLink(Request $request) {
        // 1. Validate the registration data
        $request['name'] = strtoupper($request['name']);
        
        
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users'
        ]);
          

        // 2. Insert the user into the database
        $characters = 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randomPassword = substr(str_shuffle($characters), 0, 6);

        
        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'role'     => '2',
            'password'  => Hash::make("sametoall"),
            'department' => $request['program'],
            'edpid' => $request['edpid']
        ]);
        
        /*
        Mail::to($request['email'])->send(
                new NewAccountLink('Login with your email and use this password ' . $randomPassword)
        );
        */

        // 3. Optional: Automatically log in the newly created user
        // auth()->login($user);

        return redirect()->route('allteachers')->with('success', 'User created successfully!');
    }

}
