<?php

namespace App\Http\Controllers;

use App\Http\Requests\SaveContact;
use App\Repositories\ContactRepository;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    private $contactRepo;

    public function __construct(ContactRepository $contactRepo)
    {
        $this->contactRepo = $contactRepo;
    }

    public function index()
    {
        return view('contact');
    }

    public function sendContact(SaveContact $request)
    {
        $this->contactRepo->create([
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->description
        ]);

        return redirect("/shop");
    }

    public function getAllContacts()
    {
        $allContacts = $this->contactRepo->all();
        return view('admin.all-contacts', compact('allContacts'));
    }

    public function editContact($id)
    {
        $contact = $this->contactRepo->find($id);
        return view('admin.editContact', compact('contact'));
    }

    public function updateContact(SaveContact $request, $id)
    {
        $this->contactRepo->update($id, [
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->description
        ]);

        return redirect('/admin/all-contacts')->with('success', 'Kontakt uspešno izmenjen!');
    }

    public function destroyContact($id)
    {
        $this->contactRepo->delete($id);
        return redirect('/admin/all-contacts')->with('success', 'Kontakt je obrisan.');
    }
}
