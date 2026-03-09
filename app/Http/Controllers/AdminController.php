<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PortalSetting;
use App\Models\PortalService;
use App\Models\Incident;
use App\Models\Suggestion;

class AdminController extends Controller
{
    // ====== DASHBOARD ======
    public function index()
    {
        $stats = [
            'services' => PortalService::count(),
            'incidents' => Incident::count(),
            'unresolved_incidents' => Incident::where('is_resolved', false)->count(),
            'suggestions' => Suggestion::count(),
            'pending_suggestions' => Suggestion::where('is_approved', false)->count(),
        ];
        
        $settings = PortalSetting::pluck('value', 'key')->toArray();

        // Default initial settings if empty
        $hero_title = $settings['hero_title'] ?? 'Portal Layanan Sistem Informasi';
        $hero_subtitle = $settings['hero_subtitle'] ?? 'Akses seluruh layanan digital SMKN 1 Limboto dalam satu platform terpadu. Temukan panduan lengkap dan akses cepat ke setiap layanan.';
        $profil_title = $settings['profil_title'] ?? 'SMKN 1 Limboto';
        $profil_subtitle = $settings['profil_subtitle'] ?? 'Sekolah Menengah Kejuruan yang berkomitmen mencetak lulusan berkompeten dan siap kerja.';

        return view('admin.dashboard', compact('stats', 'hero_title', 'hero_subtitle', 'profil_title', 'profil_subtitle'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'hero_title' => 'required|string',
            'hero_subtitle' => 'required|string',
            'profil_title' => 'required|string',
            'profil_subtitle' => 'required|string',
        ]);

        foreach ($data as $key => $value) {
            PortalSetting::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        return redirect()->route('admin.dashboard')->with('success', 'Pengaturan beranda berhasil disimpan!');
    }

    // ====== SERVICES ======
    public function services()
    {
        $services = PortalService::all();
        return view('admin.services', compact('services'));
    }

    public function storeService(Request $request)
    {
        $data = $request->validate([
            'slug' => 'required|string|unique:portal_services,slug',
            'name' => 'required|string',
            'tagline' => 'required|string',
            'description' => 'required|string',
            'long_description' => 'required|string',
            'color' => 'required|string',
            'icon' => 'required|string',
            'url' => 'required|url',
            // Audiences & SOP can be submitted as JSON strings or arrays depending on frontend
        ]);

        // Mocking arrays for now if not provided
        $data['audiences'] = ['Siswa', 'Guru'];
        $data['sop'] = [['title' => 'Langkah 1', 'desc' => 'Deskripsi Langkah 1']];

        PortalService::create($data);
        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan!');
    }

    public function updateService(Request $request, $id)
    {
        $service = PortalService::findOrFail($id);
        
        $data = $request->validate([
            'name' => 'required|string',
            'tagline' => 'required|string',
            'description' => 'required|string',
            'long_description' => 'required|string',
            'color' => 'required|string',
            'icon' => 'required|string',
            'url' => 'required|url',
        ]);

        $service->update($data);
        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui!');
    }

    public function destroyService($id)
    {
        PortalService::findOrFail($id)->delete();
        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus!');
    }

    // ====== INCIDENTS ======
    public function incidents()
    {
        $incidents = Incident::latest()->get();
        return view('admin.incidents', compact('incidents'));
    }

    public function resolveIncident($id)
    {
        $incident = Incident::findOrFail($id);
        $incident->update(['is_resolved' => true]);
        return redirect()->back()->with('success', 'Laporan kendala ditandai telah diselesaikan!');
    }

    // ====== SUGGESTIONS ======
    public function suggestions()
    {
        $suggestions = Suggestion::latest()->get();
        return view('admin.suggestions', compact('suggestions'));
    }

    public function approveSuggestion($id)
    {
        $suggestion = Suggestion::findOrFail($id);
        // Toggle approval
        $suggestion->update(['is_approved' => !$suggestion->is_approved]);
        $status = $suggestion->is_approved ? 'disetujui' : 'disembunyikan';
        return redirect()->back()->with('success', "Saran berhasil $status!");
    }

    public function toggleFeatureSuggestion($id)
    {
        $suggestion = Suggestion::findOrFail($id);
        $suggestion->update(['is_featured' => !$suggestion->is_featured]);
        $status = $suggestion->is_featured ? 'disorot (featured)' : 'batal disorot';
        return redirect()->back()->with('success', "Saran berhasil $status!");
    }

    public function destroySuggestion($id)
    {
        Suggestion::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Saran berhasil dihapus!');
    }
}
