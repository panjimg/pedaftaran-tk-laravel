<?php

namespace App\Http\Controllers;

use App\Models\RegistrationBatch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        $batches = $this->publishedBatches();
        $openBatch = $batches->first(fn (RegistrationBatch $batch) => $batch->start_date->lte(today())
            && $batch->end_date->gte(today()));

        return view('welcome', compact('batches', 'openBatch'));
    }

    public function program(): View
    {
        return view('public.program');
    }

    public function fees(): View
    {
        return view('public.fees', ['batches' => $this->publishedBatches()]);
    }

    public function facilities(): View
    {
        return view('public.facilities');
    }

    public function contact(): View
    {
        return view('public.contact');
    }

    private function publishedBatches(): Collection
    {
        return RegistrationBatch::query()
            ->with('academicYear')
            ->withCount([
                'registrations as occupied_tka' => fn (Builder $query) => $query
                    ->where('target_class', 'TK-A')
                    ->whereIn('status', ['ACCEPTED', 'OFFICIAL_STUDENT']),
                'registrations as occupied_tkb' => fn (Builder $query) => $query
                    ->where('target_class', 'TK-B')
                    ->whereIn('status', ['ACCEPTED', 'OFFICIAL_STUDENT']),
            ])
            ->where('is_active', true)
            ->whereHas('academicYear', fn (Builder $query) => $query->where('is_active', true))
            ->orderBy('start_date')
            ->get();
    }
}
