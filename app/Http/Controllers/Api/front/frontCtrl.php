<?php

namespace App\Http\Controllers\Api\front;

use App\Http\Controllers\Controller;
use App\Mail\WelcomeMail;
use App\Models\User;
use App\Models\UserDetail;
use Carbon\Carbon;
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

class frontCtrl extends Controller
{
    public function individualMembership(Request $request)
    {
        if (($request->isMethod('post'))) {
            $date = new Carbon();
            $dobValidAge = $date->subYears(17)->format('Y-m-d');
            $dobValidCheck = ($request->input('applicantType') === 'child') ? 'after:' : 'before:';
            $dobValid = $dobValidCheck.$dobValidAge;
            $validator = Validator::make($request->all(), [
                'skillType.*' => 'required|distinct',
                'fullname' => 'required',
                'country' => 'required',
                'username' => 'required|alpha_dash|min:4|unique:users',
                'email' => 'required|email|unique:users',
                'acceptTerms' => 'accepted',
                'profilePhoto' => 'image|max:7000', // dimensions:min_width=470,min_height=355
                'applicantType' => 'required',
                'guardianName' => 'required_if:applicantType,child',
                'dob' => 'required_if:applicantType,child|nullable|date|'.$dobValid,
                'guardianDob' => 'required_if:applicantType,child|nullable|date|before:'.$dobValidAge,
                'guardianRelation' => 'required_if:applicantType,child',
                'guardianAddress' => 'required_if:applicantType,child|max:150',
                'guardianTelephone' => 'required_if:applicantType,child|nullable|numeric',
                'guardianEmail' => 'required_if:applicantType,child|nullable|email',
                'guardianPassport' => 'required_if:applicantType,child|nullable|image|max:3000|mimes:jpg,jpeg,png',
            ], [
                'skillType.*.required' => 'The Skill Type field is required.',
                'skillType.*.distinct' => 'Duplicate values are not allowed.',
                'fullname.required' => 'Please enter your Full Name.',
                'profilePhoto.dimensions' => 'The profile photo has invalid dimensions. Please upload an image of valid (470x355) dimensions.',
                'profilePhoto.max' => 'The profile photo must not be greater than 7MB.',
                'acceptTerms.accepted' => 'The Terms and Conditions need to be accepted.',
                'guardianPassport.required_if' => 'Please upload guardian passport\'s data page (showing photo).',
                'guardianPassport.max' => 'Guardian passport\'s data page image size must not be greater than 3MB.',
            ]);

            if ($validator->fails()) {
                return $this->sendApiError('Validation Error.', $validator->errors(), 400);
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
                        Storage::setVisibility($directory, 'public');
                    }

                    $img = Image::make($request->profilePhoto->path());
                    $resize = $img->resize(470, 355)->encode($extension);
                    Storage::put($directory.'/'.$picName, $resize->__toString(), 'public');

                    $detail->image = $picName;
                }

                // Uploading Guardian Passport
                if ($request->hasFile('guardianPassport') && $request->file('guardianPassport')->isValid()) {
                    $gExtension = $request->guardianPassport->extension();
                    $gPicName = time().'.'.$gExtension;
                    $gDirectory = 'membersFile/'.base64_encode($user_id).'/gdata';

                    if (! File::isDirectory($gDirectory)) {
                        Storage::makeDirectory($gDirectory);
                        Storage::setVisibility($gDirectory, 'public');
                    }

                    Storage::putFileAs($gDirectory, $request->file('guardianPassport'), $gPicName);
                    $detail->guardian_passport = $gPicName;
                }

                $detail->user_id = $user_id;
                $detail->skills = json_encode($request->input('skillType'));
                $detail->country = $request->input('country');
                $detail->dob = $request->input('dob');
                $detail->is_adult = ($request->input('applicantType') === 'child') ? 0 : 1;
                $detail->guardian_name = $request->input('guardianName');
                $detail->guardian_dob = $request->input('guardianDob');
                $detail->guardian_relation = $request->input('guardianRelation');
                $detail->guardian_address = $request->input('guardianAddress');
                $detail->guardian_telephone = $request->input('guardianTelephone');
                $detail->guardian_email = $request->input('guardianEmail');

                $detail->save();

                $token = Str::random(60);
                DB::table('password_resets')->insert([
                    'email' => $request->input('email'),
                    'token' => $token,
                    'created_at' => Carbon::now(),
                ]);

                Mail::to($request->input('email'))->send(new WelcomeMail($user, $token));

                return $this->sendApiResponse([], 'You have successfully joined CINEAFRI. Please check your email inbox, if not received please check in spam, in order to login into your account.');
            }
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
                'acceptTerms' => 'accepted',
                'profilePhoto' => 'image|max:7000', // dimensions:min_width=470,min_height=355
            ], [
                'serviceType.*.required' => 'The Service Type field is required.',
                'serviceType.*.distinct' => 'Duplicate values are not allowed.',
                'profilePhoto.dimensions' => 'The profile photo has invalid dimensions. Please upload an image of valid (470x355) dimensions.',
                'profilePhoto.max' => 'The profile photo must not be greater than 7MB.',
                'acceptTerms.accepted' => 'The Terms and Conditions need to be accepted.',
            ]);

            if ($validator->fails()) {
                return $this->sendApiError('Validation Error.', $validator->errors(), 400);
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
                        Storage::setVisibility($directory, 'public');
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

                Mail::to($request->input('email'))->send(new WelcomeMail($user, $token));

                return $this->sendApiResponse([], 'You have successfully joined CINEAFRI. Please check your mail in order to login into your account.');
            }
        }
    }

    public function updateProfilePic(Request $request, $userId = null)
    {
        try {
            // Uploading Profile Photo
            $validator = Validator::make($request->all(), [
                'profilePhoto' => 'required|image|max:7000', // dimensions:min_width=470,min_height=355
            ], [
                'profilePhoto.dimensions' => 'The profile photo has invalid dimensions. Please upload an image of valid (470x355) dimensions.',
                'profilePhoto.max' => 'The profile photo must not be greater than 7MB.',
            ]);

            if ($validator->fails()) {
                return $this->sendApiError('Validation Error.', $validator->errors(), 400);
            } else {
                if ($request->hasFile('profilePhoto') && $request->file('profilePhoto')->isValid()) {
                    $user_id = (int) base64_decode(urldecode($userId));

                    $userKey = (! empty($user_id)) ? $user_id : Auth::user()->id;
                    $extension = $request->profilePhoto->extension();
                    $picName = time().'.'.$extension;
                    $directory = 'membersFile/'.base64_encode($userKey);

                    if (! File::isDirectory($directory)) {
                        Storage::makeDirectory($directory);
                        Storage::setVisibility($directory, 'public');
                    }

                    if (! empty($request->input('currentProfile'))) {
                        if (Storage::exists($directory.'/'.$request->input('currentProfile'))) {
                            Storage::delete($directory.'/'.$request->input('currentProfile'));
                        }
                    }

                    $img = Image::make($request->profilePhoto->path());
                    $resize = $img->resize(470, 355)->encode($extension);
                    Storage::put($directory.'/'.$picName, $resize->__toString(), 'public');

                    $userDetail = UserDetail::where('user_id', $userKey)->first();
                    if (! empty($userDetail)) {
                        UserDetail::where('id', $userDetail->id)->update(['image' => $picName]);
                    } else {
                        UserDetail::create([
                            'user_id' => $userKey,
                            'image' => $picName,
                        ]);
                    }

                    return $this->sendApiResponse(['user' => $userKey], 'Profile image has been successfully updated.');
                } else {
                    return $this->sendApiError('The file is invalid or corrupted.', [], 400);
                }
            }
        } catch (\Exception $e) {
            return $this->sendApiError($e->getMessage(), [], 500);
        }
    }
}
