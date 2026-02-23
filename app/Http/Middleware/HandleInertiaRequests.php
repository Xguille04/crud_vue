<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Middleware;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\File;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        // 🌍 Detectamos el idioma actual
        $locale = App::getLocale();
        $langPath = base_path("lang/{$locale}.json");

        // 📂 Intentamos leer el JSON, si falla o no existe, devolvemos un array vacío
        $translations = File::exists($langPath)
            ? json_decode(File::get($langPath), true)
            : [];

        // Aseguramos que $translations nunca sea null para que Vue no explote
        $translations = $translations ?? [];

        return [
            ...parent::share($request),

            // 🔐 Esto es lo que falta y causa el error de la consola
            'auth' => [
                'user' => $request->user(),
            ],

            // ✉️ Notificaciones
            'flash' => [
                'success' => $request->session()->get('success'),
                'error' => $request->session()->get('error'),
            ],

            // 📖 Traducciones e idioma
            'translations' => $translations,
            'locale' => $locale,
        ];
    }
}
