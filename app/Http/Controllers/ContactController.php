<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Contact;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'nullable',
            'message' => 'required'
        ]);

        Contact::create($request->all());

        return redirect('/contact')->with('success', 'Pesan berhasil dikirim!');
    }

    // CRUD tambahan jika diperlukan
    public function list()
    {
        $contacts = Contact::all();
        return view('admin.contacts.index', compact('contacts'));
    }
}
