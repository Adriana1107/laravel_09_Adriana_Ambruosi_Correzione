<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Mail\contactMail;

use Illuminate\Http\Request;

use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Mail;
use App\Http\Requests\articleRequest;
use App\Http\Controllers\PublicController;


 class PublicController extends Controller
{
    public function welcome(){
        return view('welcome');
    }

    //    public $articles = [
   // ['name' => 'JBL cassa', 'cost' => '30eur', 'genre' => 'musica', 'img' => '/cassa.jpg'],
    // ['name' => 'Borraccia Termica', 'cost' => '14eur', 'genre' => 'sport', 'img' => '/borraccia.jpg']
//];

public function articlesDetail($name)
{
    $article = Article::where('name', $name)->firstOrFail();
    return view('articlesDetail', compact('article'));
}


public function articles(){

    $articles = Article::all();
return view('articoli', ['articles' => $articles]);
    }


    public function contactUs(Request $request){

        $user = $request->input('user'); 
        $email = $request->input('email'); 
        $message = $request->input('message'); 
        $userData = compact('user', 'email', 'message');
        
        try{
            Mail::to($email)->send(new ContactMail($userData));
        }catch(Exception $e){
            return redirect(route('home'))->with('emailError', 'errore durante invio della mail, riprovare');
        }

    return redirect(route('home'))->with('emailSent', 'Hai inviato una email correttamente');

    }

    public function create(){
    return view('articleCreate');
}


public function store(articleRequest $request)
{
    Article::create([
        'name' => $request->input('name'),
        'price' => $request->input('price'),
        'description' => $request->input('description'),
        'img' => $request->file('img')->store('public/img')
    ]);

    return redirect()->route('home')->with('successMessage', 'Hai inserito correttamente il tuo articolo');
}

   

}




