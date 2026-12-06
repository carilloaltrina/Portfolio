<?php

namespace App\Http\Controllers;

use App\Models\CertificateAsset;
use App\Models\Project;
use App\Models\Skill;
use App\Models\WorkExperience;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Schema;

class PortfolioController extends Controller
{
    /**
     * Display the portfolio page.
     */
    public function __invoke(): View
    {
        $supabaseDatabaseIsConfigured = config('database.default') === 'pgsql'
            && filled(config('database.connections.pgsql.url'));

        return view('welcome', [
            'projects' => $supabaseDatabaseIsConfigured
                ? Project::query()->where('is_published', true)->with('assets')->orderByDesc('created_at')->orderByDesc('is_featured')->orderBy('sort_order')->get()
                : collect(),
            'experiences' => $supabaseDatabaseIsConfigured
                ? WorkExperience::query()->where('is_visible', true)->orderByDesc('is_current')->orderByDesc('start_date')->orderBy('sort_order')->get()
                : collect(),
            'skills' => $supabaseDatabaseIsConfigured
                ? Skill::query()->where('is_visible', true)->orderBy('category')->orderBy('sort_order')->get()->groupBy('category')
                : collect(),
            'certificateAssets' => $supabaseDatabaseIsConfigured && Schema::hasTable('certificate_assets')
                ? CertificateAsset::query()->where('is_visible', true)->orderBy('sort_order')->get()
                : collect(),
            'portfolioEmail' => config('services.portfolio.email'),
            'portfolioPhone' => config('services.portfolio.phone'),
            'portfolioPortraitUrl' => config('services.portfolio.portrait_url'),
            'experiencePhotos' => config('services.portfolio.experience_photos'),
            'supabaseDatabaseIsConfigured' => $supabaseDatabaseIsConfigured,
        ]);
    }
}
