<?php

namespace App\Http\Controllers;

use App\Models\Studio;
use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudioController extends Controller
{
    /**
     * Display studios list with filters.
     */
    public function index(Request $request): View
    {
        $studios = $this->getFilteredStudios($request);
        $venues = $this->getActiveVenues();

        return view('admin.studio.index', compact('studios', 'venues'));
    }

    /**
     * Get filtered studios based on request parameters.
     */
    private function getFilteredStudios(Request $request)
    {
        $query = Studio::with('venue');
        $admin = auth('admin')->user();

        if ($admin && !$admin->is_owner && $this->supportsStudioColumn('admin_id')) {
            $query->where('admin_id', $admin->id);
        }

        if ($request->filled('q')) {
            $this->applySearchFilter($query, $request->get('q'));
        }

        if ($request->filled('venue_id')) {
            $query->whereHas('venue', fn ($q) => $q->whereKey($request->venue_id));
        }

        return $query->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Apply search filter to query.
     */
    private function applySearchFilter($query, string $search): void
    {
        $query->where(function ($sub) use ($search) {
            $sub->where('nama', 'like', "%{$search}%")
                ->orWhere('keterangan', 'like', "%{$search}%");
        });
    }

    /**
     * Get active venues for dropdown.
     */
    private function getActiveVenues()
    {
        $query = Venue::where('is_active', true);
        $admin = auth('admin')->user();

        if ($admin && !$admin->is_owner && $this->supportsVenueColumn('admin_id')) {
            $query->where('admin_id', $admin->id);
        }

        return $query->orderBy('nama')->get();
    }

    /**
     * Show form to create new studio.
     */
    public function create(): View
    {
        $venues = $this->getActiveVenues();

        return view('admin.studio.create', compact('venues'));
    }

    /**
     * Store new studio.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateStudioData($request);
        $admin = auth('admin')->user();

        if ($admin && $this->supportsStudioColumn('admin_id')) {
            $validated['admin_id'] = $admin->id;
        }

        Studio::create($validated);

        return redirect()
            ->route('admin.studios.index')
            ->with('success', 'Studio berhasil ditambahkan.');
    }

    /**
     * Show form to edit studio.
     */
    public function edit(Studio $studio): View
    {
        $this->authorizeStudio($studio);

        $venues = $this->getActiveVenues();

        return view('admin.studio.edit', compact('studio', 'venues'));
    }

    /**
     * Update existing studio.
     */
    public function update(Request $request, Studio $studio): RedirectResponse
    {
        $this->authorizeStudio($studio);

        $validated = $this->validateStudioData($request);

        $studio->update($validated);

        return redirect()
            ->route('admin.studios.index')
            ->with('success', 'Studio berhasil diperbarui.');
    }

    /**
     * Delete studio.
     */
    public function destroy(Studio $studio): RedirectResponse
    {
        $this->authorizeStudio($studio);

        $studio->delete();

        return redirect()
            ->route('admin.studios.index')
            ->with('success', 'Studio berhasil dihapus.');
    }

    /**
     * Bulk delete studios.
     */
    public function bulkDestroy(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'studio_ids' => ['required', 'array', 'min:1'],
            'studio_ids.*' => ['integer', 'exists:studios,id'],
        ]);

        $query = Studio::whereIn('id', $validated['studio_ids']);
        $admin = auth('admin')->user();

        if ($admin && !$admin->is_owner && $this->supportsStudioColumn('admin_id')) {
            $query->where('admin_id', $admin->id);
        }

        $query->delete();

        return redirect()
            ->route('admin.studios.index')
            ->with('success', 'Stage terpilih berhasil dihapus.');
    }

    /**
     * Export studios to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $studios = $this->getFilteredStudiosForExport($request);
        $filename = 'laporan_studio_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(
            fn () => $this->generateCsv($studios),
            $filename,
            ['Content-Type' => 'text/csv']
        );
    }

    /**
     * Get filtered studios for export.
     */
    private function getFilteredStudiosForExport(Request $request)
    {
        $query = Studio::with('venue');
        $admin = auth('admin')->user();

        if ($admin && !$admin->is_owner && $this->supportsStudioColumn('admin_id')) {
            $query->where('admin_id', $admin->id);
        }

        if ($request->filled('q')) {
            $this->applySearchFilter($query, $request->get('q'));
        }

        return $query->orderByDesc('id')->get();
    }

    /**
     * Generate CSV content from studios.
     */
    private function generateCsv($studios): void
    {
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Nama', 'Venue', 'Keterangan', 'Dibuat Oleh']);

        foreach ($studios as $studio) {
            fputcsv($output, [
                $studio->id,
                $studio->nama,
                $studio->venue?->nama ?? '-',
                $studio->keterangan ?? '-',
                'Tidak tercatat',
            ]);
        }

        fclose($output);
    }

    /**
     * Validate studio data from request.
     */
    private function validateStudioData(Request $request): array
    {
        return $request->validate([
            'venue_id' => ['nullable', 'exists:venues,id'],
            'nama' => ['required', 'string', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ]);
    }

    private function authorizeStudio(Studio $studio): void
    {
        if (!$this->supportsStudioColumn('admin_id')) {
            return;
        }

        $admin = auth('admin')->user();

        if ($admin && $admin->is_owner) {
            return;
        }

        if ($admin && $studio->admin_id === $admin->id) {
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke ruang/panggung ini.');
    }

    private function supportsStudioColumn(string $column): bool
    {
        static $supportMap = [];

        if (!array_key_exists($column, $supportMap)) {
            $supportMap[$column] = Schema::hasColumn('studios', $column);
        }

        return $supportMap[$column];
    }

    private function supportsVenueColumn(string $column): bool
    {
        static $supportMap = [];

        if (!array_key_exists($column, $supportMap)) {
            $supportMap[$column] = Schema::hasColumn('venues', $column);
        }

        return $supportMap[$column];
    }
}
