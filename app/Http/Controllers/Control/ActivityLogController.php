<?php

namespace App\Http\Controllers\Control;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function __invoke(Request $request): Response
    {
        $logName = trim((string) $request->string('log'));

        $activities = Activity::query()
            ->with('causer:id,name,email')
            ->when($logName !== '', fn ($query) => $query->where('log_name', $logName))
            ->latest('id')
            ->paginate(25)
            ->withQueryString()
            ->through(fn (Activity $activity) => [
                'id' => $activity->id,
                'log_name' => $activity->log_name,
                'event' => $activity->event,
                'description' => $activity->description,
                'causer_name' => $activity->causer?->name,
                'causer_email' => $activity->causer?->email,
                'properties' => $activity->properties?->toArray() ?? [],
                'created_at' => $activity->created_at?->timezone('Asia/Dhaka')->format('Y-m-d H:i:s'),
            ]);

        return Inertia::render('control/system/Activity', [
            'activities' => $activities,
            'filters' => [
                'log' => $logName,
            ],
        ]);
    }
}
