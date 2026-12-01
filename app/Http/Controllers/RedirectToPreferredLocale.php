<?php

namespace App\Http\Controllers;

use App\Support\Locales;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * "/" sends visitors to the site version in their browser's language.
 */
class RedirectToPreferredLocale extends Controller
{
    public function __invoke(Request $request): RedirectResponse
    {
        $locale = $request->getPreferredLanguage(Locales::codes()) ?? Locales::fallback();

        return redirect()
            ->route('landing', ['locale' => $locale])
            ->setVary('Accept-Language');
    }
}
