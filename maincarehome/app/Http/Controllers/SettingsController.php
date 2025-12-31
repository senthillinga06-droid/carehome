<?php

namespace App\Http\Controllers;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController{
    public function getSettings(){
        $mail = Setting::where('settings','recive_email')->first();
        $contact = Setting::where('settings','contact_url')->first();
        return view('mail-settings',['mail'=>$mail->value,'contact_url'=>$contact->value]);
    }
    
    public function update(Request $request){

        $mail = Setting::where('settings','recive_email')->first();
        $mail->value = $request->mail;
        $mail->update();
        $contact = Setting::where('settings','contact_url')->first();
        $contact->value = $request->contact_url;
        $contact->update();
        return redirect('/mail-setting');
    }
}