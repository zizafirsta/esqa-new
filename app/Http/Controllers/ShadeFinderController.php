<?php

namespace App\Http\Controllers;

use App\Models\Shade;
use Illuminate\Http\Request;

class ShadeFinderController extends Controller
{
    /** FR-SHADE-04, FR-SHADE-05: rekomendasi dalam ≤ 2 langkah (pilih tone, pilih undertone). */
    public function index(Request $request)
    {
        $input = $request->validate([
            'tone' => ['nullable', 'in:light,medium,tan,deep'],
            'undertone' => ['nullable', 'in:warm,cool,neutral'],
        ]);

        $profile = $request->session()->get('shade_profile');
        $tone = $input['tone'] ?? null;
        $undertone = $input['undertone'] ?? null;

        $result = null;
        if ($tone && $undertone) {
            $result = $this->recommend($tone, $undertone);
        }

        return view('shade-finder', compact('tone', 'undertone', 'result', 'profile'));
    }

    public function save(Request $request)
    {
        $data = $request->validate([
            'tone' => ['required', 'in:light,medium,tan,deep'],
            'undertone' => ['required', 'in:warm,cool,neutral'],
        ]);
        $request->session()->put('shade_profile', $data);

        return redirect()->route('shade-finder', $data)
            ->with('success', 'Profil shade disimpan. Shade yang cocok akan ditandai "Cocok untukmu" di halaman produk.');
    }

    public function reset(Request $request)
    {
        $request->session()->forget('shade_profile');

        return redirect()->route('shade-finder')->with('success', 'Profil shade dihapus.');
    }

    private function recommend(string $tone, string $undertone): array
    {
        $groups = [];
        $fallback = false;
        $toneLabel = config("esqa.tones.$tone.label");
        $underLabel = config("esqa.undertones.$undertone.label");

        foreach (config('esqa.shade_finder') as $key => $categories) {
            $base = Shade::with('product')
                ->whereHas('product', fn ($q) => $q->whereIn('category', $categories))
                ->where('tone', $tone);

            $exact = (clone $base)->where('undertone', $undertone)->orderByDesc('stock')->get();
            $items = $exact->map(fn ($s) => [
                'shade' => $s,
                'reason' => $key === 'base'
                    ? "Warna dasar sesuai kulit {$toneLabel} dan undertone {$underLabel}."
                    : "Warna bernuansa {$underLabel} yang menyatu dengan kulit {$toneLabel}.",
            ]);

            if ($items->isEmpty()) {
                $fallback = true;
                $items = (clone $base)->orderByDesc('stock')->get()->map(fn ($s) => [
                    'shade' => $s,
                    'reason' => "Tone {$toneLabel} sama, undertone {$s->undertone_label} (alternatif terdekat).",
                ]);
            }

            $groups[$key] = $items->take(6);
        }

        return ['groups' => $groups, 'fallback' => $fallback];
    }
}
