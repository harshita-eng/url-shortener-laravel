<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UrlShortners;
use App\Models\User;
use App\Models\Companies;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Redirect, Session, Auth, Str;


class ShortCodeController extends Controller
{

    public function createShortner() {

        $data['title'] = 'Create Url';
        return view('create_short_code', $data);
    }

    public function storeShortUrl(request $request) 
    {
        $req = $request->all();
        $rule = array(
            'original_url' => 'required|url'
        );
        $validator = Validator::make($req,$rule);
        if($validator->fails()) 
        {
            return Redirect::back()->withErrors($validator)->withInput();
        } else {

            $existingUrl = UrlShortners::where('main_url', $req['original_url'])->first();
            if($existingUrl) {
                Session::flash('message', 'Short code already generated for this url -  '.$existingUrl['short_code']); 
                return redirect()->back();
            } else {
                $code = Str::random(6);
                $shortUrl = url($code);
            }

            $newShortner = new UrlShortners;
            $newShortner->user_id  = Auth::user()->id;
            $newShortner->main_url = $request['original_url'];
            $newShortner->short_code = $shortUrl;
            $newShortner->save();

            Session::flash('message', 'Short code generated successfully - ' . $shortUrl); 
            return redirect()->route('dashboard');
        }
    }
}
