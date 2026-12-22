<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $plans = Plan::withCount('orders')->orderBy('sort_order')->orderBy('type')->orderBy('duration_months')->get();
        return view('admin.plans.index', compact('plans'));
    }

    public function store(Request $request)
    {
        Plan::create($this->data($request));
        return back()->with('status', 'Plan created.');
    }

    public function update(Request $request, Plan $plan)
    {
        $plan->update($this->data($request));
        return back()->with('status', 'Plan updated.');
    }

    public function bulkStatus(Request $request)
    {
        $data = $request->validate([
            'plan_ids' => ['required', 'array', 'min:1'],
            'plan_ids.*' => ['integer', 'exists:plans,id'],
            'is_active' => ['required', 'boolean'],
        ]);

        $updated = Plan::whereIn('id', $data['plan_ids'])->update(['is_active' => (bool) $data['is_active']]);
        return back()->with('status', $updated . ' plan(s) updated.');
    }

    public function destroy(Plan $plan)
    {
        if ($plan->orders()->exists()) {
            $plan->update(['is_active' => false]);
            return back()->with('status', 'Plan has orders, so it was deactivated instead of deleted.');
        }
        $plan->delete();
        return back()->with('status', 'Plan deleted.');
    }

    private function data(Request $request): array
    {
        $d = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', 'in:TRIAL,REGULAR,FOUR_K'],
            'duration_months' => ['required', 'integer', 'min:0', 'max:60'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string', 'max:255'],
            'features' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
        ]);
        $d['is_featured'] = $request->boolean('is_featured');
        $d['is_active'] = $request->boolean('is_active');
        $d['sort_order'] = $d['sort_order'] ?? 0;
        return $d;
    }
}
