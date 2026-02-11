<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Filament\Support\Facades\FilamentView::registerRenderHook(
            \Filament\View\PanelsRenderHook::HEAD_END,
            fn(): string => '
                <style>
                    .fi-sidebar-nav {
                        height: 100%;
                        display: flex;
                        flex-direction: column;
                    }
                    .fi-sidebar-nav > ul {
                        flex: 1;
                        display: flex;
                        flex-direction: column;
                    }
                    /* Kanban Full Height Fix */
                    .fi-body {
                        height: 100%;
                    }
                    .fi-main-ctn {
                        height: 100%;
                        display: flex; 
                        flex-direction: column;
                    }
                    .fi-page { 
                        flex: 1; 
                        display: flex; 
                        flex-direction: column; 
                    }
                    .filament-kanban-board {
                        flex: 1;
                        display: flex;
                        flex-direction: column;
                        min-height: 0; /* Allow flex shrink */
                    }
                    /* Target the scrolling container */
                    .filament-kanban-board > div.flex.overflow-x-auto {
                        height: 100%;
                        align-items: stretch;
                    }
                    /* Target the columns */
                    .filament-kanban-board > div.flex.overflow-x-auto > div {
                        height: 100%;
                        display: flex;
                        flex-direction: column;
                    }
                    /* Target column content area */
                    .filament-kanban-board > div.flex.overflow-x-auto > div > div.flex-col {
                        flex: 1;
                    }
                </style>
            ',
        );
    }
}
