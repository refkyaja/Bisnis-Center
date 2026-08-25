<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $rawKey = Setting::get('gemini_api_key');
        $hasKey = !empty($rawKey);
        $maskedKey = '';

        if ($hasKey) {
            $len = strlen($rawKey);
            if ($len > 8) {
                $maskedKey = substr($rawKey, 0, 6) . '...' . substr($rawKey, -4);
            } else {
                $maskedKey = 'sk-xxx...';
            }
        }

        return view('admin.pengaturan', compact('hasKey', 'maskedKey'));
    }

    public function store(Request $request)
    {
        if ($request->input('action') === 'reset') {
            Setting::set('gemini_api_key', null);
            return redirect()->back()->with('success', 'API Key berhasil direset ke default');
        }

        $request->validate([
            'gemini_api_key' => 'required|string',
        ]);

        Setting::set('gemini_api_key', trim($request->input('gemini_api_key')));

        return redirect()->back()->with('success', 'API Key berhasil disimpan');
    }
}
