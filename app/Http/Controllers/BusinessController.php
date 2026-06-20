<?php

namespace App\Http\Controllers;

use App\Models\Business;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BusinessController extends Controller
{
    public function index(Request $request): View
    {
        return view('businesses.index', [
            'businesses' => $request->user()->businesses()->latest()->get(),
            'currentBusiness' => $this->currentBusiness($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        if (! $request->user()->isPremium() && $request->user()->businesses()->exists()) {
            return redirect()
                ->route('pricing')
                ->withErrors(['premium' => 'Akun Gratis hanya dapat memiliki satu usaha.']);
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('businesses')->where('user_id', $request->user()->id),
            ],
        ]);

        $business = $request->user()->businesses()->create($validated);
        $request->session()->put('business_id', $business->id);

        return redirect()->route('dashboard')->with('success', 'Usaha baru berhasil dibuat.');
    }

    public function switch(Request $request, Business $business): RedirectResponse
    {
        abort_unless($business->user_id === $request->user()->id, 404);
        $request->session()->put('business_id', $business->id);

        return redirect()->route('dashboard')->with('success', "Beralih ke {$business->name}.");
    }

    public function destroy(Request $request, Business $business): RedirectResponse
    {
        abort_unless($business->user_id === $request->user()->id, 404);

        if ($request->user()->businesses()->count() === 1) {
            return back()->withErrors(['business' => 'Akun harus memiliki setidaknya satu usaha.']);
        }

        $business->delete();
        $nextBusiness = $request->user()->businesses()->first();
        $request->session()->put('business_id', $nextBusiness->id);

        return redirect()->route('businesses.index')->with('success', 'Usaha berhasil dihapus.');
    }
}
