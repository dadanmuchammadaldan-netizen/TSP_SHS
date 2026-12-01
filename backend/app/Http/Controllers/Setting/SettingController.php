<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Models\Setting\AppSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = AppSetting::pluck('value', 'key')->toArray();

        return view('setting.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'app_title' => ['required', 'string', 'max:150'],
            'notification_sound_enabled' => ['nullable', 'boolean'],
            'notification_sound_type' => ['required', 'in:chime,bell,soft_ping'],
            'notification_poll_seconds' => ['required', 'integer', 'min:10', 'max:300'],
        ]);

        AppSetting::setValue('app_title', $validated['app_title']);
        AppSetting::setValue('notification_sound_enabled', $request->boolean('notification_sound_enabled') ? '1' : '0');
        AppSetting::setValue('notification_sound_type', $validated['notification_sound_type']);
        AppSetting::setValue('notification_poll_seconds', (string) $validated['notification_poll_seconds']);

        return redirect()->route('settings.index')->with('success', 'Pengaturan sistem berhasil disimpan.');
    }
}
