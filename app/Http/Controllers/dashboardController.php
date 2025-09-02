<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\UrlShortners;
use App\Models\User;
use App\Models\Companies;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Redirect, Session, Auth, Str;



class dashboardController extends Controller
{
    public function dashboard() 
    {
        $authuser = Auth::user();
        $data['title'] = 'Dashboard';
        if(!Auth::check()) {
            return view('login');
        } else {
            if($authuser->user_roles == 1)  // super admin will view all the created urls 
            {
                $companyArr = [];
                $data['companies'] = [];
                $data['shortUrls'] = UrlShortners::orderBy('id', 'DESC')->paginate('5');
                $data['Users'] = User::where('user_roles', '!=', '1')->get();
                $companies = Companies::orderBy('id', 'DESC')->get();
                if(count($companies) > 0) {
                    foreach($companies as $company) {
                        $totalUsers = User::where('company_id', $company->id)->select('id')->get()->toArray();
                        $totalUrls = UrlShortners::whereIn('user_id', $totalUsers)->count();
                        $obj['id'] = $company->id;
                        $obj['name'] = $company->name;
                        $obj['totalUsers'] = count($totalUsers);
                        $obj['totalUrls']  = $totalUrls;

                        $companyArr[] = $obj;
                    }
                }
                if(count($companyArr) > 0) {
                    $data['companies'] = $companyArr;
                }
            } 
            else if($authuser->user_roles == 2) {
                
                // Admin can see list of urls only created by his company
                $getUserIds = User::where('company_id', $authuser->company_id)->select('id')->get()->toArray();
                $data['shortUrls'] = UrlShortners::whereIn('user_id', $getUserIds)->orderBy('id', 'DESC')->paginate(5);

                $data['teamMembers'] = User::where('company_id', $authuser->company_id)->paginate(5);

            }
            else if($authuser->user_roles == 3) {

                // memeber will see only its own created url's
                $data['shortUrls'] = UrlShortners::with('user', 'user.company')->where('user_id', $authuser->id)->orderBy('id', 'DESC')->paginate('5');            }
            return view('dashboard', $data);
        }
    }

    public function invite() 
    {   
        $data['title'] = 'Invite';
        return view('invite_clients', $data);   // invite new admin and member 
    }

    public function storeInvite(request $request) { 

        $req = $request->all();
        $rule = array(
            'name' => 'required',
            'email' => 'required',
        );
        $validator = Validator::make($req,$rule);
        if($validator->fails()) 
        {
            return Redirect::back()->withErrors($validator)->withInput();

        }
    }
}
