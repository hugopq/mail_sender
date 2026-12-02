<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactEmail;


class ContactFormController extends Controller
{
    public function create(){
        return view('contact');
    }

    public function store(Request $request){

        $validated = $request->validate([
            'name'  => ['required', 'string', 'max:100'],
            'message'=> ['required', 'string', 'min:10', 'max:2000'],
        ]);

        $mailable = new ContactEmail($validated['name'], $validated['message']);

        try {
            $mail = Mail::to('hugo.perdigao@staff.uma.pt')->send($mailable);

            return redirect()->back()
                    ->with('success', "Obrigado {$validated['name']}, a tua mensagem foi enviada!");
        } catch (\Exception $e) {
            \Log::error('Erro ao enviar email: ' . $e->getMessage());
            return redirect()->back()
                ->withErrors(['message' => 'Ocorreu um erro ao processar a sua mensagem: ']);
        }
    }
}
