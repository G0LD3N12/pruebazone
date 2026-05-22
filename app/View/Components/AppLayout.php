<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    public function __construct(
        public string $pageTitle = 'Tu cuenta',
        public string $activeTab = 'cuenta',         // principal | foro | cuenta
        public ?string $activeSubtab = 'cuenta',     // slug del sub-tab activo (null = ninguno)
        public ?string $activeOption = 'principal',  // slug del item activo en "Tus opciones" del sidebar
        public bool $showSubTabs = true,
        public bool $showQuickActions = true,
    ) {
    }

    public function render(): View
    {
        return view('layouts.app');
    }
}
