<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::where('user_id', $request->user()->id);
        if ($request->filled('q')) {
            $query->where('title', 'like', '%'.$request->q.'%');
        }
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        if ($request->filled('date')) {
            $query->whereDate('starts_at', $request->date);
        }
        if ($request->input('status') === 'active') {
            $query->where('is_done', false);
        }
        if ($request->input('status') === 'done') {
            $query->where('is_done', true);
        }
        $activities = $query
            ->orderByRaw('is_done asc')
            ->orderByRaw('COALESCE(due_at, starts_at) asc')
            ->get();
        $userActivities = Activity::where('user_id', $request->user()->id);
        $editingActivity = $request->old('_activity_id')
            ? $request->user()->activities()->find($request->old('_activity_id'))
            : null;
        $weekStart = now()->startOfDay();
        $weekEnd = now()->addDays(7)->endOfDay();
        $weekActivities = $request->user()->activities()
            ->where('is_done', false)
            ->where(function ($query) use ($weekStart, $weekEnd) {
                $query->whereBetween('starts_at', [$weekStart, $weekEnd])
                    ->orWhereBetween('due_at', [$weekStart, $weekEnd]);
            })
            ->orderByRaw('COALESCE(starts_at, due_at) asc')
            ->limit(5)
            ->get();

        return view('welcome', [
            'activities' => $activities,
            'editingActivity' => $editingActivity,
            'weekActivities' => $weekActivities,
            'total' => (clone $userActivities)->count(),
            'done' => (clone $userActivities)->where('is_done', true)->count(),
            'upcoming' => (clone $userActivities)
                ->where('is_done', false)
                ->whereBetween('due_at', [now(), now()->addDays(2)])
                ->count(),
        ]);
    }

    public function store(Request $request)
    {
        $request->user()->activities()->create($this->validated($request));

        return back()->with('success', 'Aktivitas berhasil ditambahkan.');
    }

    public function update(Request $request, Activity $activity)
    {
        $this->ensureOwner($request, $activity);
        $activity->update($this->validated($request));

        return back()->with('success', 'Aktivitas berhasil diperbarui.');
    }

    public function toggle(Request $request, Activity $activity)
    {
        $this->ensureOwner($request, $activity);
        $completed = ! $activity->is_done;
        $activity->update(['is_done' => $completed]);

        return back()->with('completion', [
            'id' => $activity->id,
            'title' => $activity->title,
            'completed' => $completed,
        ]);
    }

    public function destroy(Request $request, Activity $activity)
    {
        $this->ensureOwner($request, $activity);
        $activity->delete();

        return back()->with('success', 'Aktivitas dihapus.');
    }

    private function ensureOwner(Request $request, Activity $activity): void
    {
        abort_unless($activity->user_id === $request->user()->id, 404);
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category' => ['required', 'in:Tugas,Kuliah,Organisasi,Praktikum,Janji temu,Lainnya'],
            'description' => ['nullable', 'string', 'max:1000'],
            'starts_at' => ['nullable', 'date'],
            'due_at' => ['nullable', 'date'],
            'priority' => ['required', 'in:Rendah,Normal,Tinggi'],
        ]);
    }
}
