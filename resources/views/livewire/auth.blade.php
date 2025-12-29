 <div class="container-auth">
    <div class="auth-card">

        {{-- Message d'erreur --}}
        @if ($messagerreure)
        <div class="alert-error">
            <p>{{ $messagerreure }}</p>
        </div>
        @endif  

        {{-- Formulaire Connexion --}}
        @if($mode === 'connecter')
        <div class="auth-form-enter">
            <h2 class="mb-4">Connexion</h2>
            <form wire:submit.prevent="connecter">
                <div class="form-group">
                    <label for="email-login">Email :</label>
                    <input id="email-login" type="email" wire:model="email" placeholder="exemple@exemple.com" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="password-login">Mot de passe :</label>
                    <input id="password-login" type="password" wire:model="password" placeholder="mot de passe" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-auth">Connexion</button>
            </form>

            <div class="auth-switch">
                <p style="margin-top:10px; text-align:center;">
                    Pas de compte ? 
                    <a href="javascript:void(0)" wire:click="switchMode" class="auth-link">S’inscrire</a>
                </p>
            </div>
        </div>
        @endif

        {{-- Formulaire Inscription --}}
        @if($mode === 'inscrire')
        <div class="auth-form-enter">
            <h2 class="mb-4">Inscription</h2>
            <form wire:submit.prevent="inscrire">
                <div class="form-group">
                    <label for="name">Nom :</label>
                    <input id="name" type="text" wire:model="name" placeholder="Nom complet" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="email-signup">Email :</label>
                    <input id="email-signup" type="email" wire:model="email" placeholder="exemple@exemple.com" class="form-control" required>
                </div>
                <div class="form-group">
                    <label for="password-signup">Mot de passe :</label>
                    <input id="password-signup" type="password" wire:model="password" placeholder="mot de passe" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-auth">S’inscrire</button>
            </form>

            <div class="auth-switch">
                <p class="mb-0" style="margin-top:10px; text-align:center;">
                    Déjà un compte ? 
                    <a href="javascript:void(0)" wire:click="switchMode" class="auth-link">Se connecter</a>
                </p>
            </div>
        </div>
        @endif

    </div>
</div>
