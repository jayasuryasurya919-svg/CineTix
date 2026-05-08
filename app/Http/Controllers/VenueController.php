<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class VenueController extends Controller
{
    /**
     * Display venues list with filters.
     */
    public function index(Request $request): View
    {
        $venues = $this->getFilteredVenues($request);

        return view('admin.venue.index', compact('venues'));
    }

    /**
     * Get filtered venues based on request parameters.
     */
    private function getFilteredVenues(Request $request)
    {
        $query = Venue::query();
        $admin = auth('admin')->user();

        if ($admin && !$admin->is_owner && $this->supportsVenueColumn('admin_id')) {
            $query->where('admin_id', $admin->id);
        }

        if ($request->filled('q')) {
            $this->applySearchFilter($query, $request->get('q'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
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
                ->orWhere('kota', 'like', "%{$search}%")
                ->orWhere('alamat', 'like', "%{$search}%");
        });
    }

    /**
     * Show form to create new venue.
     */
    public function create(): View
    {
        return view('admin.venue.create');
    }

    /**
     * Store new venue.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateVenueData($request);
        $admin = auth('admin')->user();

        if ($admin && $this->supportsVenueColumn('admin_id')) {
            $validated['admin_id'] = $admin->id;
        }

        Venue::create($validated);

        return redirect()
            ->route('admin.venues.index')
            ->with('success', 'Venue berhasil ditambahkan.');
    }

    /**
     * Show form to edit venue.
     */
    public function edit(Venue $venue): View
    {
        $this->authorizeVenue($venue);

        return view('admin.venue.edit', compact('venue'));
    }

    /**
     * Update existing venue.
     */
    public function update(Request $request, Venue $venue): RedirectResponse
    {
        $this->authorizeVenue($venue);

        $validated = $this->validateVenueData($request);

        $venue->update($validated);

        return redirect()
            ->route('admin.venues.index')
            ->with('success', 'Venue berhasil diperbarui.');
    }

    /**
     * Delete venue.
     */
    public function destroy(Venue $venue): RedirectResponse
    {
        $this->authorizeVenue($venue);

        $venue->delete();

        return redirect()
            ->route('admin.venues.index')
            ->with('success', 'Venue berhasil dihapus.');
    }

    /**
     * Validate venue data from request.
     */
    private function validateVenueData(Request $request): array
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:150'],
            'kota' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric'],
            'longitude' => ['nullable', 'numeric'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        return $validated;
    }

    private function authorizeVenue(Venue $venue): void
    {
        if (!$this->supportsVenueColumn('admin_id')) {
            return;
        }

        $admin = auth('admin')->user();

        if ($admin && $admin->is_owner) {
            return;
        }

        if ($admin && $venue->admin_id === $admin->id) {
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke tempat acara ini.');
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
