<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class ArchiveTask extends Component
{

    public $messagesEreures;
    public $task_archives=[];

    public function mount(){
        if (!session()->has('token')) {
           redirect('/connecter');
           return;
        }

       $this->archiveList();
    }

    public function archiveList(){
        $response = Http::withHeaders(['Authorization'=>'Bearer '.session('token')])
        ->get('http://127.0.0.1:8000/api/task_archives');
        $this->messagesEreures = $response->json('message');

        $this->task_archives = $response->json(); //stocker les tache 

    }


    public function render()
    {
        return view('livewire.archive-task')->layout('layouts.lyt');
    }
}
