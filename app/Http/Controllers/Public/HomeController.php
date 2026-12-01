<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Guide;
use App\Models\InvitationWish;
use App\Models\MarriageApplication;
use App\Models\MassWeddingEvent;
use App\Models\WeddingInvitation;
use App\Models\WeddingTheme;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::where('is_active', true)->orderBy('sort_order')->get();
        $massWeddings = MassWeddingEvent::where('status', 'open')->latest()->take(3)->get();
        $themes = WeddingTheme::where('is_active', true)->take(4)->get();
        $guides = Guide::where('is_published', true)->orderBy('order_index')->take(3)->get();
        
        $stats = [
            'total_applications' => MarriageApplication::count(),
            'total_verified' => MarriageApplication::where('status', 'verified')->count(),
            'total_mass_events' => MassWeddingEvent::count(),
            'total_invitations' => WeddingInvitation::where('is_published', true)->count(),
        ];

        // Sample upcoming wedding for countdown on landing page (only if couple names are filled)
        $upcomingApp = MarriageApplication::where('proposed_date', '>=', now())
            ->whereIn('status', ['verified', 'submitted'])
            ->whereHas('coupleProfile', function ($q) {
                $q->whereNotNull('groom_name')->where('groom_name', '!=', '')
                  ->whereNotNull('bride_name')->where('bride_name', '!=', '');
            })
            ->orderBy('proposed_date')
            ->first();

        return view('public.home', compact('banners', 'massWeddings', 'themes', 'guides', 'stats', 'upcomingApp'));
    }

    public function guides(Request $request)
    {
        $query = Guide::where('is_published', true)->orderBy('order_index');

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('q')) {
            $query->where(function ($q) use ($request) {
                $q->where('title', 'like', '%' . $request->q . '%')
                  ->orWhere('content', 'like', '%' . $request->q . '%');
            });
        }

        $guides = $query->paginate(9);
        $categories = Guide::where('is_published', true)->distinct()->pluck('category');

        return view('public.guides', compact('guides', 'categories'));
    }

    public function guideDetail($slug)
    {
        $guide = Guide::where('slug', $slug)->where('is_published', true)->firstOrFail();
        $recentGuides = Guide::where('is_published', true)->where('id', '!=', $guide->id)->latest()->take(5)->get();

        return view('public.guide_detail', compact('guide', 'recentGuides'));
    }

    public function massWeddingList()
    {
        $events = MassWeddingEvent::latest()->paginate(6);
        return view('public.mass_wedding_list', compact('events'));
    }

    public function massWeddingDetail($slug)
    {
        $event = MassWeddingEvent::where('slug', $slug)->firstOrFail();
        return view('public.mass_wedding_detail', compact('event'));
    }

    public function themes()
    {
        $themes = WeddingTheme::where('is_active', true)->get();
        return view('public.themes', compact('themes'));
    }

    public function invitationShow(Request $request, $slug)
    {
        $invitation = WeddingInvitation::where('slug', $slug)
            ->orWhere('subdomain', $slug)
            ->with([
                'coupleProfile.applications.schedule',
                'theme',
                'wishes',
                'albums.photos'
            ])
            ->firstOrFail();

        // Increment view count
        $invitation->increment('views_count');

        $guestName = $request->query('to', 'Tamu Undangan');

        return view('invitations.show', compact('invitation', 'guestName'));
    }

    public function storeWish(Request $request, $slug)
    {
        $invitation = WeddingInvitation::where('slug', $slug)
            ->orWhere('subdomain', $slug)
            ->firstOrFail();

        $request->validate([
            'guest_name' => 'required|string|max:100',
            'attendance_status' => 'required|in:hadir,tidak_hadir,ragu',
            'pax' => 'nullable|integer|min:1|max:10',
            'message' => 'required|string|max:1000',
        ]);

        InvitationWish::create([
            'wedding_invitation_id' => $invitation->id,
            'guest_name' => $request->guest_name,
            'attendance_status' => $request->attendance_status,
            'pax' => $request->pax ?? 1,
            'message' => $request->message,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('wish_success', 'Terima kasih atas doa dan konfirmasi kehadiran Anda!');
    }
}
