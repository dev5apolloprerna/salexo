<?php

namespace App\Http\Controllers;

use App\Models\CompanyClient;
use App\Models\RequestForJoining;
use App\Models\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Role;
use App\Support\SubscriptionAlert;


class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $expiredCompaniesCount = SubscriptionAlert::expiredCompaniesQuery()->count();

        $expiredCompanies = SubscriptionAlert::expiredCompaniesQuery()->limit(5)->get();

        $companies = CompanyClient::where('isDeleted', 0);
        $activeCompaniesCount = (clone $companies)->where('iStatus', 1)
            ->where('subscription_end_date', '>=', today())->count();

        $endingSoon = (clone $companies)->whereBetween('subscription_end_date', [
            today(), today()->addDays(SubscriptionAlert::WARNING_DAYS)->endOfDay(),
        ])->orderBy('subscription_end_date');
        $endingSoonCount = (clone $endingSoon)->count();
        $endingSoon = $endingSoon->limit(8)->get();

        $joiningRequestsCount = RequestForJoining::where(['iStatus' => 1, 'isDeleted' => 0])->count();

        return view('home', compact(
            'expiredCompaniesCount',
            'expiredCompanies',
            'activeCompaniesCount',
            'endingSoonCount',
            'endingSoon',
            'joiningRequestsCount'
        ));
    }

    /**
     * User Profile
     * @param Nill
     * @return View Profile
     * @author Shani Singh
     */
    public function getProfile()
    {
        $session = Auth::user()->id;
        // dd($session);
        $users = User::where('users.id',  $session)
            ->first();
        // dd($users);

        return view('profile', compact('users'));
    }


    public function EditProfile()
    {
        $roles = Role::where('id', '!=', '1')->get();

        return view('Editprofile', compact('roles'));
    }

    /**
     * Update Profile
     * @param $profileData
     * @return Boolean With Success Message
     * @author Shani Singh
     */
    public function updateProfile(Request $request)
    {
        #Validations
        $request->validate([
            'first_name'    => 'required',
            'last_name'     => 'required',
            'mobile_number' => 'required|numeric|digits:10',
        ]);

        try {
            DB::beginTransaction();

            #Update Profile Data
            User::whereId(auth()->user()->id)->update([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'mobile_number' => $request->mobile_number,
            ]);

            #Commit Transaction
            DB::commit();

            #Return To Profile page with success
            return back()->with('success', 'Profile Updated Successfully.');
        } catch (\Throwable $th) {
            DB::rollBack();
            return back()->with('error', $th->getMessage());
        }
    }

    /**
     * Change Password
     * @param Old Password, New Password, Confirm New Password
     * @return Boolean With Success Message
     * @author Shani Singh
     */
    public function changePassword(Request $request)
    {
        $session = Auth::user()->id;

        $user = User::where('id', '=', $session)->where(['status' => 1])->first();

        if (Hash::check($request->current_password, $user->password)) {
            $newpassword = $request->new_password;
            $confirmpassword = $request->new_confirm_password;

            if ($newpassword == $confirmpassword) {
                $User = DB::table('users')
                    ->where(['status' => 1, 'id' => $session])
                    ->update([
                        'password' => Hash::make($confirmpassword),
                    ]);
                Auth::logout();
                return redirect()->route('login')->with('success', 'User Password Updated Successfully.');

                // return back()->with('success', 'User Password Updated Successfully.');
            } else {
                return back()->with('error', 'password and confirm password does not match');
            }
        } else {
            return back()->with('error', 'Current Password does not match');
        }
    }
}
