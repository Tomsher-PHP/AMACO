<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\BusinessSetting;
use App\Models\Page;
use Artisan;
use DB;
// use CoreComponentRepository;

class BusinessSettingsController extends Controller
{
    public function general_setting(Request $request)
    {
        // CoreComponentRepository::instantiateShopRepository();
        //CoreComponentRepository::initializeCache();
    	return view('backend.setup_configurations.general_settings');
    }

    public function update(Request $request)
    {
        $data = $request->except('_token');
        Page::updateOrCreate(
            ['type' => $request->type],
            ['data' => json_encode($data)]
        );

        flash(trans("messages.settings").' '.trans("messages.updated_msg"))->success();
        return back();
    }

     public function updateSettings(Request $request)
    {
        $lang = $request->lang ?? 'en';
        if(!empty($request->types)){
            foreach ($request->types as $key => $type) {
                
                if(gettype($type) == 'array'){
                    $lang = array_key_first($type);
                    $type = $type[$lang];
                    $business_settings = BusinessSetting::where('type', $type)->where('lang',$lang)->first();
                }else{
                    $business_settings = BusinessSetting::where('type', $type)->first();
                }

                
                $val = $request[$type] ?? null;
                if (is_string($val) && str_starts_with(trim($val), '[{') && str_ends_with(trim($val), '}]')) {
                    $decoded = json_decode($val, true);
                    if (is_array($decoded) && isset($decoded[0]['value'])) {
                        $val = implode(', ', array_column($decoded, 'value'));
                    }
                }

                if($business_settings!=null){
                    if(gettype($val) == 'array'){
                        $business_settings->value = json_encode($val);
                    }
                    else {
                        $business_settings->value = $val;
                    }
                    $business_settings->lang = str_starts_with($type, 'ar_') ? 'ar' : $lang;
                    $business_settings->save();
                }
                else{
                    $business_settings = new BusinessSetting;
                    $business_settings->type = $type;
                    if(gettype($val) == 'array'){
                        $business_settings->value = json_encode($val);
                    }
                    else {
                        $business_settings->value = $val;
                    }
                    $business_settings->lang = str_starts_with($type, 'ar_') ? 'ar' : $lang;
                    $business_settings->save();
                }
            }
        }

        Artisan::call('cache:clear');
        \Illuminate\Support\Facades\Cache::forget('business_settings');
        \Illuminate\Support\Facades\Cache::forget('business_settings_en');
        \Illuminate\Support\Facades\Cache::forget('business_settings_ar');

        flash(trans("messages.settings").' '.trans("messages.updated_msg"))->success();
        return back();
    }

    public function shipping_configuration(Request $request){
        return view('backend.general_settings.settings');
    }

    public function shipping_configuration_update(Request $request){
        $business_settings = BusinessSetting::where('type', $request->type)->first();
        $business_settings->value = $request[$request->type];
        $business_settings->save();

        Artisan::call('cache:clear');
        return back();
    }

    public function freeshipping_settings(Request $request)
    {
       
        BusinessSetting::updateOrCreate([
            'type' => 'free_shipping_status'
        ], [
            'value' => $request->free_shipping_status ? 1 : 0
        ]);

        BusinessSetting::updateOrCreate([
            'type' => 'free_shipping_min_amount'
        ], [
            'value' => $request->free_shipping_min_amount ?? 0
        ]);

        BusinessSetting::updateOrCreate([
            'type' => 'default_shipping_amount'
        ], [
            'value' => $request->default_shipping_amount ?? 0
        ]);

        flash('Settings updated successfully')->success();

        Artisan::call('cache:clear');
        return back();
    }

    public function return_settings(Request $request)
    {
        BusinessSetting::updateOrCreate([
            'type' => 'default_return_time'
        ], [
            'value' => $request->default_return_time ?? 0
        ]);

        flash('Settings updated successfully')->success();

        Artisan::call('cache:clear');
        return back();
    }

    public function delivery_settings(Request $request)
    {
        BusinessSetting::updateOrCreate([
            'type' => 'default_delivery_days'
        ], [
            'value' => $request->default_delivery_days ?? 0
        ]);

        flash('Settings updated successfully')->success();

        Artisan::call('cache:clear');
        return back();
    }

    public function vat_settings(Request $request)
    {
        BusinessSetting::updateOrCreate([
            'type' => 'default_vat'
        ], [
            'value' => $request->default_vat ?? 0
        ]);

        flash('Settings updated successfully')->success();

        Artisan::call('cache:clear');
        return back();
    }

    public function pickup_settings(Request $request)
    {
        BusinessSetting::updateOrCreate(
            ['type' => 'pickup_address'],
            ['value' => $request->pickup_address]
        );

        BusinessSetting::updateOrCreate(
            ['type' => 'pickup_latitude'],
            ['value' => $request->pickup_latitude]
        );

        BusinessSetting::updateOrCreate(
            ['type' => 'pickup_longitude'],
            ['value' => $request->pickup_longitude]
        );

        flash('Pickup location updated successfully')->success();

        Artisan::call('cache:clear');

        return back();
    }

    public function invoice_settings(Request $request)
    {
        BusinessSetting::updateOrCreate([
            'type' => 'default_invoice_logo'
        ], [
            'value' => $request->default_invoice_logo ?? ''
        ]);

        flash('Settings updated successfully')->success();

        Artisan::call('cache:clear');
        return back();
    }

    public function seo_og_image_settings(Request $request)
    {
        BusinessSetting::updateOrCreate([
            'type' => 'default_seo_og_image'
        ], [
            'value' => $request->default_seo_og_image ?? ''
        ]);

        flash('Settings updated successfully')->success();

        Artisan::call('cache:clear');
        return back();
    }

    public function cod_charge_settings(Request $request)
    {
        BusinessSetting::updateOrCreate([
            'type' => 'cod_additional_charge'
        ], [
            'value' => $request->cod_additional_charge ?? ''
        ]);

        flash('Settings updated successfully')->success();

        Artisan::call('cache:clear');
        return back();
    }

    public function payment_methods_settings(Request $request)
    {
        BusinessSetting::updateOrCreate([
            'type' => 'payment_method_cod'
        ], [
            'value' => $request->payment_method_cod ? 1 : 0
        ]);

        BusinessSetting::updateOrCreate([
            'type' => 'payment_method_cod_refund_note'
        ], [
            'value' => $request->payment_method_cod_refund_note ?? ''
        ]);

        BusinessSetting::updateOrCreate([
            'type' => 'payment_method_tabby'
        ], [
            'value' => $request->payment_method_tabby ? 1 : 0
        ]);

        BusinessSetting::updateOrCreate([
            'type' => 'payment_method_tabby_refund_note'
        ], [
            'value' => $request->payment_method_tabby_refund_note ?? ''
        ]);

        BusinessSetting::updateOrCreate([
            'type' => 'payment_method_card'
        ], [
            'value' => $request->payment_method_card ? 1 : 0
        ]);

        BusinessSetting::updateOrCreate([
            'type' => 'payment_method_card_refund_note'
        ], [
            'value' => $request->payment_method_card_refund_note ?? ''
        ]);

        flash('Payment settings updated successfully')->success();

        Artisan::call('cache:clear');
        return back();
    }
}
