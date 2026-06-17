<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Research;
use App\Models\Pengabdian;
use App\Models\SubmissionHki;
use App\Models\Dosen;
use Illuminate\Database\Eloquent\Relations\Relation;
use App\Models\HkiDetail;
use App\Models\BukuDetail;
use App\Models\JurnalDetail;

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
    // ✅ HARUS DI SINI (GLOBAL)
    Relation::morphMap([
        // 'hki' => \App\Models\HkiDetail::class,
        'buku' => \App\Models\BukuDetail::class,
        'jurnal' => \App\Models\JurnalDetail::class,
    ]);

    // View composer tetap di bawah
    View::composer('*', function ($view) {
        $view->with([
            // 'totalResearch' => \App\Models\Research::count(),
            // 'totalPengabdian' => \App\Models\Pengabdian::count(),
            // 'totalPublikasi' => \App\Models\SubmissionHki::count(),
            // 'totalDosen' => \App\Models\Dosen::count(),
        ]);
    });
}
}
