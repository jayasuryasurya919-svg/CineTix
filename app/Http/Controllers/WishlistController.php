<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /**
     * Display admin wishlists list with filters.
     */
    public function index(Request $request): View
    {
        $wishlists = $this->getFilteredWishlists($request);
        $stats = $this->calculateWishlistStats();
        $users = User::orderBy('name')->get();
        $events = Event::orderBy('judul')->get();

        return view('admin.wishlist.index', compact('wishlists', 'stats', 'users', 'events'));
    }

    /**
     * Get filtered wishlists based on request parameters.
     */
    private function getFilteredWishlists(Request $request)
    {
        $query = Wishlist::with(['user', 'event']);

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        return $query->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Calculate wishlist statistics.
     */
    private function calculateWishlistStats(): array
    {
        return [
            'total' => Wishlist::count(),
            'unique_users' => Wishlist::distinct('user_id')->count(),
            'unique_events' => Wishlist::distinct('event_id')->count(),
            'most_wished' => Event::withCount('wishlists')
                ->orderByDesc('wishlists_count')
                ->first(),
        ];
    }

    /**
     * Delete wishlist entry.
     */
    public function destroy(Wishlist $wishlist): RedirectResponse
    {
        $wishlist->delete();

        return redirect()
            ->route('admin.wishlists.index')
            ->with('success', 'Wishlist berhasil dihapus.');
    }

    /**
     * Display wishlists by specific user.
     */
    public function byUser(User $user): View
    {
        $wishlists = Wishlist::with('event')
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.wishlist.by-user', compact('wishlists', 'user'));
    }

    /**
     * Display wishlists by specific event.
     */
    public function byEvent(Event $event): View
    {
        $wishlists = Wishlist::with('user')
            ->where('event_id', $event->id)
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.wishlist.by-event', compact('wishlists', 'event'));
    }

    // ==================== USER METHODS ====================

    /**
     * Display user's wishlist.
     */
    public function userIndex(): View
    {
        $wishlists = Wishlist::with(['event.jadwals'])
            ->where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->paginate(12);

        return view('user.wishlist.index', compact('wishlists'));
    }

    /**
     * Add event to user's wishlist.
     */
    public function store(Event $event): RedirectResponse
    {
        if ($this->isEventInWishlist($event)) {
            return back()->with('error', 'Event sudah ada di wishlist Anda.');
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'event_id' => $event->id,
        ]);

        return back()->with('success', 'Event berhasil ditambahkan ke wishlist!');
    }

    /**
     * Check if event is already in user's wishlist.
     */
    private function isEventInWishlist(Event $event): bool
    {
        return Wishlist::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->exists();
    }

    /**
     * Remove event from user's wishlist.
     */
    public function userDestroy(Event $event): RedirectResponse
    {
        $wishlist = Wishlist::where('user_id', Auth::id())
            ->where('event_id', $event->id)
            ->first();

        if (!$wishlist) {
            return back()->with('error', 'Event tidak ditemukan di wishlist Anda.');
        }

        $wishlist->delete();

        return back()->with('success', 'Event berhasil dihapus dari wishlist.');
    }
}

