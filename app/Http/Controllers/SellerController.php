<?php

namespace App\Http\Controllers;
use App\Models\Seller;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rule;

class SellerController extends Controller
{
    public function signupshow()
    {
        return view('account.signupseller');
    }
    public function signup(Request $request)
    {
       
            request()->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'password' => 'required|string|max:8|confirmed',// This checks
            // if password matches confirm_password
            ]);

            // Create a new user instance
            $seller = Seller::create([
                'name'=> request('name'),
                'email'=>request('email'),
                'password'=>Hash::make(request('password'))
            ]);

        
            Session::put('Selleremail',request('email'));
            Session::put('Sellername',request('name'));
            return redirect('/')->with('success', 'User registered successfully!');
    }

    public function signout()
    {
         Session::flush();
        return redirect('/')->with('success', 'User Unregistered successfully!');
    }

    public function loginshow()
    {
        return view('account.Loginseller');
    }

    public function login(Request $request)
    {
                 
            $request->validate([
                'email' => 'required|string|email|max:255',
                'password' => 'required|string|max:8', 
            ]);

            $seller = Seller::where('email', $request->email)->first();

            if ($seller && Hash::check($request->password, $seller->password)) {
                $request->session()->regenerate();
                session([
                    'Selleremail' => $seller->email,
                    'Sellername' => $seller->name, // assuming 'name' field exists
                ]);
                return redirect('/')->with('success', 'Logged in successfully!');
            }
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
                    

                    
    }

    public function addshow()
    {
        return view('seller.addproperty');
    }


    public function add(Request $request)
    {
        // 1. Validate incoming data
        $validated = $request->validate([
            'photo1'      => 'required|image|mimes:jpg|max:2048',
            'photo2'      => 'required|image|mimes:jpg|max:2048',
            'location'    => 'required|string|max:255',
            'status'      => 'required|in:sell,rent',
            'propertyName'=> 'required|string|max:255',
            'description' => 'required|string',
            'price'       => 'required|numeric|min:0',
        ]);

        

        // Store first image
        $image1 = $request->file('photo1');
        $image1Name = $request->propertyName. '1.' . $image1->getClientOriginalExtension();
        $image1->move(public_path('img'), $image1Name);

        // Store second image
        $image2 = $request->file('photo2');
        $image2Name = $request->propertyName. '2.' . $image2->getClientOriginalExtension();
        $image2->move(public_path('img'), $image2Name);

        $seller = Seller::where('email', Session::get('Selleremail'))->first();
         Property::create([
            'name' => $validated['propertyName'],
            'description'   => $validated['description'],
            'location'      => $validated['location'],
            'status'        => $validated['status'],
            'seller_id'     => $seller->id,
            'expected_price'         => $validated['price'],
        ]);

        return redirect('/')->with('success', 'User registered successfully!');

        
    }

    public function removeshow()
    {
        return view('seller.removeproperty');
    }

    public function remove(Request $request)
    {
        $validated = $request->validate([   
             'name' => 'required|string|max:255|exists:properties,name',
        ]);

        $property = Property::where('name', $request->name)->first();
        $property->delete();
         return redirect('/')->with('success', 'User registered successfully!');
    }

     public function editshow()
    {
        return view('seller.editproperty');
    }
    
    public function edit(Request $request)
    {
        $attributeMap = [
            'location'        => 'location',
            'status'          => 'status',
            'description'     => 'description',
            'expected_price'  => 'expected_price',
        ];

        // Validate incoming request
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                Rule::exists('properties', 'name'),
            ],
            'att' => [
                'required',
                'string',
                Rule::in(array_keys($attributeMap)),
            ],
            'new' => [
                'required',
            ],
        ]);
         $seller = Seller::where('email', Session::get('Selleremail'))->first();
        $property = Property::where('name', $validated['name'])->firstOrFail();
        if($property->seller_id != $seller->id){
            return redirect()->back()->withErrors([
                'name' => 'You are not the owner of this property.'
            ]);
         
        }
        // Determine the column to update
        $column = $attributeMap[$validated['att']];

        // Prepare the new value (cast to integer if it's the price column)
        $newValue = $validated['new'];
        if ($column === 'expected_price') {
            $newValue = (int) $newValue; // or floatval() if you need decimals
        }

        // Update the property
        $property->update([$column => $newValue]);

        // Return a success response (you can adjust as needed)
        return redirect('/')->with('success', 'User registered successfully!');
    }


   
}
