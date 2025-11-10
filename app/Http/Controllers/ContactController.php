<?php

namespace App\Http\Controllers;

use App\Models\ContactModel;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // Prikaz forme za slanje kontakta
    public function index()
    {
        return view('contact');
    }

    // Prikaz svih kontakata (admin)
  public function getAllContacts()
{
    $allContacts = ContactModel::all();
    return view('admin.all-contacts', compact('allContacts'));  // OVDE
}


    // Slanje kontakta
    public function sendContact(Request $request)
    {
        $request->validate([
            'email' => 'required|string',
            'subject' => 'required|string',
            'description' => 'required|string|min:5'
        ]);

        ContactModel::create([
            'email' => $request->get('email'),
            'subject' => $request->get('subject'),
            'message' => $request->get('description')
        ]);

        return redirect("/shop");
    }

    // Metoda za edit (samo vraća view za edit)
    public function editContact($id)
    {
        $contact = ContactModel::findOrFail($id);
        return view('editContact', compact('contact'));
    }

    // Delete kontakt
    public function destroyContact($id)
    {
        $contact = ContactModel::findOrFail($id);
        $contact->delete();

        return redirect('/admin/all-contacts')->with('success', 'Kontakt je obrisan.');
    }
}
