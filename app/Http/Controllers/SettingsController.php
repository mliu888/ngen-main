<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = AppSetting::all()->pluck('value', 'key');
        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'shop_name'                   => 'required|string|max:200',
            'shop_phone'                  => 'nullable|string|max:30',
            'admin_notification_email'    => 'nullable|email|max:200',
            'default_requires_approval'   => 'boolean',
            'referral_notify_on_dispatch' => 'boolean',
            'referral_notify_on_pickup'   => 'boolean',
            'referral_notify_on_in_shop'  => 'boolean',
            'referral_notify_on_completed'=> 'boolean',
        ]);

        foreach ($validated as $key => $value) {
            AppSetting::set($key, $value);
        }

        // Handle checkboxes that didn't come through (unchecked = 0)
        $boolKeys = [
            'default_requires_approval',
            'referral_notify_on_dispatch',
            'referral_notify_on_pickup',
            'referral_notify_on_in_shop',
            'referral_notify_on_completed',
        ];
        foreach ($boolKeys as $key) {
            AppSetting::set($key, $request->boolean($key) ? '1' : '0');
        }

        return redirect()->route('settings.index')
            ->with('success', 'Settings saved.');
    }

    public function updatePayment(Request $request)
    {
        $request->validate([
            'valor_app_id'        => 'nullable|string|max:200',
            'valor_app_key'       => 'nullable|string|max:200',
            'valor_default_epi'   => 'nullable|string|max:100',
            'mx_merchant_id'      => 'nullable|string|max:200',
            'mx_consumer_key'     => 'nullable|string|max:200',
            'mx_consumer_secret'  => 'nullable|string|max:200',
        ]);

        $stringKeys = ['valor_app_id', 'valor_app_key', 'valor_default_epi', 'mx_merchant_id', 'mx_consumer_key', 'mx_consumer_secret'];
        foreach ($stringKeys as $key) {
            AppSetting::set($key, $request->input($key, ''));
        }

        $boolKeys = ['valor_enabled', 'valor_sandbox', 'mx_enabled'];
        foreach ($boolKeys as $key) {
            AppSetting::set($key, $request->boolean($key) ? '1' : '0');
        }

        return redirect()->route('settings.index')
            ->with('success', 'Payment settings saved.');
    }
}
