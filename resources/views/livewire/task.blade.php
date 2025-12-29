<div class="task-container container">
        @if($messageEreurre)
            <div class="alert alert-danger-custom">
                <i class="fas fa-exclamation-circle me-2"></i>
                {{$messageEreurre}}
            </div>
        @endif

        <div class="task-header">
            <h1 class="h3 mb-0">
                <i class="fas fa-tasks me-2"></i>Mes Tâches
            </h1>
            <button class="btn btn-add-task" data-bs-toggle="modal" data-bs-target="#taskModal" wire:click="ouvrirFormulair">
                <i class="fas fa-plus me-2"></i>Ajouter une tâche
            </button>
        </div>

        <!-- Modal pour les tâches -->
        <div wire:ignore.self class="modal fade" id="taskModal" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form wire:submit.prevent="{{$taskIdD ? 'modifierTask' : 'creeTask'}}">
                        <div class="modal-header">
                            <h5 class="modal-title">
                                <i class="fas fa-{{$taskIdD ? 'edit' : 'plus'}} me-2"></i>
                                {{ $taskIdD ? 'Modifier la tâche' : 'Nouvelle tâche' }}
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label" style="color: var(--primary-medium);">Titre de la tâche *</label>
                                <input class="form-control mb-3" wire:model="title" placeholder="Ex: Préparer la réunion du lundi" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" style="color: var(--primary-medium);">Description</label>
                                <textarea class="form-control mb-3" wire:model="description" placeholder="Détails de la tâche..." rows="4"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" style="color: var(--primary-medium);">Date d'échéance *</label>
                                <input class="form-control" type="date" wire:model="due_date" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-modal-cancel" data-bs-dismiss="modal" type="button">
                                <i class="fas fa-times me-2"></i>Annuler
                            </button>
                            <button class="btn btn-modal-save" type="submit">
                                <i class="fas fa-save me-2"></i>
                                {{ $taskIdD ? 'Modifier' : 'Enregistrer' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Liste des tâches -->
        @if(count($tasks) === 0)
            <div class="text-center py-5">
                <i class="fas fa-clipboard-list" style="font-size: 4rem; color: var(--accent-light); margin-bottom: 20px;"></i>
                <h3 style="color: var(--primary-medium);">Aucune tâche pour le moment</h3>
                <p style="color: var(--primary-medium);">Commencez par ajouter votre première tâche !</p>
                <button class="btn btn-add-task" data-bs-toggle="modal" data-bs-target="#taskModal" wire:click="ouvrirFormulair">
                    <i class="fas fa-plus me-2"></i>Créer ma première tâche
                </button>
            </div>
        @else
            @foreach($tasks as $task)
                <!-- Version réduite de la tâche (affichée par défaut) -->
                <div class="task-card-collapsed" wire:key="collapsed-{{$task['id']}}">
                    <div>
                        <h5 class="task-card-title">{{$task['title']}}</h5>
                        <div class="task-card-date">
                            <i class="far fa-calendar-alt"></i>
                            <span>Échéance : {{$task['due_date']}}</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center">
                        @if(count($task['notes']) > 0)
                            <span class="note-count-badge">
                                <i class="fas fa-sticky-note me-1"></i>{{count($task['notes'])}}
                            </span>
                        @endif
                        <button class="btn btn-expand" wire:click="toggleTaskDetails({{$task['id']}})">
                            <i class="fas fa-chevron-down"></i>
                        </button>
                    </div>
                </div>

                <!-- Version développée de la tâche (cachée par défaut) -->
                @if($expandedTaskId === $task['id'])
                    <div class="task-card-expanded" wire:key="expanded-{{$task['id']}}">
                        <div class="task-card-header">
                            <h3>{{$task['title']}}</h3>
                            <button class="btn btn-collapse" wire:click="toggleTaskDetails({{$task['id']}})">
                                <i class="fas fa-chevron-up"></i>
                            </button>
                        </div>
                        
                        <div class="task-card-body">
                            <div class="task-card-description">
                                <strong><i class="fas fa-align-left me-2"></i>Description :</strong><br>
                                {{$task['description'] ?: 'Aucune description pour cette tâche.'}}
                            </div>
                            
                            <div class="task-card-info">
                                <div class="info-item">
                                    <i class="far fa-calendar-alt"></i>
                                    <span>Échéance : {{$task['due_date']}}</span>
                                </div>
                                <div class="info-item">
                                    <i class="far fa-clock"></i>
                                    <span>Créée le : {{$task['created_at'] ?? 'Non spécifié'}}</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="task-actions">
                            <button class="btn btn-task-action btn-task-edit" data-bs-toggle="modal" data-bs-target="#taskModal" wire:click="preModifierTask({{$task['id']}})">
                                <i class="fas fa-edit me-1"></i> Modifier la tâche
                            </button>
                            <button class="btn btn-task-action btn-task-delete" wire:click="supprimerTask({{$task['id']}})">
                                <i class="fas fa-trash me-1"></i> Supprimer la tâche
                            </button>
                        </div>

                        <!-- Section des notes pour cette tâche -->
                        <div class="notes-section">
                            <h6 class="notes-title">
                                <i class="far fa-sticky-note me-2"></i>Notes
                                <span class="note-count-badge">{{count($task['notes'])}}</span>
                            </h6>
                            
                            @if(count($task['notes']) > 0)
                                <div class="notes-list">
                                    @foreach($task['notes'] as $note)
                                        <div class="note-item">
                                            <div class="note-content">
                                                <i class="fas fa-quote-left me-2" style="color: var(--primary-light);"></i>
                                                {{$note['content']}}
                                            </div>
                                            <div class="note-actions">
                                                <button class="btn btn-note-action btn-note-edit" wire:click="premodifierNote({{$note['id']}}, {{$task['id']}})">
                                                    <i class="fas fa-edit me-1"></i> Modifier
                                                </button>
                                                <button class="btn btn-note-action btn-note-delete" wire:click="supprimerNote({{$note['id']}})">
                                                    <i class="fas fa-trash-alt me-1"></i> Supprimer
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p style="color: var(--primary-medium); font-style: italic; text-align: center; padding: 20px;">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Aucune note pour cette tâche. Ajoutez-en une ci-dessous.
                                </p>
                            @endif

                            <!-- Formulaire d'ajout/modification de note -->
                            <div class="note-form">
                                <textarea class="note-input" 
                                          wire:model="noteContent.{{ $task['id'] }}" 
                                          rows="3"
                                          placeholder="{{ $noteIdD ? 'Modifier la note...' : 'Ajouter une note à cette tâche...' }}"></textarea>
                                <button class="btn btn-note-save" 
                                        wire:click="{{ $noteIdD ? 'modifierNote(' . $task['id'] . ')' : 'creeNote(' . $task['id'] . ')' }}">
                                    <i class="fas fa-{{ $noteIdD ? 'edit' : 'plus' }} me-2"></i>
                                    {{ $noteIdD ? 'Modifier la note' : 'Ajouter la note' }}
                                </button>
                            </div>
                        </div>
                    </div>
                @endif
            @endforeach
        @endif
    </div>