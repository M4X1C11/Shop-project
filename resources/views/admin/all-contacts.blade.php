@extends('layout')

@section('sadrzajStranice')
<div class="container mt-4">
    <h1>Lista kontakata</h1>
    @if($allContacts->isEmpty())
        <p>Nema kontakata u bazi.</p>
    @else
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th class="text-center" style="width: 160px;">Akcije</th>
                </tr>
            </thead>
            <tbody>
                @foreach($allContacts as $contact)
                <tr>
                    <td>{{ $contact->id }}</td>
                    <td>{{ $contact->email }}</td>
                    <td>{{ $contact->subject }}</td>
                    <td>{{ $contact->message }}</td>
                    <td class="text-center">
                        <a href="{{ url('/admin/edit-contact/' . $contact->id) }}" class="btn btn-primary btn-sm me-1">
                            ✏️ Edit
                        </a>
                        <form action="{{ url('/admin/delete-contact/' . $contact->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Da li ste sigurni da želite da obrišete ovaj kontakt?')">
                                🗑️ Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
