<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PortalService;
use App\Models\PortalSetting;
use App\Models\Incident;
use App\Models\Suggestion;

class PortalController extends Controller
{
    /**
     * Halaman Beranda
     */
    public function index()
    {
        $layananList = PortalService::where('is_active', true)->get();

        $settings = PortalSetting::pluck('value', 'key')->toArray();

        // Default initial settings if empty
        $hero_title = $settings['hero_title'] ?? 'Portal Layanan Sistem Informasi';
        $hero_subtitle = $settings['hero_subtitle'] ?? 'Akses seluruh layanan digital SMKN 1 Limboto dalam satu platform terpadu. Temukan panduan lengkap dan akses cepat ke setiap layanan.';
        $profil_title = $settings['profil_title'] ?? 'SMKN 1 Limboto';
        $profil_subtitle = $settings['profil_subtitle'] ?? 'Sekolah Menengah Kejuruan yang berkomitmen mencetak lulusan berkompeten dan siap kerja.';

        // Ambil postingan forum (saran) yang sudah di-approve
        // Prioritaskan yang di-featured, jika kurang, ambil sisanya yang terbaru
        $featuredSuggestions = Suggestion::where('is_approved', true)
                                        ->where('is_featured', true)
                                        ->latest()
                                        ->get();
        
        $limit = 3;
        $suggestions = $featuredSuggestions;
        
        if ($suggestions->count() < $limit) {
            $recentSuggestions = Suggestion::where('is_approved', true)
                                           ->where('is_featured', false)
                                           ->latest()
                                           ->take($limit - $suggestions->count())
                                           ->get();
            $suggestions = $suggestions->merge($recentSuggestions);
        }

        return view('beranda', compact('layananList', 'hero_title', 'hero_subtitle', 'profil_title', 'profil_subtitle', 'suggestions'));
    }

    /**
     * Halaman Khusus Papan Suara (Forum)
     */
    public function papanSuara(Request $request)
    {
        $sort = $request->query('sort', 'recent');
        
        $query = Suggestion::where('is_approved', true);
        
        if ($sort === 'top') {
            $query->withCount('comments')->orderByDesc('comments_count')->latest();
        } else {
            $query->latest();
        }

        $allSuggestions = $query->paginate(10);
        return view('papan_suara', compact('allSuggestions', 'sort'));
    }

    /**
     * Halaman Detail Layanan
     */
    public function layanan(string $slug)
    {
        $layanan = PortalService::where('slug', $slug)->firstOrFail();

        return view('layanan', compact('layanan'));
    }

    /**
     * Simpan Laporan Kendala (Incident Management)
     */
    public function storeIncident(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'role' => 'required|string|max:50',
            'class_nip' => 'nullable|string|max:50',
            'service_name' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'description' => 'required|string',
        ]);

        Incident::create($data);

        return redirect()->back()->with('incident_success', 'Laporan kendala Anda telah berhasil dikirim dan akan segera ditangani oleh tim TI kami.');
    }

    /**
     * Simpan Saran di Forum Papan Suara (CSI)
     */
    public function storeSuggestion(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'name' => 'nullable|string|max:255',
            'class_nip' => 'nullable|string|max:50',
        ]);

        // If anonymous, ignore name and class
        if ($request->has('is_anonymous')) {
            $data['is_anonymous'] = true;
            $data['name'] = null;
            $data['class_nip'] = null;
        }

        Suggestion::create($data);

        return redirect()->back()->with('suggestion_success_main', 'Saran Anda berhasil dikirim! Tim moderasi akan meninjaunya sebelum menampilkannya di Papan Suara publik.');
    }

    /**
     * Simpan Komentar pada Saran di Forum Papan Suara (CSI)
     */
    public function storeComment(Request $request, string $suggestionId)
    {
        $suggestion = Suggestion::where('id', $suggestionId)->where('is_approved', true)->firstOrFail();

        $data = $request->validate([
            'content' => 'required|string',
            'name' => 'nullable|string|max:255',
        ]);

        if ($request->has('is_anonymous') || empty($data['name'])) {
            $data['is_anonymous'] = true;
            $data['name'] = null;
        }

        $suggestion->comments()->create($data);

        return redirect()->back()->with('comment_success_' . $suggestion->id, 'Komentar Anda berhasil ditambahkan.');
    }
}
