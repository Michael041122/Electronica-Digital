<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SolutionPackage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SolutionPackageAdminController extends Controller
{
    public function index()
    {
        $paquetes = SolutionPackage::orderBy('sector')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->paginate(20);

        return view('admin.paquetes.index', compact('paquetes'));
    }

    public function create()
    {
        return view('admin.paquetes.create', ['sectors' => $this->existingSectors()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateData($request);

        $imagePath = $validated['image_url'] ?? null;
        if ($request->hasFile('image_file')) {
            $imagePath = $request->file('image_file')->store('solutions', 'public');
        }

        $sector = $this->resolveSector($request);
        $sortOrder = array_key_exists('sort_order', $validated) && $validated['sort_order'] !== null
            ? $validated['sort_order']
            : ((int) SolutionPackage::where('sector', $sector)->max('sort_order') + 10);

        SolutionPackage::create([
            'sector' => $sector,
            'sector_tag' => $validated['sector_tag'] ?? null,
            'sector_title' => $validated['sector_title'] ?? null,
            'sector_icon' => $validated['sector_icon'] ?? null,
            'card_style' => $validated['card_style'] ?? 'dark',
            'title' => $validated['title'],
            'short_description' => $validated['short_description'] ?? null,
            'whatsapp_name' => $validated['whatsapp_name'] ?? null,
            'whatsapp_details' => $this->resolveWhatsappDetails($validated),
            'price_label' => $validated['price_label'] ?? 'Consultar',
            'image_url' => $imagePath,
            'sort_order' => $sortOrder,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.paquetes.index')->with('success', 'Paquete registrado exitosamente.');
    }

    public function edit(SolutionPackage $paquete)
    {
        return view('admin.paquetes.edit', [
            'paquete' => $paquete,
            'sectors' => $this->existingSectors(),
        ]);
    }

    public function update(Request $request, SolutionPackage $paquete)
    {
        $validated = $this->validateData($request);

        $imagePath = $paquete->image_url;
        if ($request->hasFile('image_file')) {
            $this->deleteStoredImage($paquete->image_url);
            $imagePath = $request->file('image_file')->store('solutions', 'public');
        } elseif ($request->boolean('remove_image')) {
            $this->deleteStoredImage($paquete->image_url);
            $imagePath = null;
        } elseif (array_key_exists('image_url', $validated)) {
            $imagePath = $validated['image_url'];
        }

        $paquete->update([
            'sector' => $this->resolveSector($request),
            'sector_tag' => $validated['sector_tag'] ?? null,
            'sector_title' => $validated['sector_title'] ?? null,
            'sector_icon' => $validated['sector_icon'] ?? null,
            'card_style' => $validated['card_style'] ?? 'dark',
            'title' => $validated['title'],
            'short_description' => $validated['short_description'] ?? null,
            'whatsapp_name' => $validated['whatsapp_name'] ?? null,
            'whatsapp_details' => $this->resolveWhatsappDetails($validated),
            'price_label' => $validated['price_label'] ?? 'Consultar',
            'image_url' => $imagePath,
            'sort_order' => $validated['sort_order'] ?? $paquete->sort_order,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('admin.paquetes.index')->with('success', 'Paquete actualizado correctamente.');
    }

    public function destroy(SolutionPackage $paquete)
    {
        $this->deleteStoredImage($paquete->image_url);
        $paquete->delete();

        return redirect()->route('admin.paquetes.index')->with('success', 'Paquete eliminado correctamente.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'sector' => 'nullable|string|max:60',
            'sector_new' => 'nullable|string|max:60',
            'sector_tag' => 'nullable|string|max:80',
            'sector_title' => 'nullable|string|max:150',
            'sector_icon' => 'nullable|string|max:60',
            'card_style' => 'nullable|in:dark,blue',
            'title' => 'required|string|max:150',
            'short_description' => 'nullable|string|max:255',
            'whatsapp_name' => 'nullable|string|max:150',
            'whatsapp_details' => 'nullable|string',
            'price_label' => 'nullable|string|max:60',
            'image_url' => 'nullable|string|max:255',
            'image_file' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'sort_order' => 'nullable|integer|min:0',
            'is_active' => 'nullable|boolean',
        ]);
    }

    private function existingSectors()
    {
        return SolutionPackage::query()
            ->select('sector', 'sector_tag', 'sector_title', 'sector_icon', 'card_style')
            ->orderBy('sector')
            ->get()
            ->unique('sector')
            ->values();
    }

    private function resolveSector(Request $request): string
    {
        $sector = trim((string) $request->input('sector', ''));

        if ($sector === '__new') {
            $sector = trim((string) $request->input('sector_new', ''));
        }

        $sector = Str::slug($sector);

        return $sector !== '' ? Str::limit($sector, 60, '') : 'general';
    }

    private function resolveWhatsappDetails(array $validated): ?string
    {
        $details = trim((string) ($validated['whatsapp_details'] ?? ''));

        if ($details !== '') {
            return $details;
        }

        $fallback = trim((string) ($validated['short_description'] ?? ''));

        return $fallback !== '' ? $fallback : null;
    }

    private function deleteStoredImage(?string $path): void
    {
        if ($path && ! str_starts_with($path, 'http://') && ! str_starts_with($path, 'https://') && ! str_starts_with($path, '/')) {
            Storage::disk('public')->delete($path);
        }
    }
}
