<?php

public function boot(): void
{
    Gate::define('see-reports', fn (User $user) => $user->is_manager);
}
