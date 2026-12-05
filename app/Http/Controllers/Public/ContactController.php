<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContactRequest;
use App\Services\ContactService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;

class ContactController extends Controller
{
    public function store(StoreContactRequest $request, ContactService $contacts): RedirectResponse
    {
        try {
            $created = $contacts->submit($request->validated());
        } catch (QueryException) {
            return back()->withInput()->withErrors([
                'message' => 'Your message could not be saved. Please try again.',
            ]);
        }

        if (! $created) {
            throw ValidationException::withMessages([
                'message' => 'This message was already submitted. Please wait before sending it again.',
            ]);
        }

        return redirect()->route('contact')->with('status', 'Your message has been submitted.');
    }
}
