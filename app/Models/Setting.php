<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class Setting extends Model
{
    protected $fillable = ['key', 'value'];

    public static function get(string $key, $default = null)
    {
        $setting = static::where('key', $key)->first();
        if ($setting && !empty($setting->value)) {
            try {
                return Crypt::decryptString($setting->value);
            } catch (\Exception $e) {
                return $setting->value;
            }
        }
        if ($key === 'gemini_api_key' && env('GEMINI_API_KEY')) {
            return env('GEMINI_API_KEY');
        }
        return $default;
    }

    public static function set(string $key, ?string $value)
    {
        if (empty($value)) {
            static::where('key', $key)->delete();
            return;
        }

        $encrypted = Crypt::encryptString($value);
        static::updateOrCreate(
            ['key' => $key],
            ['value' => $encrypted]
        );
    }
}
