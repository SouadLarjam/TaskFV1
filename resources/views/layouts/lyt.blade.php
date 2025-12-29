<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tasks</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Livewire styles --}}
        @livewireStyles

       <link rel="stylesheet" href="{{ asset('css/task.css') }}">
       <style>
        /* ============================================
   NAVBAR STYLE
   ============================================ */
:root {
    --primary-dark: #4b1c71;
    --primary-medium: #7f4ca5;
    --primary-light: #b57edc;
    --accent-light: #dbb6ee;
    --background: #fff0ff;
}

/* Navbar principale */
.navbar {
    background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-medium) 100%) !important;
    box-shadow: 0 4px 15px rgba(75, 28, 113, 0.3);
    padding: 15px 0;
    border-bottom: 3px solid var(--primary-light);
    margin-bottom: 30px;
    animation: slideDown 0.5s ease;
}

@keyframes slideDown {
    from {
        transform: translateY(-100%);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}

/* Conteneur fluid */
.container-fluid {
    max-width: 1200px;
}

/* Bouton toggler */
.navbar-toggler {
    border: 2px solid var(--accent-light) !important;
    border-radius: 8px;
    padding: 8px 10px;
    transition: all 0.3s ease;
}

.navbar-toggler:hover {
    background-color: rgba(219, 182, 238, 0.2);
    border-color: white !important;
    transform: scale(1.05);
}

.navbar-toggler-icon {
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28219, 182, 238, 0.9%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
}

/* Message Bonjour */
.navbar-nav .nav-item:first-child p {
    color: var(--accent-light) !important;
    font-weight: 600;
    font-size: 1.1rem;
    margin: 0;
    padding: 8px 15px;
    border-radius: 8px;
    background: rgba(255, 255, 255, 0.1);
    display: flex;
    align-items: center;
    gap: 8px;
}

.navbar-nav .nav-item:first-child p::before {
    content: "👋";
    font-size: 1.2rem;
}

/* Liens de navigation */
.nav-link {
    color: white !important;
    font-weight: 500;
    padding: 10px 20px !important;
    border-radius: 10px;
    margin: 0 5px;
    transition: all 0.3s ease;
    position: relative;
}

.nav-link:hover {
    color: var(--accent-light) !important;
    background: rgba(255, 255, 255, 0.1);
    transform: translateY(-2px);
}

.nav-link::after {
    content: '';
    position: absolute;
    bottom: -5px;
    left: 50%;
    transform: translateX(-50%);
    width: 0;
    height: 3px;
    background: var(--accent-light);
    border-radius: 2px;
    transition: width 0.3s ease;
}

.nav-link:hover::after {
    width: 70%;
}

/* Lien Archives spécifique */
.nav-link[href="/archive-task"] {
    display: flex;
    align-items: center;
    gap: 8px;
}

.nav-link[href="/archive-task"]::before {
    content: "📁";
    font-size: 1.1rem;
}

/* Bouton de déconnexion */
.btn-outline-light {
    color: var(--accent-light) !important;
    border-color: var(--accent-light) !important;
    background: transparent;
    border-width: 2px;
    border-radius: 10px;
    padding: 10px 24px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    display: flex;
    align-items: center;
    gap: 8px;
}

.btn-outline-light:hover {
    background: var(--accent-light) !important;
    color: var(--primary-dark) !important;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(219, 182, 238, 0.3);
    border-color: var(--accent-light) !important;
}

.btn-outline-light::before {
    content: "🚪";
    font-size: 1.1rem;
}

/* Navbar collapse */
.navbar-collapse {
    padding: 10px 0;
}

/* Pour les écrans mobiles */
@media (max-width: 991.98px) {
    .navbar-nav .nav-item:first-child p {
        margin-bottom: 15px;
        justify-content: center;
    }
    
    .nav-link {
        margin: 5px 0;
        justify-content: center;
        display: flex;
        align-items: center;
    }
    
    .btn-outline-light {
        width: 100%;
        justify-content: center;
        margin-top: 15px;
    }
    
    .navbar-collapse {
        background: rgba(75, 28, 113, 0.95);
        border-radius: 15px;
        margin-top: 15px;
        padding: 20px;
        border: 2px solid var(--primary-light);
        backdrop-filter: blur(10px);
    }
}

/* Effet de barre supérieure animée */
.navbar::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, 
        transparent 0%, 
        var(--accent-light) 25%, 
        var(--primary-light) 50%, 
        var(--accent-light) 75%, 
        transparent 100%);
    background-size: 200% 100%;
    animation: shimmer 3s infinite linear;
}

@keyframes shimmer {
    0% {
        background-position: -200% 0;
    }
    100% {
        background-position: 200% 0;
    }
}

/* Effet de scroll */
.navbar-scrolled {
    padding: 10px 0 !important;
    box-shadow: 0 4px 20px rgba(75, 28, 113, 0.4) !important;
}
       </style>
 
</head>
<body>

    {{-- NAVBAR --}}
    @if(session()->has('token'))
     <nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <!-- Logo optionnel -->
            <a class="navbar-brand d-none d-lg-flex" href="/" style="color: var(--accent-light); font-weight: 700;">
                <i class="fas fa-tasks me-2"></i>Bonjour
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/task">
                            <i class="fas me-2"></i>mes taches
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/archive-task">
                            <i class="fas fa-archive me-2"></i>Archives
                        </a>
                    </li>
                </ul>

                <form method="POST" action="#" wire:submit.prevent="deconnecter">
                    <button class="btn btn-outline-light">
                        <i class="fas fa-sign-out-alt me-2"></i>Déconnexion
                    </button>
                </form>
            </div>
        </div>
    </nav>

    @endif

    {{-- CONTENU DES PAGES --}}

   {{ $slot }}

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

 <script>
    window.addEventListener('close-modal', () => {
        const modalEl = document.getElementById('taskModal');
        const modal = bootstrap.Modal.getInstance(modalEl) || new bootstrap.Modal(modalEl);
        modal.hide();
    });

    
 </script>

 {{-- Livewire scripts --}}
      @livewireScripts
</body>
</html>