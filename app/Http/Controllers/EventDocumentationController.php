<?php

namespace App\Http\Controllers;

use App\Models\EventDocumentation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EventDocumentationController extends Controller
{
    /**
     * Menyimpan dokumentasi baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'event_date' => 'required|date',
            'description' => 'nullable|string|max:5000',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_published' => 'nullable|boolean',
        ]);

        $validated['image'] = $request->file('image')
            ->store('event-documentations', 'public');

        $validated['is_published'] = $request->boolean('is_published');

        EventDocumentation::create($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Dokumentasi kegiatan berhasil ditambahkan.');
    }

    /**
     * Memperbarui dokumentasi.
     */
    public function update(Request $request, $id)
    {
        $documentation = EventDocumentation::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'event_date' => 'required|date',
            'description' => 'nullable|string|max:5000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'is_published' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            if (
                $documentation->image &&
                Storage::disk('public')->exists($documentation->image)
            ) {
                Storage::disk('public')->delete($documentation->image);
            }

            $validated['image'] = $request->file('image')
                ->store('event-documentations', 'public');
        }

        $validated['is_published'] = $request->boolean('is_published');

        $documentation->update($validated);

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Dokumentasi kegiatan berhasil diperbarui.');
    }

    /**
     * Mengubah status draft / diterbitkan.
     */
    public function toggleStatus($id)
    {
        $documentation = EventDocumentation::findOrFail($id);

        $documentation->update([
            'is_published' => !$documentation->is_published,
        ]);

        $message = $documentation->is_published
            ? 'Dokumentasi berhasil diterbitkan dan ditampilkan di halaman utama.'
            : 'Dokumentasi berhasil disimpan sebagai draft dan disembunyikan dari halaman utama.';

        return redirect()
            ->route('admin.dashboard')
            ->with('success', $message);
    }

    /**
     * Menghapus dokumentasi.
     */
    public function destroy($id)
    {
        $documentation = EventDocumentation::findOrFail($id);

        if (
            $documentation->image &&
            Storage::disk('public')->exists($documentation->image)
        ) {
            Storage::disk('public')->delete($documentation->image);
        }

        $documentation->delete();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Dokumentasi kegiatan berhasil dihapus.');
    }
}
