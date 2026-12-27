<?php

namespace App\Http\Controllers;

use App\Models\DownloadToken;
use App\Models\ResourceFile;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    /**
     * Generar token y redirigir a la página de descarga
     */
    public function initiate(Request $request, $fileId)
    {
        $file = ResourceFile::with('resource')->findOrFail($fileId);
        $resource = $file->resource;
        $user = auth()->user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para descargar.');
        }

        // Validación completa: límite + VIP + categoría
        $check = $user->canDownloadResource($resource);

        if (! $check['allowed']) {
            // Redirigir según el motivo
            switch ($check['reason']) {
                case 'limit_reached':
                    $resetTime = $user->getTimeUntilDownloadReset();

                    return redirect()->route('download.limit-reached', [
                        'hours' => $resetTime['hours'],
                        'minutes' => $resetTime['minutes'],
                    ]);

                case 'vip_required':
                    return redirect()->route('download.access-denied', ['reason' => 'vip'])
                        ->with('error', $check['message']);

                case 'purchase_required':
                    // Redirigir a la página del recurso con mensaje
                    return redirect()->route('resources.show', $resource->slug)
                        ->with('error', $check['message']);

                default:
                    return redirect()->back()->with('error', $check['message']);
            }
        }

        // Generar token de descarga
        $downloadToken = DownloadToken::generateFor(
            $file,
            auth()->id(),
            $request->ip()
        );

        // Redirigir a la página de descarga con el token
        return redirect()->route('download.show', [
            'id' => $file->id,
            'token' => $downloadToken->token,
        ]);
    }

    /**
     * Mostrar página de límite de descargas alcanzado
     */
    public function limitReached(Request $request)
    {
        $user = auth()->user();

        if (! $user) {
            return redirect()->route('login');
        }

        $resetTime = $user->getTimeUntilDownloadReset();
        $plan = $user->getActivePlan();

        return view('pages.download-limit-reached', [
            'hours' => $request->get('hours', $resetTime['hours']),
            'minutes' => $request->get('minutes', $resetTime['minutes']),
            'totalSeconds' => $resetTime['total_seconds'],
            'dailyLimit' => $user->getDailyDownloadLimit(),
            'currentPlan' => $plan,
        ]);
    }

    /**
     * Mostrar página de acceso denegado (VIP o categoría)
     */
    public function accessDenied(Request $request)
    {
        $user = auth()->user();
        $reason = $request->get('reason', 'generic');

        if (! $user) {
            return redirect()->route('login');
        }

        $plan = $user->getActivePlan();

        return view('pages.download-access-denied', [
            'reason' => $reason,
            'currentPlan' => $plan,
            'errorMessage' => session('error'),
        ]);
    }
}
