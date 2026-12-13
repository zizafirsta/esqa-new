<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function faq()
    {
        return view('pages.faq');
    }

    public function about()
    {
        return view('pages.about');
    }

    public function giftCard()
    {
        return view('pages.gift-card');
    }

    /** Pertanyaan produk dari pembeli (U2: cara bertanya produk). */
    public function contact(Request $request)
    {
        $data = $request->validateWithBag('contact', [
            'email' => ['required', 'email', 'max:120'],
            'body' => ['required', 'string', 'min:5', 'max:1000'],
        ], [], ['body' => 'pertanyaan']);

        Message::create(['type' => 'contact', 'email' => $data['email'], 'body' => $data['body']]);

        return back()->with('success', 'Pertanyaanmu terkirim. Tim ESQA akan membalas lewat email.');
    }

    /** FR-HELP-03 */
    public function newsletter(Request $request)
    {
        $data = $request->validateWithBag('newsletter', [
            'email' => ['required', 'email', 'max:120'],
        ]);

        Message::firstOrCreate(['type' => 'newsletter', 'email' => $data['email']]);

        return back()->with('success', 'Terima kasih! Kamu akan menerima info promo ESQA.');
    }
}
