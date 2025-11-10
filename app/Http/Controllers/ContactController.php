<?php

namespace App\Http\Controllers;

use App\Models\ContactModel;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // -------------------------------------------
    // Prikaz forme za slanje kontakta (javna forma)
    // -------------------------------------------
    public function index()
    {
        return view('contact'); // prikazuje contact.blade.php
    }

    // -------------------------------------------
    // Prikaz svih kontakata (admin panel)
    // -------------------------------------------
    public function getAllContacts()
    {
        $allContacts = ContactModel::all(); // dohvat svih kontakata iz baze
        return view('admin.all-contacts', compact('allContacts')); // prosleđivanje u view
    }

    // -------------------------------------------
    // Slanje kontakta (iz javne forme)
    // -------------------------------------------
    public function sendContact(Request $request)
    {
        // Validacija podataka
        $request->validate([
            'email' => 'required|string|email',
            'subject' => 'required|string',
            'description' => 'required|string|min:5'
        ]);

        // Snimanje u bazu
        ContactModel::create([
            'email' => $request->get('email'),
            'subject' => $request->get('subject'),
            'message' => $request->get('description')
        ]);

        // Redirekcija nakon slanja
        return redirect("/shop");
    }

    // -------------------------------------------
    // Prikaz forme za edit kontakta (admin)
    // -------------------------------------------
    public function editContact($id)
    {
        $contact = ContactModel::findOrFail($id); // traži kontakt po ID, ako ne postoji baci 404
        return view('admin.editContact', compact('contact')); // prikaz forme sa podacima
    }

    // -------------------------------------------
    // Update kontakta nakon edit forme
    // -------------------------------------------
    public function updateContact(Request $request, $id)
    {
        $contact = ContactModel::findOrFail($id); // traži kontakt po ID

        // Validacija podataka iz edit forme
        $validated = $request->validate([
            'email' => 'required|string|email',
            'subject' => 'required|string',
            'description' => 'required|string|min:5'
        ]);

        // Ažuriranje kontakta
        $contact->email = $validated['email'];
        $contact->subject = $validated['subject'];
        $contact->message = $validated['description'];
        $contact->save(); // čuvanje u bazu

        // Redirekcija nazad sa porukom
        return redirect('/admin/all-contacts')->with('success', 'Kontakt uspešno izmenjen!');
    }

    // -------------------------------------------
    // Brisanje kontakta (admin)
    // -------------------------------------------
    public function destroyContact($id)
    {
        $contact = ContactModel::findOrFail($id); // traži kontakt po ID
        $contact->delete(); // brisanje iz baze

        return redirect('/admin/all-contacts')->with('success', 'Kontakt je obrisan.');
    }
}
