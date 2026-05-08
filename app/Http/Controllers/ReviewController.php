<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\Event;
use App\Services\NotificationService;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    private NotificationService $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function index(Request $request)
    {
        $query = Review::with(['user', 'event']);

        if ($request->filled('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        if ($request->filled('rating')) {
            $query->where('rating', $request->rating);
        }

        if ($request->filled('status')) {
            $isApproved = $request->status === 'approved';
            $query->where('is_approved', $isApproved);
        }

        $reviews = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        // Statistics
        $stats = [
            'total' => Review::count(),
            'approved' => Review::where('is_approved', true)->count(),
            'pending' => Review::where('is_approved', false)->count(),
            'featured' => Review::where('is_featured', true)->count(),
            'avg_rating' => Review::where('is_approved', true)->avg('rating') ?? 0,
        ];

        $events = Event::orderBy('judul')->get();


        return view('admin.review.index', compact('reviews', 'stats', 'events'));
    }

    public function show(Review $review)
    {
        return view('admin.review.show', compact('review'));
    }

    public function approve(Review $review)
    {
        $review->update(['is_approved' => true]);
        $this->notificationService->notifyReviewApproved($review);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review berhasil disetujui dan pengguna telah diberitahu.');
    }

    public function reject(Request $request, Review $review)
    {
        $validated = $request->validate([
            'moderation_note' => ['nullable', 'string', 'max:500'],
        ]);

        $review->update(['is_approved' => false]);
        $this->notificationService->notifyReviewRejected($review, $validated['moderation_note'] ?? null);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review berhasil ditolak dan pengguna telah diberitahu.');
    }

    public function feature(Review $review)
    {
        $review->update(['is_featured' => true]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review berhasil ditandai sebagai featured.');
    }

    public function unfeature(Review $review)
    {
        $review->update(['is_featured' => false]);

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review berhasil dihapus dari featured.');
    }

    public function destroy(Review $review)
    {
        $this->notificationService->notifyReviewDeleted($review);
        $review->delete();

        return redirect()
            ->route('admin.reviews.index')
            ->with('success', 'Review berhasil dihapus dan pengguna diberi tahu.');
    }
}
