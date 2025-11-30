<?php

namespace App\Repositories;

use App\Models\ContactModel;

class ContactRepository
{
    private $contactModel;

    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }

    public function all()
    {
        return $this->contactModel->all();
    }

    public function find($id)
    {
        return $this->contactModel->find($id);
    }

    public function create(array $data)
    {
        return $this->contactModel->create($data);
    }

    public function update($id, array $data)
    {
        $contact = $this->find($id);
        if (!$contact) return null;
        $contact->update($data);
        return $contact;
    }

    public function delete($id)
    {
        $contact = $this->find($id);
        if (!$contact) return false;
        return $contact->delete();
    }
}
