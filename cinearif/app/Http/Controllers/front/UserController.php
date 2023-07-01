<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Models\Media;
use App\Models\Tags\Tag;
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
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Intervention\Image\ImageManagerStatic as Image;

class UserController extends Controller
{
    private const PLACEHOLDE_IMAGE_NAME = 'CINEAFRI_PLACEHOLDER-01.jpg';

    public function editUser(Request $request, $userId = null)
    {
        $user_id = base64_decode(urldecode($userId));
        $detail = User::find((! empty($user_id)) ? $user_id : Auth::user()->id);
        if ($request->isMethod('post')) {
            if ($detail->is_company == 1) {
                $rules = [
                    'serviceType.*' => 'required|distinct',
                    'companyName' => 'required',
                ];
            } else {
                $rules = [
                    'skillType.*' => 'required|distinct',
                    'skillLevel' => 'required',
                    'fullName' => 'required',
                ];
            }
            $date = new Carbon();
            $dobValidAge = $date->subYears(17)->format('Y-m-d');
            $dobValidCheck = ($request->input('applicantType') === 'child') ? 'after:' : 'before:';
            $dobValid = $dobValidCheck.$dobValidAge;
            $rules['profilePhoto'] = 'image|dimensions:min_width=470,min_height=355|max:2000';
            $rules['country'] = 'required';
            $rules['cityOrProvince'] = 'required';
            $rules['telephone'] = 'required|numeric';
            $rules['whatsapp'] = 'nullable|min:10|max:15';
            $rules['skype'] = 'nullable|min:6|max:32';
            $rules['username'] = 'required|alpha_dash|min:4|unique:users,username,'.$detail->id;
            $rules['email'] = 'required|email|unique:users,email,'.$detail->id;
            $rules['prefer.*'] = 'distinct';
            $rules['website.*'] = 'distinct';
            $rules['audioLinks'] = 'distinct';
            $rules['graphic.*'] = 'file|mimes:doc,docx,pdf,jpg,jpeg';
            $rules['guardianName'] = 'required_if:applicantType,child';
            $rules['dob'] = 'required_if:applicantType,child|nullable|date|'.$dobValid;
            $rules['guardianDob'] = 'required_if:applicantType,child|nullable|date|before:'.$dobValidAge;
            $rules['guardianRelation'] = 'required_if:applicantType,child';
            $rules['guardianAddress'] = 'required_if:applicantType,child|max:150';
            $rules['guardianTelephone'] = 'required_if:applicantType,child|nullable|numeric';
            $rules['guardianEmail'] = 'required_if:applicantType,child|nullable|email';
            $rules['guardianPassport'] = 'nullable|image|max:3000|mimes:jpg,jpeg,png';
            $rules['agent'] = 'nullable';
            $rules['agentEmail'] = 'nullable|email';
            $rules['agentTelephone'] = 'nullable|numeric';
            if (! empty($request->input('password')) || ! empty($request->input('password_confirmation')) || (! empty($request->input('email')) && $request->input('email') != $detail->email)) {
                if (! empty($user_id) && $detail->is_admin === 1) {
                    $rules['password'] = 'required_with:password_confirmation|confirmed';
                    $rules['password_confirmation'] = 'required_with:password';
                } else {
                    $rules['currentPassword'] = 'required_with:email,password';
                    $rules['password'] = 'required_with:password_confirmation|confirmed';
                    $rules['password_confirmation'] = 'required_with:password';
                }
            }

            $validator = Validator::make($request->all(), $rules, [
                'profilePhoto.dimensions' => 'The profile photo has invalid dimensions. Please upload an image of valid (470x355) dimensions.',
                'profilePhoto.max' => 'The profile photo must not be greater than 2MB.',
                'serviceType.*.required' => 'The service type field is required.',
                'serviceType.*.distinct' => 'Duplicate values are not allowed.',
                'skillType.*.required' => 'The skill type field is required.',
                'skillType.*.distinct' => 'Duplicate values are not allowed.',
                'prefer.*.distinct' => 'Duplicate values are not allowed.',
                'website.*.distinct' => 'Duplicate values are not allowed.',
                'guardianPassport.max' => 'Guardian passport\'s data page image size must not be greater than 3MB.',
            ]);

            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return $this->sendApiError('Validation Error.', $validator->errors(), 400);
                } else {
                    return back()->withErrors($validator)->withInput($request->all());
                }
            } else {
                $primary = []; // Array for user's primary data.
                $secondary = []; // Array for user's secondary data.

                // Uploading Profile Photo
                if ($request->hasFile('profilePhoto') && $request->file('profilePhoto')->isValid()) {
                    $extension = $request->profilePhoto->extension();
                    $picName = time().'.'.$extension;
                    $directory = 'membersFile/'.base64_encode($detail->id);

                    if (! File::isDirectory($directory)) {
                        Storage::makeDirectory($directory);
                    }

                    if (! empty($request->input('currentProfile'))) {
                        if (Storage::exists($directory.'/'.$request->input('currentProfile'))) {
                            Storage::delete($directory.'/'.$request->input('currentProfile'));
                        }
                    }

                    $img = Image::make($request->profilePhoto->path());
                    $resize = $img->resize(470, 355)->encode($extension);
                    Storage::put($directory.'/'.$picName, $resize->__toString(), 'public');

                    $secondary['image'] = $picName;
                }
                // Uploading Guardina Passport Image
                if ($request->hasFile('guardianPassport') && $request->file('guardianPassport')->isValid()) {
                    $gExtension = $request->guardianPassport->extension();
                    $gPicName = time().'.'.$gExtension;
                    $gDirectory = 'membersFile/'.base64_encode($detail->id).'/gdata';

                    if (! File::isDirectory($gDirectory)) {
                        Storage::makeDirectory($gDirectory);
                    }
                    if (! empty($request->input('currentPassport'))) {
                        if (Storage::exists($gDirectory.'/'.$request->input('currentPassport'))) {
                            Storage::delete($gDirectory.'/'.$request->input('currentPassport'));
                        }
                    }

                    Storage::putFileAs($gDirectory, $request->file('guardianPassport'), $gPicName);
                    $secondary['guardian_passport'] = $gPicName;
                }

                // Uploading graphic file
                if ($request->hasFile('graphic')) {
                    foreach ($request->file('graphic') as $sample) {
                        $graphicName = $sample->getClientOriginalName();
                        $directory = 'membersFile/'.base64_encode($detail->id);

                        if (! File::isDirectory($directory)) {
                            Storage::makeDirectory($directory);
                        }

                        Storage::put($directory.'/'.$graphicName, file_get_contents($sample), 'public');

                        $media = new Media;
                        $media->file = $graphicName;
                        $media->user_id = $detail->id;
                        $media->type = 2;
                        $media->save();
                    }
                }

                // Managing Tags
                if (! empty($request->input('tags'))) {
                    $tags = explode(',', $request->input('tags'));
                    // Delete all `tag_meta` for user's profile.
                    DB::table('tag_meta')->where(['user_id' => $detail->id, 'section' => 1])->delete();
                    foreach ($tags as $tag) {
                        $collection = Tag::where('tag_name', $tag)->get();
                        // Search if the `tag` aleardy exists or not to prevent duplicacy.
                        if ($collection->isEmpty()) {
                            // Save `tag` only if the current `tag` doesn't exist.
                            $_tag = new Tag;
                            $_tag->tag_name = $tag;
                            $_tag->save();

                            $tagID = $_tag->id;

                            $tagMeta = new TagMeta;
                            $tagMeta->tag_id = $tagID;
                            $tagMeta->user_id = $detail->id;
                            $tagMeta->section = 1;
                            $tagMeta->save();
                        } else {
                            $collectedTag = $collection->first();

                            $tagMeta = new TagMeta;
                            $tagMeta->tag_id = $collectedTag->id;
                            $tagMeta->user_id = $detail->id;
                            $tagMeta->section = 1;
                            $tagMeta->save();
                        }
                    }
                }

                // Managing user details.
                $primary['name'] = $request->input('fullName');
                $primary['username'] = $request->input('username');
                $primary['email'] = $request->input('email');
                $primary['is_visible'] = 1;
                if (! empty($request->input('password'))) {
                    $primary['password'] = Hash::make($request->input('password'));
                }

                if (Auth::user()->is_company == 1) {
                    $secondary['services'] = json_encode($request->input('serviceType'));
                } else {
                    $secondary['skills'] = json_encode($request->input('skillType'));
                }

                $secondary['business_name'] = $request->input('companyName');
                $secondary['skill_level'] = $request->input('skillLevel');
                $secondary['resume'] = $request->input('resume');
                $secondary['websites'] = json_encode($request->input('website'));
                $secondary['audio_links'] = json_encode($request->input('audioLinks'));
                $secondary['preferred_project_type'] = json_encode($request->input('prefer'));
                $secondary['country'] = $request->input('country');
                $secondary['address'] = $request->input('address');
                $secondary['city_or_province'] = $request->input('cityOrProvince');
                $secondary['postal_code'] = $request->input('zipCode');
                $secondary['telephone'] = $request->input('telephone');
                $secondary['whatsapp'] = $request->input('whatsapp');
                $secondary['skype'] = $request->input('skype');
                $secondary['facebook'] = $request->input('facebook');
                $secondary['instagram'] = $request->input('instagram');
                $secondary['linkedin'] = $request->input('linkedin');
                $secondary['equipment'] = $request->input('tools');
                $secondary['video_links'] = json_encode($request->input('videoLinks'));
                $secondary['guardian_name'] = $request->input('guardianName');
                $secondary['guardian_dob'] = $request->input('guardianDob');
                $secondary['dob'] = $request->input('dob');
                $secondary['is_adult'] = ($request->input('applicantType') === 'child') ? 0 : 1;
                $secondary['guardian_relation'] = $request->input('guardianRelation');
                $secondary['guardian_address'] = $request->input('guardianAddress');
                $secondary['guardian_telephone'] = $request->input('guardianTelephone');
                $secondary['guardian_email'] = $request->input('guardianEmail');
                $secondary['agent'] = $request->input('agent');
                $secondary['agent_email'] = $request->input('agentEmail');
                $secondary['agent_telephone'] = $request->input('agentTelephone');

                User::where('id', $detail->id)->update($primary);
                UserDetail::updateOrCreate(['user_id' => $detail->id], $secondary);

                if ($request->expectsJson()) {
                    return $this->sendApiResponse([], 'The changes have been saved.');
                } else {
                    return redirect()->route('login')->withSuccess('The changes have been saved.');
                }
            }
        }

        if ($request->isMethod('get')) {
            $countries = DB::table('collection_countries')->get();
            $skills = DB::table('skill_set_individual')->where('skills', 'not like', '%other%')->orderBy('skills', 'asc')->get();
            $services = DB::table('service_set_corporate')->orderBy('services', 'asc')->get();

            $tagMeta = TagMeta::where(['user_id' => (! empty($user_id)) ? $user_id : Auth::user()->id, 'section' => 1])->get();

            $graphicFiles = Media::where(['user_id' => (! empty($user_id)) ? $user_id : Auth::user()->id, 'type' => 2])->get();
            $hashids = new Hashids();

            DB::statement("SET SQL_MODE=''");
            $popularTags = DB::table('tags')->join('tag_meta', 'tags.id', '=', 'tag_meta.tag_id')->select('tags.*')->groupBy('tags.id')->orderByRaw('COUNT(tags.id) DESC')->limit(30)->get();

            return view('front.user.edit', [
                'countries' => $countries,
                'skills' => $skills,
                'services' => $services,
                'user' => $detail,
                'tagMeta' => $tagMeta,
                'popularTags' => $popularTags,
                'graphicFiles' => $graphicFiles,
                'hashids' => $hashids,
                'userId' => $user_id,
                'userToken' => Auth::user()->createToken(config('app.name'))->accessToken,
            ]);
        }
    }

    public function fetchTags(Request $request)
    {
        if ($request->isMethod('post')) {
            if ($request->expectsJson()) {
                $tag = $request->input('tag');
                if (empty($tag)) {
                    return $this->sendApiResponse([], 'Sucessfully retrieved tags.');
                }
                $result = Tag::where('tag_name', 'like', '%'.$tag.'%')->get();

                return $this->sendApiResponse($result, 'Sucessfully retrieved tags.');
            } else {
                return $this->sendApiError('Incalid Access.', ['error' => 'Missing parameters.'], 403);
            }
        }
    }

    public function removeMedia(Request $request, $type)
    {
        if ($request->isMethod('get')) {
            $directory = 'membersFile/'.base64_encode(Auth::user()->id);
            $detail = UserDetail::where('user_id', Auth::user()->id)->first();
            $hashids = new Hashids();
            $col = [];
            switch ($type) {
                case 'image':
                    if (! empty($detail->image)) {
                        if (Storage::exists($directory.'/'.$detail->image)) {
                            Storage::delete($directory.'/'.$detail->image);
                        }
                    }
                    $col['image'] = '';
                    UserDetail::where('user_id', Auth::user()->id)->update($col);
                    break;
                case 'audio':
                    if ($request->has('a')) {
                        $file_id = $hashids->decode($request->input('a'))[0];
                        $media = Media::find($file_id);
                        if (! empty($media) && ! empty($media->file)) {
                            if (Storage::exists($directory.'/'.$media->file)) {
                                Storage::delete($directory.'/'.$media->file);
                            }
                        }

                        Media::destroy($file_id);
                    }
                    break;
                case 'graphic':
                    if ($request->has('g')) {
                        $file_id = $hashids->decode($request->input('g'))[0];
                        $media = Media::find($file_id);
                        if (! empty($media) && ! empty($media->file)) {
                            if (Storage::exists($directory.'/'.$media->file)) {
                                Storage::delete($directory.'/'.$media->file);
                            }
                        }

                        Media::destroy($file_id);
                    }
                    break;
                default:
                    if ($request->expectsJson()) {
                        return $this->sendApiError('Invalid URL.', ['error' => 'Invalid URL access.'], 404);
                    } else {
                        return back()->withErrors(['critical' => 'Invalid URL access.']);
                    }
                    break;
            }
            if ($request->expectsJson()) {
                return $this->sendApiResponse([], 'Sucessfully deleted file.');
            } else {
                return back()->withSuccess('The changes have been saved.');
            }
        }
    }

    public function cancelAccount(Request $request)
    {
        if ($request->isMethod('get')) {
            if (Auth::user()->is_admin == 1 || Auth::user()->is_staff == 1) {
                if ($request->expectsJson()) {
                    return $this->sendApiError('Request Denied.', ['error' => 'Operator account cannot be deleted via front-end API.'], 403);
                } else {
                    return back()->withErrors(['critical' => 'Operator account cannot be deleted via front-end website.']);
                }
            } else {
                $directory = 'membersFile/'.base64_encode(Auth::user()->id);
                User::destroy(Auth::user()->id);
                if (File::isDirectory($directory)) {
                    Storage::deleteDirectory($directory);
                }
                if ($request->expectsJson()) {
                    return $this->sendApiResponse([], 'Sucessfully deleted user account.');
                } else {
                    return redirect('/');
                }
            }
        }
    }

    public function memberList(Request $request)
    {
        if ($request->isMethod('get')) {
            $userFilter = [];
            $userFilter['users.is_company'] = 0;
            $userFilter['users.is_visible'] = 1;

            if (! empty($request->input('country'))) {
                $userFilter['user_detail.country'] = $request->input('country');
            }

            $jsonSql = '';
            $jsonSearch = 0;

            $sql = DB::table('users')->join('user_detail', 'users.id', '=', 'user_detail.user_id')->select('users.id', 'users.name', 'user_detail.skills', 'user_detail.image')->where($userFilter);

            if (! empty($request->input('skill')) && ! empty($request->input('fee_type'))) {
                $jsonSql = $sql->whereJsonContains('user_detail.skills', $request->input('skill'))->whereJsonContains('user_detail.preferred_project_type', $request->input('fee_type'));
                $jsonSearch = 1;
            }

            if (! empty($request->input('skill')) && empty($request->input('fee_type'))) {
                $jsonSql = $sql->whereJsonContains('user_detail.skills', $request->input('skill'));
                $jsonSearch = 1;
            }

            if (! empty($request->input('fee_type')) && empty($request->input('skill'))) {
                $jsonSql = $sql->whereJsonContains('user_detail.preferred_project_type', $request->input('fee_type'));
                $jsonSearch = 1;
            }

            if ($jsonSearch === 1) {
                $users = $jsonSql->orderByDesc('users.id')->simplePaginate(16);
            } else {
                $users = $sql->orderByDesc('users.id')->simplePaginate(16);
            }

            $skills = DB::table('skill_set_individual')->orderBy('skills', 'asc')->get();
            $countries = DB::table('collection_countries')->get();

            return view('front.memberList', ['users' => $users, 'skills' => $skills, 'countries' => $countries, 'placeholderImage' => self::PLACEHOLDE_IMAGE_NAME]);
        }
    }

    public function serviceList(Request $request)
    {
        if ($request->isMethod('get')) {
            $userFilter = [];
            $userFilter['users.is_company'] = 1;
            $userFilter['users.is_visible'] = 1;

            if (! empty($request->input('country'))) {
                $userFilter['user_detail.country'] = $request->input('country');
            }

            $jsonSql = '';
            $jsonSearch = 0;

            $sql = DB::table('users')->join('user_detail', 'users.id', '=', 'user_detail.user_id')->select('users.id', 'users.name', 'user_detail.services', 'user_detail.image')->where($userFilter);

            if (! empty($request->input('field_sector'))) {
                $jsonSql = $sql->whereJsonContains('user_detail.services', $request->input('field_sector'));
                $jsonSearch = 1;
            }

            if ($jsonSearch === 1) {
                $users = $jsonSql->orderByDesc('users.id')->simplePaginate(16);
            } else {
                $users = $sql->orderByDesc('users.id')->simplePaginate(16);
            }

            $services = DB::table('service_set_corporate')->orderBy('services', 'asc')->get();
            $countries = DB::table('collection_countries')->get();

            return view('front.serviceList', ['users' => $users, 'services' => $services, 'countries' => $countries, 'placeholderImage' => self::PLACEHOLDE_IMAGE_NAME]);
        }
    }
}
