<?php
namespace App\Http\Controllers;
use App\Models\Shade;
use Illuminate\Http\Request;

class ShadeController extends Controller {
    function index(Request $r) {
        $t = $r->tone; $u = $r->under; $match = collect(); $near = collect();
        if ($t && $u) {
            $match = Shade::with('product.shades')->where('tone', $t)->where('undertone', $u)->where('stock', '>', 0)->get();
            $near = Shade::with('product')->where('tone', $t)->where('undertone', '!=', $u)->where('stock', '>', 0)->get()->unique('product_id');
        }
        return view('shade', ['t' => $t, 'u' => $u, 'match' => $match, 'near' => $near, 'saved' => session('my_shade'),
            'gallery' => Shade::select('name', 'hex', 'tone', 'undertone')->distinct()->get()]);
    }
    function save(Request $r) {
        session(['my_shade' => ['tone' => $r->tone, 'under' => $r->under]]);
        return back()->with('ok', 'Shade tersimpan di sesi kamu');
    }
}
