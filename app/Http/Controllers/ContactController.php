<?php

namespace App\Http\Controllers;
use App\Models\Seller;
use App\Models\Contact;
use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;


class ContactController extends Controller
{
    public function contact(Request $request)
    {   
        
         $request->validate([
            'sellerid' => 'required|exists:sellers,id',
            'message'   => 'required|string|max:5000',
        ]);
        
        contact::create([
            'sellerid' => $request->sellerid,
            'message'   => $request->message,
        ]);

        return back()->with('success', 'Your message has been sent to the owner.');
    }

    public function showmessages()
    {
        return view('contact.messages',['messages'=>Contact::All()]);
    }
    public function SellerMessages()
    {
        $seller = Seller::where('email',Session::get('Selleremail'))->first();
        $messages = Contact::where('sellerid',$seller->id)->get();
        return view('contact.sellerReplay',['messages'=>$messages]);
    }

     public function replay(Request $request)
    {   
        
         $request->validate([
            'messageid' => 'required|exists:contacts,id',
            'message'   => 'required|string|max:5000',
        ]);
        $contact = Contact::find($request->messageid);
        $contact->replay = $request->message;
        $contact->save();
        
        return back()->with('success', 'Your message has been sent to the owner.');
    }
}
