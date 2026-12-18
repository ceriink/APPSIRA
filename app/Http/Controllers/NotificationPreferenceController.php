<?php

namespace App\Http\Controllers;

use App\Models\NotificationPreference;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationPreferenceController extends Controller
{
    public function edit(Request $request): View
    {
        $preferences = $request->user()->notificationPreferences()->get()->keyBy('category');

        return view('portal.notifications.preferences', [
            'categories' => NotificationPreference::CATEGORIES,
            'preferences' => $preferences,
            'hasPushSubscription' => $request->user()->pushSubscriptions()->exists(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $categoryKeys = array_keys(NotificationPreference::CATEGORIES);
        $rules = [
            'preferences' => ['required', 'array:'.implode(',', $categoryKeys)],
        ];

        foreach ($categoryKeys as $category) {
            $rules["preferences.{$category}"] = ['required', 'array:in_app,push'];
            $rules["preferences.{$category}.in_app"] = ['required', 'boolean'];
            $rules["preferences.{$category}.push"] = ['required', 'boolean'];
        }

        $request->validate($rules);

        foreach ($categoryKeys as $category) {
            $request->user()->notificationPreferences()->updateOrCreate(
                ['category' => $category],
                [
                    'in_app_enabled' => $request->boolean("preferences.{$category}.in_app"),
                    'push_enabled' => $request->boolean("preferences.{$category}.push"),
                ],
            );
        }

        return back()->with('success', 'Preferensi notifikasi berhasil disimpan.');
    }
}
