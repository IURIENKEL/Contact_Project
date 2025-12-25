<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactResource;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
    $query = Contact::query();

    if ($request->filled('name')) {
        $query->where('name', 'like', "%{$request->name}%");
    }

    return ContactResource::collection(
        $query->paginate(10)
    );
    }

    public function store(Request $request){
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'nullable|email',
            'phone' => 'required|string|max:20',
        ]);
        $contact = Contact::create($data);
        return new ContactResource($contact);
        
    }

    public function destroy(Contact $contact){
        $contact->delete();

        return response()->json([
            'message' => 'Contato apagado com sucesso!'
        ], 200);
    }
}
