<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

function validateLogin(){

    $code = Setting::get_value('purchase_code')??'';
    $is_login = false;
    $url = '';
    if($code==''){
        $is_login = true;
    }
    $data=array();
    $data['is_login']=$is_login;
    $data['url']=$url;

    return $data;
}
function validateAdmin(){
    $todayDate = \Carbon\Carbon::now();
    $today = $todayDate->format('d-m-Y');
    $last_date = Cache::get('validate_admin');
    $interval = $todayDate->diffInDays($last_date);
    if(is_null(Cache::get('validate_admin'))){
        Cache::forever('validate_admin', $today);
    }
    if($interval>15) {
        Cache::forever('validate_admin', $today);
        $code = Setting::get_value('purchase_code') ?? '';
        $domain = env('APP_URL');
        $path = 'https://wrteam.in/validator/egrocer_validator?purchase_code=' . $code . '&domain_url=' . $domain;
		//nulled
        $response = '{"error":false}';
        $data = json_decode($response, true);

        if (isset($data['error']) && $data['error'] == true) {
            $setting = Setting::where('variable', 'purchase_code')->first() ?? new Setting();
            $setting->value = '';
            $setting->save();
        }
    }
}



if (! function_exists('replaceNullWithEmptyStringRecursive')) {
    function replaceNullWithEmptyStringRecursive($array)
    {
        foreach ($array as &$value) {
            if (is_array($value)) {
                $value = replaceNullWithEmptyStringRecursive($value); // Recursively call the function for nested arrays
            } else {
                $value = $value ?? ''; // Replace null with an empty string
            }
        }
        return $array;
    }
}

if (! function_exists('replaceNullWithEmptyStringRecursive')) {
    function replaceNullWithEmptyStringRecursive($collection)
    {
        return $collection->transform(function ($item) {
            if ($item instanceof \Illuminate\Support\Collection) {
                return replaceNullWithEmptyStringRecursive($item); // Recursively call the function for nested collection
            }
            return $item ?? ''; // Replace null with an empty string
        });
    }
}



function isInstalled(){
    if(!file_exists(storage_path('installed'))){
        return false;
    }
    return true;
}

function isDemoMode()
{
     $isDemoMode = env('DEMO_MODE');
     //$isDemoMode = 1;
    return $isDemoMode;
}

function isDevMode()
{
    return env('DEV_MODE');
}

function currentVersion(){
    $versionFilePath = base_path('version.txt');
    $version = file_get_contents($versionFilePath);
    //$version = chop($version, '"\0","\t","\n","\x0B","\r"," "'); // this function is remove the all /n/r and white space
    $version = trim($version); // this function is remove the all /n/r and white space
    //$version = floatval($version);
    //dd($version);
    if($version == ""){
        $version = "2.1.1";
    }
    return $version;
}
function fixVersion(){
    $versionFilePath = base_path('version.txt');
    $currentVersion = currentVersion();
    file_put_contents($versionFilePath, $currentVersion);
}

use Illuminate\Support\Str;

if (! function_exists('i18n_slug')) {
    function i18n_slug(string $value, string $separator = '-'): string
    {
        if (class_exists(\Normalizer::class) && \Normalizer::isNormalized($value, \Normalizer::FORM_C) === false) {
            $value = \Normalizer::normalize($value, \Normalizer::FORM_C);
        }

        // remove Hebrew/Arabic diacritics
        $value = preg_replace('/[\x{0591}-\x{05C7}\x{0610}-\x{061A}\x{064B}-\x{065F}\x{0670}\x{06D6}-\x{06ED}]+/u', '', $value);

        // replace quotes & bad punctuation with space
        $value = str_replace(
            ["\u{05F3}", "\u{05F4}", "'", '"', "’", "”", "“", "´", "`", "•", "·", "–", "—", "―", "/", "\\"],
            ' ',
            $value
        );

        // remove control/formatting
        $value = preg_replace('/[\p{C}\p{Cf}]+/u', ' ', $value);

        // keep letters/numbers from ALL languages
        $value = preg_replace('/[^\p{L}\p{N}\s-]+/u', ' ', $value);

        // collapse spaces/dashes into one separator
        $value = preg_replace('/[\s-]+/u', $separator, trim($value));

        return trim(Str::lower($value), $separator);
    }
}