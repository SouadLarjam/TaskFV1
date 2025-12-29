<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;

class Task extends Component
{
    public $messageEreurre;
    public $title, $description, $due_date, $content;
    public $tasks =[];
    public $taskIdD= null;
    public $noteContent =[]; // reso le probleme des variable partagee ou shared state issue
    public $noteIdD= null;
    public $expandedTaskId = null;

    public function toggleTaskDetails($taskId)
{
    if ($this->expandedTaskId === $taskId) {
        $this->expandedTaskId = null;
    } else {
        $this->expandedTaskId = $taskId;
        // Émettre un événement pour le scroll automatique
        $this->dispatch('task-expanded');
    }
}

    public function mount(){
        if (!session()->has('token')) {
            redirect('/connecter');
            return;
        }

       $this->affiche();
    }

    public function affiche(){
        $response = Http::withHeaders(['Authorization'=> 'Bearer '.session('token')])
        ->get('http://127.0.0.1:8000/api/tasks');
        if ($response->ok()){$this->tasks = $response->json();}
        else{ $this->messageEreurre='Erreure de chargemeent des taches';}
    }

    public function ouvrirFormulair(){
        $this->reset(['title','description','due_date','taskIdD']);
    }

    public function creeTask(){
        $response = Http::withHeaders(["Authorization"=> 'Bearer '.session('token'),])
        ->post('http://127.0.0.1:8000/api/tasks',['title'=>$this->title, 'description'=>$this->description, 'due_date'=>$this->due_date ? $this->due_date . ' 00:00:00'
            : null,]);

       $this->messageEreurre = $response->json('message')?? collect($response->json('errors') ?? [])->flatten()->first()?? 'Erreur inconnue';
       $this->affiche();
       $this->dispatch('close-modal'); 
    }

    public function preModifierTask($taskId){
        $task = collect($this->tasks)->firstWhere('id', $taskId);
        $this->taskIdD =$taskId;
        $this->title = $task['title'];
        $this->description =$task['description'];
        $this->due_date = substr($task['due_date'],0,10);
    }

    public function modifierTask(){
        if (!$this->taskIdD) {return;}

        $response = Http::withHeaders(['Authorization'=> 'Bearer '.session('token')])
        ->put("http://127.0.0.1:8000/api/tasks/{$this->taskIdD}", ['title'=>$this->title,'description'=>$this->description, 'due_date'=>$this->due_date ? $this->due_date . ' 00:00:00' : null,]);
        $this->messageEreurre = $response->json('message')?? collect($response->json('errors') ?? [])->flatten()->first()?? 'Erreur inconnue';
        $this->taskIdD=null;
        $this->title=$this->description =$this->due_date ='';
        $this->affiche();
        $this->dispatch('close-modal'); 

    }

    public function supprimerTask($taskId){
        $response = Http::withHeaders(['Authorization'=>'Bearer '.session('token')])
        ->delete("http://127.0.0.1:8000/api/tasks/$taskId");
        $this->messageEreurre = $response->json('message')?? collect($response->json('errors') ?? [])->flatten()->first()?? 'Erreur inconnue';
        $this->affiche();

    }

    //Notes 
    public function creeNote($taskId){
        $content= $this->noteContent[$taskId] ?? '';
        $response= Http::withHeaders(['Authorization'=>'Bearer '.session('token'),'Accept' => 'application/json'])
        ->post("http://127.0.0.1:8000/api/tasks/{$taskId}/notes", ['content'=>$content]);
        $this->messageEreurre = $response->json('message')?? collect($response->json('errors') ?? [])->flatten()->first()?? 'Erreur inconnue';
        $this->noteContent[$taskId] = ''; 
        $this->affiche();

    }

    public function premodifierNote($noteId , $taskId){
        $note = collect($this->tasks)->pluck('notes')->flatten(1)->firstWhere('id',$noteId);
        $this->noteIdD = $noteId;
        $this->noteContent[$taskId] = $note['content'];
    }

    public function modifierNote($taskId){
        if(!$this->noteIdD){return;}
        $response= Http::withHeaders(['Authorization'=>'Bearer '.session('token')])
        ->put("http://127.0.0.1:8000/api/notes/{$this->noteIdD}",['content'=>$this->noteContent[$taskId]]);
        $this->messageEreurre = $response->json('message')?? collect($response->json('errors')?? [])->flatten()->first()?? 'Erreur inconnue';
        $this->noteIdD= null;
        $this->noteContent[$taskId] = '';
        $this->affiche();
    }

    public function supprimerNote($noteId){
        $response = Http::withHeaders(['Authorization'=>'Bearer '.session('token')])
        ->delete("http://127.0.0.1:8000/api/notes/{$noteId}");
        $this->messageEreurre = $response->json('message')??collect($response->json('errors')??[])->flatten()->first()??'Erreur inconnue';
        $this->affiche();
    }

    public function render()
    {
        return view('livewire.task')->layout('layouts.lyt');
    }
}
