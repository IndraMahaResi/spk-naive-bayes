
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Alternatif;

class CheckTrainingData
{
    public function handle(Request $request, Closure $next)
    {
        $trainingCount = Alternatif::where('user_id', auth()->id())
            ->where('status_training', 'training')
            ->whereNotNull('hasil_aktual')
            ->count();

        if ($trainingCount < 10) {
            if ($request->routeIs('naive-bayes.hitung')) {
                return redirect()->route('alternatif.index')
                    ->with('error', 'Minimal 10 data training dengan hasil aktual diperlukan.');
            }
        }

        return $next($request);
    }
}