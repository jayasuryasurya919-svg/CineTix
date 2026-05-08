<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Support\PublicAsset;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EventController extends Controller
{
    /**
     * Display events list with filters.
     */
    public function index(Request $request): View
    {
        $events = $this->getFilteredEvents($request);

        return view('admin.event.index', compact('events'));
    }

    /**
     * Get filtered events based on request parameters.
     */
    private function getFilteredEvents(Request $request)
    {
        $query = Event::query();

        if ($this->supportsEventColumn('admin_id')) {
            $query->with('admin');
        }

        $admin = auth('admin')->user();
        if ($admin && !$admin->is_owner && $this->supportsEventColumn('admin_id')) {
            $query->where('admin_id', $admin->id);
        } elseif ($request->get('owner') === 'me' && $admin && $this->supportsEventColumn('admin_id')) {
            $query->where('admin_id', $admin->id);
        }

        if ($request->filled('q')) {
            $this->applySearchFilter($query, $request->get('q'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        return $query->orderBy('created_at')
            ->paginate(10)
            ->withQueryString();
    }

    /**
     * Apply search filter to query.
     */
    private function applySearchFilter($query, string $search): void
    {
        $query->where(function ($sub) use ($search) {
            $sub->where('judul', 'like', "%{$search}%")
                ->orWhere('genre', 'like', "%{$search}%")
                ->orWhere('rating', 'like', "%{$search}%");
        });
    }

    /**
     * Show form to create new event.
     */
    public function create(): View
    {
        return view('admin.event.create');
    }

    /**
     * Store new event.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateEventData($request);

        if ($request->hasFile('poster')) {
            $validated['poster'] = $this->storePoster($request);
        }

        if ($request->hasFile('ticket_logo_file')) {
            $validated['ticket_logo_url'] = $this->storeTicketLogo($request);
        }

        // Assign admin_id to the event
        $admin = auth('admin')->user();
        if ($admin && $this->supportsEventColumn('admin_id')) {
            $validated['admin_id'] = $admin->id;
        }

        $validated = $this->filterPayloadForExistingColumns($validated);
        Event::create($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil ditambahkan.');
    }

    /**
     * Show form to edit event.
     */
    public function edit(Event $event): View
    {
        // Check authorization - only event owner or owner admin can edit
        $this->authorizeEvent($event);

        return view('admin.event.edit', compact('event'));
    }

    /**
     * Show event detail page.
     */
    public function show(Event $event): View
    {
        $event->load([
            'admin',
            'jadwals' => fn ($query) => $query->with('studio.venue')->orderBy('tanggal')->orderBy('jam_mulai')->limit(5),
        ]);

        return view('admin.event.show', compact('event'));
    }

    /**
     * Update existing event.
     */
    public function update(Request $request, Event $event): RedirectResponse
    {
        // Check authorization - only event owner or owner admin can update
        $this->authorizeEvent($event);

        $validated = $this->validateEventData($request);

        if ($request->hasFile('poster')) {
            $this->deletePoster($event->poster);
            $validated['poster'] = $this->storePoster($request);
        } else {
            unset($validated['poster']);
        }

        if ($request->hasFile('ticket_logo_file')) {
            $this->deleteTicketLogo($event->ticket_logo_url);
            $validated['ticket_logo_url'] = $this->storeTicketLogo($request);
        }

        $validated = $this->filterPayloadForExistingColumns($validated);
        $event->update($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil diperbarui.');
    }

    /**
     * Delete event.
     */
    public function destroy(Event $event): RedirectResponse
    {
        // Check authorization - only event owner or owner admin can delete
        $this->authorizeEvent($event);

        $this->deletePoster($event->poster);
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Event berhasil dihapus.');
    }

    private function authorizeEvent(Event $event): void
    {
        if (!$this->supportsEventColumn('admin_id')) {
            return;
        }

        $admin = auth('admin')->user();

        if ($admin && $admin->is_owner) {
            return;
        }

        if ($admin && $event->admin_id === $admin->id) {
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke acara ini.');
    }

    /**
     * Export events to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $events = $this->getFilteredEventsForExport($request);
        $filename = 'laporan_event_' . now()->format('Ymd_His') . '.csv';

        return response()->streamDownload(
            fn () => $this->generateCsv($events),
            $filename,
            ['Content-Type' => 'text/csv']
        );
    }

    /**
     * Get filtered events for export.
     */
    private function getFilteredEventsForExport(Request $request)
    {
        $query = Event::query();

        if ($this->supportsEventColumn('admin_id')) {
            $query->with('admin');
        }

        $admin = auth('admin')->user();
        if ($admin && !$admin->is_owner && $this->supportsEventColumn('admin_id')) {
            $query->where('admin_id', $admin->id);
        } elseif ($request->get('owner') === 'me' && $admin && $this->supportsEventColumn('admin_id')) {
            $query->where('admin_id', $admin->id);
        }

        if ($request->filled('q')) {
            $this->applySearchFilter($query, $request->get('q'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        return $query->orderByDesc('id')->get();
    }

    /**
     * Generate CSV content from events.
     */
    private function generateCsv($events): void
    {
        $output = fopen('php://output', 'w');
        fputcsv($output, ['ID', 'Judul', 'Genre', 'Durasi', 'Rating', 'Status', 'Dibuat Oleh']);

        foreach ($events as $event) {
            fputcsv($output, [
                $event->id,
                $event->judul,
                $event->genre ?? '-',
                $event->durasi,
                $event->rating ?? '-',
                $event->is_active ? 'Aktif' : 'Nonaktif',
                $this->formatEventCreator($event),
            ]);
        }

        fclose($output);
    }

    /**
     * Format event creator for export.
     */
    private function formatEventCreator(Event $event): string
    {
        $creator = $event->admin;

        if (!$creator) {
            return 'Tidak tercatat';
        }

        return trim(($creator->name ?? 'Admin') . ' <' . ($creator->email ?? '-') . '>');
    }

    /**
     * Validate event data from request.
     */
    private function validateEventData(Request $request): array
    {
        $posterRule = $request->isMethod('post')
            ? ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048']
            : ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'];
        $currentEvent = $request->route('event');

        $isWeddingEvent = $this->looksLikeWeddingEvent([
            'judul' => $request->input('judul'),
            'genre' => $request->input('genre') ?: $request->input('genre_choice'),
            'deskripsi' => $request->input('deskripsi'),
        ]);

        $invitationPasswordRules = ['nullable', 'string', 'min:6', 'max:60', 'confirmed'];

        if ($isWeddingEvent && $request->isMethod('post')) {
            $invitationPasswordRules[0] = 'required';
        }

        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:150'],
            'genre' => ['nullable', 'string', 'max:100'],
            'durasi' => ['required', 'integer', 'min:1'],
            'rating' => ['nullable', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string'],
            'poster' => $posterRule,
            'is_active' => ['nullable', 'boolean'],
            'ticket_template' => ['nullable', 'string', 'in:classic,modern,minimal,dark,light'],
            'ticket_primary_color' => ['nullable', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'],
            'ticket_secondary_color' => ['nullable', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'],
            'ticket_accent_color' => ['nullable', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'],
            'ticket_text_color' => ['nullable', 'string', 'regex:/^#[a-fA-F0-9]{6}$/'],
            'ticket_logo_url' => ['nullable', 'url', 'max:500'],
            'ticket_logo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'ticket_custom_css' => ['nullable', 'string'],
            'ticket_footer_text' => ['nullable', 'string', 'max:200'],
            'invitation_password' => $invitationPasswordRules,
        ], [
            'poster.required' => 'Poster event wajib diisi.',
            'poster.image' => 'File poster harus berupa gambar.',
            'poster.mimes' => 'Format poster harus jpg, jpeg, png, atau webp.',
            'poster.max' => 'Ukuran poster maksimal 2MB.',
            'invitation_password.required' => 'Kata sandi undangan wajib diisi untuk acara pernikahan.',
        ]);

        if (
            $isWeddingEvent
            && !$request->isMethod('post')
            && blank($validated['invitation_password'] ?? null)
            && blank($currentEvent?->invitation_password)
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'invitation_password' => 'Acara pernikahan wajib memiliki kata sandi undangan sebelum disimpan.',
            ]);
        }

        if ($request->isMethod('put') || $request->isMethod('patch')) {
            if (blank($validated['invitation_password'] ?? null)) {
                unset($validated['invitation_password']);
            }
        }

        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);

        // Set defaults for ticket colors if not provided
        $validated['ticket_primary_color'] = $validated['ticket_primary_color'] ?? '#2563eb';
        $validated['ticket_secondary_color'] = $validated['ticket_secondary_color'] ?? '#0ea5e9';
        $validated['ticket_accent_color'] = $validated['ticket_accent_color'] ?? '#60a5fa';
        $validated['ticket_text_color'] = $validated['ticket_text_color'] ?? '#ffffff';
        $validated['ticket_template'] = $validated['ticket_template'] ?? 'classic';

        return $validated;
    }

    private function looksLikeWeddingEvent(array $attributes): bool
    {
        $haystack = Str::lower(trim(implode(' ', array_filter([
            (string) ($attributes['judul'] ?? ''),
            (string) ($attributes['genre'] ?? ''),
            (string) ($attributes['deskripsi'] ?? ''),
        ]))));

        foreach (['pernikahan', 'wedding', 'nikah', 'resepsi', 'akad'] as $keyword) {
            if (str_contains($haystack, $keyword)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Store poster file and return path.
     */
    private function storePoster(Request $request): string
    {
        return PublicAsset::storeUploadedFile($request->file('poster'), 'uploads/posters');
    }

    private function storeTicketLogo(Request $request): string
    {
        return PublicAsset::storeUploadedFile($request->file('ticket_logo_file'), 'uploads/ticket-logos');
    }

    /**
     * Delete poster file if exists.
     */
    private function deletePoster(?string $posterPath): void
    {
        PublicAsset::delete($posterPath);
    }

    private function deleteTicketLogo(?string $ticketLogoPath): void
    {
        PublicAsset::delete($ticketLogoPath);
    }

    /**
     * Drop request fields that do not exist in the current events schema.
     * This keeps create/update working on hosting instances that have not run every migration yet.
     */
    private function filterPayloadForExistingColumns(array $payload): array
    {
        static $columns = null;

        if ($columns === null) {
            $columns = Schema::getColumnListing('events');
        }

        return array_intersect_key($payload, array_flip($columns));
    }

    /**
     * Check whether the events table already contains a given column.
     */
    private function supportsEventColumn(string $column): bool
    {
        static $supportMap = [];

        if (!array_key_exists($column, $supportMap)) {
            $supportMap[$column] = Schema::hasColumn('events', $column);
        }

        return $supportMap[$column];
    }
}
