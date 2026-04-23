<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingController extends Controller
{
    public function index()
    {
        $radioLink = Setting::get('radio_link', '');
        $radioNombre = Setting::get('radio_nombre', 'Radio Noticiero');
        $radioSlogan = Setting::get('radio_slogan', '');
        $radioEstado = Setting::get('radio_estado', 'off');
        $radioLogo = Setting::get('radio_logo', '');
        $radioApiUrl = Setting::get('radio_api_url', '');
        $redes = [
            'facebook' => Setting::get('facebook', ''),
            'twitter' => Setting::get('twitter', ''),
            'instagram' => Setting::get('instagram', ''),
            'youtube' => Setting::get('youtube', ''),
            'whatsapp' => Setting::get('whatsapp', ''),
            'tiktok' => Setting::get('tiktok', ''),
        ];
        $nosotros = [
            'mision' => Setting::get('mision', ''),
            'vision' => Setting::get('vision', ''),
            'historia' => Setting::get('historia', ''),
        ];
        
        return view('admin.settings.index', compact('radioLink', 'radioNombre', 'radioSlogan', 'radioEstado', 'radioLogo', 'radioApiUrl', 'redes', 'nosotros'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'radio_nombre' => 'required|max:100',
            'radio_link' => 'nullable|url',
        ]);

        Setting::set('radio_nombre', $request->radio_nombre);
        Setting::set('radio_slogan', $request->radio_slogan ?? '');
        Setting::set('radio_link', $request->radio_link);
        Setting::set('radio_estado', $request->has('radio_estado') ? 'on' : 'off');
        Setting::set('radio_api_url', $request->radio_api_url);

        Setting::set('facebook', $request->facebook ?? '');
        Setting::set('twitter', $request->twitter ?? '');
        Setting::set('instagram', $request->instagram ?? '');
        Setting::set('youtube', $request->youtube ?? '');
        Setting::set('whatsapp', $request->whatsapp ?? '');
        Setting::set('tiktok', $request->tiktok ?? '');

        Setting::set('mision', $request->mision ?? '');
        Setting::set('vision', $request->vision ?? '');
        Setting::set('historia', $request->historia ?? '');

        if ($request->hasFile('radio_logo')) {
            $logo = $request->file('radio_logo')->store('radio', 'public');
            Setting::set('radio_logo', $logo);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Configuración guardada correctamente');
    }
}
