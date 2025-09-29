<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Eligibilite;
use Illuminate\Support\Facades\Mail;
use App\Mail\EligibiliteConfirmation;

class EligibiliteController extends Controller
{
    public function submit(Request $request) {
    
        $validator = Validator::make($request->all(), [
            'type' => 'required|string|max:255',
            'surface' => 'required|string|max:255',
            'chauffage' => 'required|string|max:255',
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'telephone' => 'required|digits_between:8,15',
            'email' => 'required|email|max:255',
            'adresse' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)   // pass the validator here
                ->withInput()
                ->withFragment('eligibilite'); // scroll to the form
        }

        $validated = $validator->validated();

        Eligibilite::create($validated);

        return redirect()->route('eligibilite.thanks');

    }

    public function sendMail(Request $request) {
        $lead = Eligibilite::findOrFail($request->id);

        if ($lead->email_sent) {
            return back()->with('error', 'Email déjà envoyé.');
        }

        try {
            Mail::to($lead->email)->send(new EligibiliteConfirmation($lead));

            $lead->email_sent = true;
            $lead->save();

            return back()->with('success', 'Email envoyé à ' . $lead->email);
        } catch (\Exception $e) {
            return back()->with('error', 'Erreur envoi: ' . $e->getMessage());
        }

    }

    public function dashboard() {
        
        $demandes = Eligibilite::latest()->get();
        
        return view('dashboard', compact('demandes'));
    }

    public function clear()
    {
        Eligibilite::truncate(); // deletes all rows
        return redirect()->back()->with('success', 'Toutes les données ont été supprimées.');
    }
}
