<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\ContactInfo;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    // GET CONTACT INFO
    public function getContactInfo()
    {
        try {
            $contactInfo = ContactInfo::limit(1)->get();
            return response()->json($contactInfo[0] ?? []);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // POST CONTACT FORM
    public function sendContact(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string',
                'email' => 'required|email',
                'message' => 'required|string',
            ]);

            Contact::create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Message sent successfully',
            ]);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // GET MESSAGES (ADMIN)
    public function getMessages()
    {
        try {
            $messages = Contact::orderBy('id', 'desc')->get();
            return response()->json($messages);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // UPDATE CONTACT INFO (ADMIN)
    public function updateContactInfo(Request $request, $id = 1)
    {
        try {
            $validated = $request->validate([
                'address' => 'nullable|string',
                'email' => 'nullable|email',
                'phone' => 'nullable|string',
                'city' => 'nullable|string',
                'office_hours' => 'nullable|string',
                'linkedin' => 'nullable|string',
                'instagram' => 'nullable|string',
                'twitter' => 'nullable|string',
                'facebook' => 'nullable|string',
            ]);

            $contactInfo = ContactInfo::findOrFail($id);
            $contactInfo->update($validated);

            return response()->json(['message' => 'Contact info updated']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }

    // DELETE MESSAGE
    public function deleteMessage($id)
    {
        try {
            Contact::findOrFail($id)->delete();
            return response()->json(['message' => 'Message deleted']);
        } catch (\Exception $error) {
            return response()->json(['error' => $error->getMessage()], 500);
        }
    }
}