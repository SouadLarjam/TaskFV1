<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class Auth extends Component
{
    
    public $email;
    public $password;
    public $name;
    //public $passwordconfirm;
    public $mode = 'connecter';
    public $messagerreure;

    public function switchMode()
    {
        $this->mode = $this->mode === 'connecter' ? 'inscrire' : 'connecter';
    }
    public function connecter(){
        $response= Http::post('http://127.0.0.1:8000/api/connecter',['email'=> $this->email,'password'=> $this->password]);

        if (!$response->json('token')) {
          $this->messagerreure = 'Echec de connexion';
          return;
        }

        session(['token'=>$response->json('token')]);

        return redirect('/task');
    }

    public function inscrire(){
        $response = Http::post('http://127.0.0.1:8000/api/inscrire',['name'=> $this->name, 'email'=>$this->email, 'password'=>$this->password]);

        
        if (!$response->json('token')) {
          $this->messagerreure = 'Echec d inscription';
          return;
        }

        session(['token'=>$response->json('token')]);

        return redirect('/task');
    }

    public function render()
    {
        return view('livewire.auth')->layout('layouts.auth');
    }
}
