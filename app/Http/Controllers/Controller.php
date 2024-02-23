<?php

namespace App\Http\Controllers;

use App\Models\ScrappingEmails;
use App\Models\User;
use App\Services\GmailScrapperService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Http;

class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests;

    public function adminLogin(Request $request)
    {
        $email = $request->input("email");
        $password = $request->input("password");

        $user = User::where('email', $email)->first();

        if (!$user || !password_verify($password, $user->password)) {
            return back()->withInput()->with('error', 'Incorrect login or password');
        }

        Auth::attempt($request->only('email', 'password'), $request->has('remember'));
        return redirect()->to('/')->with('success', 'Login to the account is complete');
    }

    public function handleGoogleRedirect()
    {
        $scopes = ['https://www.googleapis.com/auth/gmail.readonly'];
        $parameters = [
            'access_type' => 'offline',
            'prompt' => 'consent'
        ];
        return Socialite::driver('google')->scopes($scopes)->with($parameters)->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $driver = Socialite::driver("google");
            $user = $driver->user();


            if (!$user) {
                return redirect("/")->withInput()->with('error', 'Please try google authorization again');
            }

            $email = $user->email;

            $userScrappingDb = ScrappingEmails::getByEmail($email);

            if ($userScrappingDb) {
                return redirect("/")->withInput()->with('error', "User wasn't found with email $email");
            }

            $refreshToken = $user->refreshToken;

            $correctRefreshToken = GmailScrapperService::checkAccessRefreshToken($refreshToken);

            if (!$correctRefreshToken) {
                return redirect("/")->withInput()->with('error', 'When logging in to the account, give permission to use your Gmail to read emails');
            }

            ScrappingEmails::updateTokensByEmail($email, $refreshToken);

            $userByEmail = User::getByEmail($email);

            if (!$userByEmail) {
                $userByEmail = User::createOnlyByEmail($email);
            }

            Auth::login($userByEmail, true);
            return redirect()->to('/')->with('success', 'Login to the account is complete');
        }catch(\Exception $e){
            return redirect("/")->withInput()->with('error', $e->getMessage());
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->to('/')->with('success', 'Log out success');
    }

    public function getScrappingEmails(Request $request)
    {
        $list = ScrappingEmails::getList();
        return view("admin.email-list", ["list" => $list]);
    }

    public function createScrappingEmail(Request $request)
    {
        $email = $request->input("email");
        $createdId = ScrappingEmails::createByEmail($email);
        return json_encode(["id" => $createdId]);
    }

    public function deleteScrappingEmail(Request $request)
    {
        $id = $request->input("id");
        ScrappingEmails::deleteById($id);
        return json_encode([]);
    }
}
