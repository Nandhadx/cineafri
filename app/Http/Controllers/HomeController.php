<?php

namespace App\Http\Controllers;

use App\Mail\IndividualMembership;
use App\Mail\RecoverPassword;
use App\Models\Content;
use App\Models\FollowUser;
use App\Models\Media;
use App\Models\Tags\TagMeta;
use App\Models\User;
use App\Models\UserDetail;
use Carbon\Carbon;
use Hashids\Hashids;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Intervention\Image\ImageManagerStatic as Image;

class HomeController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function about()
    {
        $content = Content::where('page_name', 'about')->first();

        return view('front.about', ['content' => $content]);
    }

    public function join()
    {
        return view('front.join');
    }

    public function eligibilityList($target)
    {
        if ($target === 'individual') {
            $skillsData = DB::table('skill_set_individual')->where('skills', 'not like', '%other%')->orderBy('skills', 'asc')->pluck('skills');
            $limit = ((int) round($skillsData->count() / 4) % 2 == 0) ? round($skillsData->count() / 4) : round($skillsData->count() / 4) + 1;
            $skills = $skillsData->chunk($limit);
            $services = [];
        } elseif ($target === 'company') {
            $servicesData = DB::table('service_set_corporate')->where('services', 'not like', '%other%')->orderBy('services', 'asc')->pluck('services');
            $limit = ((int) round($servicesData->count() / 4) % 2 == 0) ? round($servicesData->count() / 4) : round($servicesData->count() / 4) + 1;
            $services = $servicesData->chunk($limit);
            $skills = [];
        } else {
            return abort(404, 'Page not found.');
        }

        return view('front.eligibility', ['skills' => $skills, 'services' => $services, 'target' => $target]);
    }

    public function login(Request $request, $id = null)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'username' => 'required',
                'password' => 'required',
            ]);

            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return $this->sendApiError('Validation Error.', $validator->errors(), 400);
                } else {
                    return back()->withErrors($validator)->withInput($request->all());
                }
            } else {
                if (Auth::attempt(['username' => $request->input('username'), 'password' => $request->input('password'), 'is_inactive' => 0]) || Auth::attempt(['email' => $request->input('username'), 'password' => $request->input('password'), 'is_inactive' => 0])) {
                    if ($request->expectsJson()) {
                        $success['axs_token'] = Auth::user()->createToken(config('app.name'))->accessToken;

                        return $this->sendApiResponse($success, 'You have successfully Logged In.');
                    } else {
                        if (Auth::user()->is_admin == 1) {
                            return redirect()->route('admin.dashboard');
                        } else {
                            return redirect()->route('user.edit');
                        }
                    }
                } else {
                    if ($request->expectsJson()) {
                        return $this->sendApiError('Unauthorised.', ['error' => 'Invalid Username/E-mail Address or Password.'], 403);
                    } else {
                        return back()->withErrors(['critical' => 'Invalid Username/E-mail Address or Password.'])->withInput($request->all());
                    }
                }
            }
        }

        if ($request->isMethod('get')) {
            if (! empty($id) && Auth::check()) {
                $user_id = base64_decode(urldecode($id));
                $user = User::where('id', $user_id)->first();
                $tagMeta = TagMeta::where(['user_id' => $user_id, 'section' => 1])->get();
                $graphicFiles = Media::where(['user_id' => $user_id, 'type' => 2])->get();
                $totalFollowers = FollowUser::where('following_id', $user_id)->count();
                $following = FollowUser::where('follower_id', $user_id)->count();
                $isFollowing = FollowUser::where('follower_id', Auth::user()->id)->where('following_id', $user_id)->first();

                return view('front.user.user', [
                    'user' => $user,
                    'tagMeta' => $tagMeta,
                    'graphicFiles' => $graphicFiles,
                    'totalFollowers' => $totalFollowers,
                    'following' => $following,
                    'isFollowing' => $isFollowing,
                    'accessToken' => Auth::user()->createToken(config('app.name'))->accessToken,
                ]);
            } elseif (Auth::check()) {
                $user = User::where('id', Auth::user()->id)->first();
                $tagMeta = TagMeta::where(['user_id' => Auth::user()->id, 'section' => 1])->get();
                $graphicFiles = Media::where(['user_id' => Auth::user()->id, 'type' => 2])->get();
                $totalFollowers = FollowUser::where('following_id', Auth::user()->id)->count();
                $following = FollowUser::where('follower_id', Auth::user()->id)->count();

                return view('front.user.user', [
                    'user' => $user,
                    'tagMeta' => $tagMeta,
                    'graphicFiles' => $graphicFiles,
                    'totalFollowers' => $totalFollowers,
                    'following' => $following,
                    'isFollowing' => null,
                    'accessToken' => Auth::user()->createToken(config('app.name'))->accessToken,
                ]);
            } elseif (! empty($id)) {
                return view('front.user.no-access');
            } else {
                return view('front.login');
            }
        }
    }

    public function logout(Request $request)
    {
        if ($request->expectsJson()) {
            $user = Auth::user()->token();
            $user->revoke();

            return $this->sendApiResponse([], 'You have successfully Logged Out.');
        } else {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/');
        }
    }

    public function recoverPassword(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'username' => 'required',
            ], [
                'username.required' => 'Username/E-mail Address is required',
            ]);

            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return $this->sendApiError('Validation Error.', $validator->errors(), 400);
                } else {
                    return back()->withErrors($validator)->withInput($request->all());
                }
            } else {
                $user = User::where('email', $request->input('username'))->orWhere('username', $request->input('username'))->first();

                if (empty($user) || ! isset($user->email)) {
                    if ($request->expectsJson()) {
                        return $this->sendApiError('Invalid Credentials.', ['error' => 'Invalid Username or E-mail Address!'], 404);
                    } else {
                        return back()->withErrors(['critical' => 'Invalid Username or E-mail Address!'])->withInput($request->all());
                    }
                }

                $token = Str::random(60);
                DB::table('password_resets')->insert([
                    'email' => $user->email,
                    'token' => $token,
                    'created_at' => Carbon::now(),
                ]);

                Mail::to($user->email)->send(new RecoverPassword($user, $token));

                if ($request->expectsJson()) {
                    return $this->sendApiResponse([], 'We have sent you a mail. Please check your inbox.');
                } else {
                    return redirect()->route('login')->withSuccess('We have sent you a mail. Please check your inbox.');
                }
            }
        }
        if ($request->isMethod('get')) {
            return view('front.recoverPassword');
        }
    }

    public function resetPassword(Request $request, $token = null, $user_id = null)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'email' => 'required',
                'password' => 'required|confirmed',
                'password_confirmation' => 'required',
            ]);

            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return $this->sendApiError('Validation Error.', $validator->errors(), 400);
                } else {
                    return back()->withErrors($validator)->withInput($request->all());
                }
            } else {
                $update_request = DB::table('password_resets')->where(['email' => $request->input('email'), 'token' => $request->input('token')])->first();

                if (! $update_request) {
                    if ($request->expectsJson()) {
                        return $this->sendApiError('Invalid Token.', ['error' => 'Invalid token!'], 500);
                    } else {
                        return back()->withErrors(['critical' => 'Invalid token!'])->withInput();
                    }
                }

                $user = User::where('email', $request->input('email'))->update(['password' => Hash::make($request->input('password'))]);

                DB::table('password_resets')->where(['email' => $request->input('email')])->delete();

                if (Auth::attempt(['email' => $request->input('email'), 'password' => $request->input('password')])) {
                    if ($request->expectsJson()) {
                        $success['axs_token'] = Auth::user()->createToken(config('app.name'))->accessToken;

                        return $this->sendApiResponse($success, 'You have successfully Logged In.');
                    } else {
                        return redirect()->route('user.edit');
                    }
                }
            }
        }
        if ($request->isMethod('get')) {
            $hashids = new Hashids();
            if (! empty($user_id)) {
                $user = User::find($hashids->decode(urldecode($user_id))[0]);
                $email = $user->email;
            } else {
                $email = null;
            }

            return view('front.resetPassword', ['email' => $email, 'token' => $token]);
        }
    }

    public function individualMembership(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'skillType.*' => 'required|distinct',
                'fullname' => 'required',
                'country' => 'required',
                'username' => 'required|alpha_dash|min:4|unique:users',
                'email' => 'required|unique:users',
                'profilePhoto' => 'image|dimensions:min_width=470,min_height=355|max:2000',
            ], [
                'skillType.*.required' => 'The Skill Type field is required.',
                'skillType.*.distinct' => 'Duplicate values are not allowed.',
                'fullname.required' => 'Please enter your Full Name.',
                'profilePhoto.max' => 'The profile photo must not be greater than 2MB.',
            ]);
            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return $this->sendApiError('Validation Error.', $validator->errors(), 400);
                } else {
                    return back()->withErrors($validator)->withInput($request->all());
                }
            } else {
                $key = Str::random(10);
                $user = new User;
                $user->name = $request->input('fullname');
                $user->username = $request->input('username');
                $user->email = $request->input('email');
                $user->password = Hash::make($key);
                $user->save();
                $user_id = $user->id;

                $detail = new UserDetail;

                // Uploading Profile Photo
                if ($request->hasFile('profilePhoto') && $request->file('profilePhoto')->isValid()) {
                    $extension = $request->profilePhoto->extension();
                    $picName = time().'.'.$extension;
                    $directory = 'membersFile/'.base64_encode($user_id);

                    if (! File::isDirectory($directory)) {
                        Storage::makeDirectory($directory);
                    }

                    $img = Image::make($request->profilePhoto->path());
                    $resize = $img->resize(470, 355)->encode($extension);
                    Storage::put($directory.'/'.$picName, $resize->__toString(), 'public');

                    $detail->image = $picName;
                }

                $detail->user_id = $user_id;
                $detail->skills = json_encode($request->input('skillType'));
                $detail->country = $request->input('country');
                $detail->save();

                $token = Str::random(60);
                DB::table('password_resets')->insert([
                    'email' => $request->input('email'),
                    'token' => $token,
                    'created_at' => Carbon::now(),
                    'textpass' => $key,
                ]);
                Mail::to($request->input('email'))->send(new IndividualMembership($user, $token));
                if ($request->expectsJson()) {
                    return $this->sendApiResponse([], 'You have successfully joined CINEAFRI. Please check your mail in order to login into your account.');
                } else {
                    return redirect()->route('login')->withSuccess('You have successfully joined CINEAFRI. Please check your mail in order to login into your account.');
                }
            }
        }
        if ($request->isMethod('get')) {
            $skills = DB::table('skill_set_individual')->orderBy('skills', 'asc')->get();
            $countries = DB::table('collection_countries')->get();

            return view('front.individualForm', ['skills' => $skills, 'countries' => $countries]);
        }
    }

    public function corporateMembership(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'company' => 'required',
                'country' => 'required',
                'serviceType.*' => 'required|distinct',
                'username' => 'required|alpha_dash|min:4|unique:users',
                'email' => 'required|unique:users',
                'profilePhoto' => 'image|dimensions:min_width=470,min_height=355|max:2000',
            ], [
                'serviceType.*.required' => 'The Service Type field is required.',
                'serviceType.*.distinct' => 'Duplicate values are not allowed.',
                'profilePhoto.max' => 'The profile photo must not be greater than 2MB.',
            ]);
            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return $this->sendApiError('Validation Error.', $validator->errors(), 400);
                } else {
                    return back()->withErrors($validator)->withInput($request->all());
                }
            } else {
                $key = Str::random(10);
                $user = new User;
                $user->username = $request->input('username');
                $user->email = $request->input('email');
                $user->password = Hash::make($key);
                $user->is_company = 1;
                $user->save();

                $user_id = $user->id;

                $detail = new UserDetail;

                // Uploading Profile Photo
                if ($request->hasFile('profilePhoto') && $request->file('profilePhoto')->isValid()) {
                    $extension = $request->profilePhoto->extension();
                    $picName = time().'.'.$extension;
                    $directory = 'membersFile/'.base64_encode($user_id);

                    if (! File::isDirectory($directory)) {
                        Storage::makeDirectory($directory);
                    }

                    $img = Image::make($request->profilePhoto->path());
                    $resize = $img->resize(470, 355)->encode($extension);
                    Storage::put($directory.'/'.$picName, $resize->__toString(), 'public');

                    $detail->image = $picName;
                }

                $detail->user_id = $user_id;
                $detail->business_name = $request->input('company');
                $detail->services = json_encode($request->input('serviceType'));
                $detail->country = $request->input('country');
                $detail->save();

                $token = Str::random(60);
                DB::table('password_resets')->insert([
                    'email' => $request->input('email'),
                    'token' => $token,
                    'created_at' => Carbon::now(),
                ]);

                Mail::to($request->input('email'))->send(new IndividualMembership($user, $token));

                if ($request->expectsJson()) {
                    return $this->sendApiResponse([], 'You have successfully joined CINEAFRI. Please check your mail in order to login into your account.');
                } else {
                    return redirect()->route('login')->withSuccess('You have successfully joined CINEAFRI. Please check your mail in order to login into your account.');
                }
            }
        }
        if ($request->isMethod('get')) {
            $services = DB::table('service_set_corporate')->orderBy('services', 'asc')->get();
            $countries = DB::table('collection_countries')->get();

            return view('front.corporateForm', ['services' => $services, 'countries' => $countries]);
        }
    }

    public function terms(Request $request)
    {
        if ($request->isMethod('get')) {
            $content = Content::where('page_name', 'terms')->first();

            return view('front.terms', ['content' => $content]);
        }
    }

    public function adRates()
    {
        return view('front.add-rates');
    }

    public function toggleUserFollow(Request $request, $id)
    {
        if ($request->isMethod('get')) {
            try {
                $user_id = base64_decode(urldecode($id));
                $userData = User::find($user_id);
                $check = FollowUser::where('follower_id', Auth::user()->id)->where('following_id', $user_id)->first();
                if (! empty($check)) {
                    FollowUser::where('follower_id', Auth::user()->id)->where('following_id', $user_id)->delete();
                    $status = 'unfollowed';
                } else {
                    FollowUser::create([
                        'follower_id' => Auth::user()->id,
                        'following_id' => $user_id,
                    ]);
                    $status = 'followed';
                }

                return back()->withSuccess('Successfully '.$status.' '.$userData->username.'.');
            } catch (\Throwable $th) {
                return back()->withErrors(['critical' => 'Invalid user ID.']);
            }
        }
    }
}
