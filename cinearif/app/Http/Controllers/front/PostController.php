<?php

namespace App\Http\Controllers\front;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Mail\CastingAuditionMail;
use App\Mail\FilmTvApplicationMail;
use App\Mail\NoticesMail;
use App\Models\Post\CastingAudition;
use App\Models\Post\Comment;
use App\Models\Post\Community;
use App\Models\Post\FilmTvJobs;
use App\Models\Post\Notice;
use App\Models\Post\Video;
use App\Models\User;
use Cviebrock\EloquentSluggable\Services\SlugService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class PostController extends Controller
{
    public function postTypes(Request $request)
    {
        if ($request->isMethod('get')) {
            if (Auth::check()) {
                if (Auth::user()->is_visible == 1) {
                    return view('front.post.types');
                } else {
                    return view('front.user.block-post', ['isPost' => 'true']);
                }
            } else {
                return view('front.user.no-access', ['isPost' => true]);
            }
        }
    }

    public function filmAndTv(Request $request)
    {
        $countries = DB::table('collection_countries')->get();
        $skills = DB::table('skill_set_individual')->orderBy('skills', 'asc')->get();
        if ($request->isMethod('post')) {
            $otherRule = ($request->input('lookingFor') == Helper::haveOhterSkillField()) ? 'required' : 'nullable';
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'description' => 'required',
                'synopsis' => 'required',
                'lookingFor' => 'required',
                'other' => $otherRule.'|max:30',
                'country' => 'required',
                'location' => 'required',
                'duration' => 'required',
                'startDate' => 'required',
                'feeType.*' => 'required|distinct',
                'contactName' => 'required',
                'contactEmail' => 'required|email',
                'contactTelephone' => 'required|numeric',
                'showMail' => 'required',
                'showTel' => 'required',
            ], [
                'feeType.*.required' => 'The fee type field is required.',
                'feeType.*.distinct' => 'Duplicate values are not allowed.',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                if ($request->input('submit') == 'preview') {
                    $filledData = $request->all();

                    return view('front.post.filmTv.filmTv', ['countries' => $countries, 'skills' => $skills, 'filledData' => $filledData]);
                } else {
                    $jobData = [
                        'user_id' => Auth::user()->id,
                        'title' => $request->input('title'),
                        'slug' => SlugService::createSlug(FilmTvJobs::class, 'slug', $request->input('title')),
                        'description' => $request->input('description'),
                        'synopsis' => $request->input('synopsis'),
                        'skill' => $request->input('lookingFor'),
                        'other_skill_name' => $request->input('other'),
                        'country' => $request->input('country'),
                        'location' => $request->input('location'),
                        'duration' => $request->input('duration'),
                        'start_date' => $request->input('startDate'),
                        'end_date' => $request->input('endDate'),
                        'fee_type' => json_encode($request->input('feeType')),
                        'contact_name' => $request->input('contactName'),
                        'contact_email' => $request->input('contactEmail'),
                        'contact_telephone' => $request->input('contactTelephone'),
                        'show_email' => $request->input('showMail'),
                        'show_tel' => $request->input('showTel'),
                        'director' => $request->input('director'),
                        'company' => $request->input('productionCompany'),
                    ];

                    $save = FilmTvJobs::create($jobData);

                    return redirect()->route('jobs.job', ['slug' => $jobData['slug']])->withSuccess($request->input('title').' has been created');
                }
            }
        }
        if ($request->isMethod('get')) {
            return view('front.post.filmTv.filmTv', ['countries' => $countries, 'skills' => $skills, 'filledData' => null]);
        }
    }

    public function filmAndTvJob(Request $request, $slug)
    {
        $job = FilmTvJobs::where('slug', $slug)->first();
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'subject' => 'required',
                'message' => 'required',
                'resume' => 'file|mimes:pdf,doc,docx|max:2000',
                'photo' => 'image|mimes:jpg,jpeg',
                'videoLink' => 'nullable|url',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                $mailInfo = new \stdClass();
                $mailInfo->subject = $request->input('subject');
                $mailInfo->message = $request->input('message');
                $mailInfo->resume = $request->file('resume');
                $mailInfo->photo = $request->file('photo');
                $mailInfo->videoLink = $request->input('videoLink');
                $mailInfo->slug = $slug;

                $applicant = Auth::user();
                $user = User::find($job->user_id);

                Mail::to($user->email)->send(new FilmTvApplicationMail($user, $applicant, $mailInfo));

                return back()->withSuccess('Thanks for Applying.');
            }
        }

        if ($request->isMethod('get')) {
            return view('front.post.filmTv.filmTvJob', ['job' => $job]);
        }
    }

    public function editFilmAndTv(Request $request, $slug)
    {
        $countries = DB::table('collection_countries')->get();
        $skills = DB::table('skill_set_individual')->orderBy('skills', 'asc')->get();
        $job = FilmTvJobs::where('slug', $slug)->first();
        if ($request->isMethod('post')) {
            $otherRule = ($request->input('lookingFor') == Helper::haveOhterSkillField()) ? 'required' : 'nullable';
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'description' => 'required',
                'synopsis' => 'required',
                'lookingFor' => 'required',
                'other' => $otherRule.'|max:30',
                'country' => 'required',
                'location' => 'required',
                'duration' => 'required',
                'startDate' => 'required',
                'feeType.*' => 'required|distinct',
                'contactName' => 'required',
                'contactEmail' => 'required|email',
                'contactTelephone' => 'required|numeric',
                'showMail' => 'required',
                'showTel' => 'required',
            ], [
                'feeType.*.required' => 'The fee type field is required.',
                'feeType.*.distinct' => 'Duplicate values are not allowed.',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                if ($request->input('submit') == 'preview') {
                    $filledData = $request->all();

                    return view('front.post.filmTv.filmTvEdit', ['countries' => $countries, 'skills' => $skills, 'filledData' => $filledData, 'job' => $job]);
                } else {
                    $jobData = [
                        'title' => $request->input('title'),
                        'slug' => ($request->input('title') != $job->title) ? SlugService::createSlug(FilmTvJobs::class, 'slug', $request->input('title')) : $job->slug,
                        'description' => $request->input('description'),
                        'synopsis' => $request->input('synopsis'),
                        'skill' => $request->input('lookingFor'),
                        'other_skill_name' => $request->input('other'),
                        'country' => $request->input('country'),
                        'location' => $request->input('location'),
                        'duration' => $request->input('duration'),
                        'start_date' => $request->input('startDate'),
                        'end_date' => $request->input('endDate'),
                        'fee_type' => json_encode($request->input('feeType')),
                        'contact_name' => $request->input('contactName'),
                        'contact_email' => $request->input('contactEmail'),
                        'contact_telephone' => $request->input('contactTelephone'),
                        'show_email' => $request->input('showMail'),
                        'show_tel' => $request->input('showTel'),
                        'director' => $request->input('director'),
                        'company' => $request->input('productionCompany'),
                    ];

                    $save = FilmTvJobs::where('slug', $slug)->update($jobData);

                    return redirect()->route('jobs.job', ['slug' => $jobData['slug']])->withSuccess($request->input('title').' has been saved.');
                }
            }
        }

        if ($request->isMethod('get')) {
            return view('front.post.filmTv.filmTvEdit', ['countries' => $countries, 'skills' => $skills, 'filledData' => null, 'job' => $job]);
        }
    }

    public function filmAndTvList(Request $request)
    {
        if ($request->isMethod('get')) {
            $jobFilter = [];

            if (! empty($request->input('skill'))) {
                $jobFilter['skill'] = $request->input('skill');
            }
            if (! empty($request->input('country'))) {
                $jobFilter['country'] = $request->input('country');
            }
            if (! empty($request->input('duration'))) {
                $jobFilter['duration'] = $request->input('duration');
            }

            if (! empty($jobFilter) && ! empty($request->input('fee_type'))) {
                $jobs = FilmTvJobs::where($jobFilter)->whereJsonContains('fee_type', $request->input('fee_type'))->where('is_inactive', 0)->orderByDesc('id')->simplePaginate(10);
            } elseif (! empty($request->input('fee_type')) && empty($jobFilter)) {
                $jobs = FilmTvJobs::whereJsonContains('fee_type', $request->input('fee_type'))->where('is_inactive', 0)->orderByDesc('id')->simplePaginate(10);
            } else {
                $jobs = FilmTvJobs::orderByDesc('id')->where('is_inactive', 0)->simplePaginate(10);
            }

            $countries = DB::table('collection_countries')->get();
            $skills = DB::table('skill_set_individual')->orderBy('skills', 'asc')->get();

            return view('front.post.filmTv.filmTvList', ['jobs' => $jobs, 'countries' => $countries, 'skills' => $skills]);
        }
    }

    public function audition(Request $request)
    {
        $countries = DB::table('collection_countries')->get();
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'country' => 'required',
                'city' => 'required',
                'date' => 'required',
                'contactName' => 'required',
                'emailAddress' => 'required|email',
                'telephone' => 'required',
                'director' => 'required',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                if ($request->input('submit') == 'preview') {
                    $filledData = $request->all();

                    return view('front.post.castingAuditions.audition', ['countries' => $countries, 'filledData' => $filledData]);
                } else {
                    $auditionData = [
                        'user_id' => Auth::user()->id,
                        'title' => $request->input('title'),
                        'slug' => SlugService::createSlug(CastingAudition::class, 'slug', $request->input('title')),
                        'description' => $request->input('description'),
                        'synopsis' => $request->input('synopsis'),
                        'details' => $request->input('details'),
                        'country' => $request->input('country'),
                        'city' => $request->input('city'),
                        'date' => $request->input('date'),
                        'contact_name' => $request->input('contactName'),
                        'contact_email' => $request->input('emailAddress'),
                        'contact_telephone' => $request->input('telephone'),
                        'director' => $request->input('director'),
                        'company' => $request->input('productionCompany'),
                    ];

                    $save = CastingAudition::create($auditionData);

                    return redirect()->route('auditions.audition', ['slug' => $auditionData['slug']])->withSuccess($request->input('title').' has been created.');
                }
            }
        }

        if ($request->isMethod('get')) {
            return view('front.post.castingAuditions.audition', ['countries' => $countries, 'filledData' => null]);
        }
    }

    public function viewAudition(Request $request, $slug)
    {
        $audition = CastingAudition::where('slug', $slug)->first();
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'subject' => 'required',
                'message' => 'required',
                'resume' => 'file|mimes:pdf,doc,docx|max:2000',
                'photo' => 'image|mimes:jpg,jpeg',
                'videoLink' => 'nullable|url',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                $mailInfo = new \stdClass();
                $mailInfo->subject = $request->input('subject');
                $mailInfo->message = $request->input('message');
                $mailInfo->resume = $request->file('resume');
                $mailInfo->photo = $request->file('photo');
                $mailInfo->videoLink = $request->input('videoLink');
                $mailInfo->slug = $slug;

                $applicant = Auth::user();
                $user = User::find($audition->user_id);

                Mail::to($user->email)->send(new CastingAuditionMail($user, $applicant, $mailInfo));

                return back()->withSuccess('Thanks for Applying.');
            }
        }

        if ($request->isMethod('get')) {
            return view('front.post.castingAuditions.viewAudition', ['audition' => $audition]);
        }
    }

    public function editAudition(Request $request, $slug)
    {
        $countries = DB::table('collection_countries')->get();
        $audition = CastingAudition::where('slug', $slug)->first();
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'country' => 'required',
                'city' => 'required',
                'date' => 'required',
                'contactName' => 'required',
                'emailAddress' => 'required|email',
                'telephone' => 'required',
                'director' => 'required',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                if ($request->input('submit') == 'preview') {
                    $filledData = $request->all();

                    return view('front.post.castingAuditions.editAudition', ['countries' => $countries, 'filledData' => $filledData, 'audition' => $audition]);
                } else {
                    $auditionData = [
                        'title' => $request->input('title'),
                        'slug' => ($request->input('title') != $audition->title) ? SlugService::createSlug(CastingAudition::class, 'slug', $request->input('title')) : $audition->slug,
                        'description' => $request->input('description'),
                        'synopsis' => $request->input('synopsis'),
                        'details' => $request->input('details'),
                        'country' => $request->input('country'),
                        'city' => $request->input('city'),
                        'date' => $request->input('date'),
                        'contact_name' => $request->input('contactName'),
                        'contact_email' => $request->input('emailAddress'),
                        'contact_telephone' => $request->input('telephone'),
                        'director' => $request->input('director'),
                        'company' => $request->input('productionCompany'),
                    ];

                    $save = CastingAudition::where('slug', $slug)->update($auditionData);

                    return redirect()->route('auditions.audition', ['slug' => $auditionData['slug']])->withSuccess($request->input('title').' has been saved.');
                }
            }
        }

        if ($request->isMethod('get')) {
            return view('front.post.castingAuditions.editAudition', ['countries' => $countries, 'filledData' => null, 'audition' => $audition]);
        }
    }

    public function auditionList(Request $request)
    {
        if ($request->isMethod('get')) {
            $sql = CastingAudition::orderByDesc('id');
            if (! empty($request->input('country'))) {
                $sql->where('country', $request->input('country'));
            }

            if (! empty($request->input('month'))) {
                $sql->whereMonth('date', $request->input('month'));
            }

            if (! empty($request->input('year'))) {
                $sql->whereYear('date', $request->input('year'));
            }

            $auditions = $sql->where('is_inactive', 0)->simplePaginate(10);
            $countries = DB::table('collection_countries')->get();

            return view('front.post.castingAuditions.auditionList', ['countries' => $countries, 'auditions' => $auditions]);
        }
    }

    public function postNotice(Request $request)
    {
        $countries = DB::table('collection_countries')->get();
        $noticeCategories = DB::table('collection_notice_category')->get();
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'topic' => 'required',
                'category' => 'required',
                'country' => 'required',
                'cityOrProvince' => 'required',
                'description' => 'required',
                'contactEmail' => 'required|email',
                'confirmation' => 'accepted',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                if ($request->input('submit') == 'preview') {
                    $filledData = $request->all();

                    return view('front.post.notice.noticeForm', ['countries' => $countries, 'filledData' => $filledData, 'noticeCategories' => $noticeCategories]);
                } else {
                    $noticeData = [
                        'user_id' => Auth::user()->id,
                        'topic' => $request->input('topic'),
                        'slug' => SlugService::createSlug(Notice::class, 'slug', $request->input('topic')),
                        'category' => $request->input('category'),
                        'country' => $request->input('country'),
                        'city_or_province' => $request->input('cityOrProvince'),
                        'description' => $request->input('description'),
                        'contact_email' => $request->input('contactEmail'),
                    ];

                    $save = Notice::create($noticeData);

                    return redirect()->route('notice.notice', ['slug' => $noticeData['slug']])->withSuccess($request->input('topic').' has been created.');
                }
            }
        }
        if ($request->isMethod('get')) {
            return view('front.post.notice.noticeForm', ['countries' => $countries, 'filledData' => null, 'noticeCategories' => $noticeCategories]);
        }
    }

    public function viewNotice(Request $request, $slug)
    {
        $notice = Notice::where('slug', $slug)->first();
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'subject' => 'required',
                'message' => 'required',
                'resume' => 'file|mimes:pdf,doc,docx|max:2000',
                'photo' => 'image|mimes:jpg,jpeg',
                'videoLink' => 'nullable|url',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                $mailInfo = new \stdClass();
                $mailInfo->subject = $request->input('subject');
                $mailInfo->message = $request->input('message');
                $mailInfo->resume = $request->file('resume');
                $mailInfo->photo = $request->file('photo');
                $mailInfo->videoLink = $request->input('videoLink');
                $mailInfo->slug = $slug;

                $applicant = Auth::user();
                $user = User::find($notice->user_id);

                Mail::to($user->email)->send(new NoticesMail($user, $applicant, $mailInfo));

                return back()->withSuccess('Thanks for Applying.');
            }
        }

        if ($request->isMethod('get')) {
            return view('front.post.notice.notice', ['notice' => $notice]);
        }
    }

    public function editNotice(Request $request, $slug)
    {
        $countries = DB::table('collection_countries')->get();
        $noticeCategories = DB::table('collection_notice_category')->get();
        $notice = Notice::where('slug', $slug)->first();
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'topic' => 'required',
                'category' => 'required',
                'country' => 'required',
                'cityOrProvince' => 'required',
                'description' => 'required',
                'contactEmail' => 'required|email',
                'confirmation' => 'accepted',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                if ($request->input('submit') == 'preview') {
                    $filledData = $request->all();

                    return view('front.post.notice.noticeEditForm', ['countries' => $countries, 'filledData' => $filledData, 'noticeCategories' => $noticeCategories, 'notice' => $notice]);
                } else {
                    $noticeData = [
                        'topic' => $request->input('topic'),
                        'slug' => ($request->input('topic') != $notice->topic) ? SlugService::createSlug(Notice::class, 'slug', $request->input('topic')) : $notice->slug,
                        'category' => $request->input('category'),
                        'country' => $request->input('country'),
                        'city_or_province' => $request->input('cityOrProvince'),
                        'description' => $request->input('description'),
                        'contact_email' => $request->input('contactEmail'),
                    ];

                    Notice::where('slug', $slug)->update($noticeData);

                    return redirect()->route('notice.notice', ['slug' => $noticeData['slug']])->withSuccess($request->input('topic').' has been saved.');
                }
            }
        }

        if ($request->isMethod('get')) {
            return view('front.post.notice.noticeEditForm', ['countries' => $countries, 'filledData' => null, 'noticeCategories' => $noticeCategories, 'notice' => $notice]);
        }
    }

    public function noticeList(Request $request)
    {
        if ($request->isMethod('get')) {
            $sql = Notice::orderByDesc('id');
            if (! empty($request->input('category'))) {
                $sql->where('category', $request->input('category'));
            }

            if (! empty($request->input('country'))) {
                $sql->where('country', $request->input('country'));
            }

            if (! empty($request->input('date'))) {
                $sql->where('created_at', '>=', date('Y-m-d H:i:s', strtotime($request->input('date'))));
            }

            $notices = $sql->where('is_inactive', 0)->paginate(10);
            $countries = DB::table('collection_countries')->get();
            $noticeCategories = DB::table('collection_notice_category')->get();

            return view('front.post.notice.noticeList', ['countries' => $countries, 'notices' => $notices, 'noticeCategories' => $noticeCategories]);
        }
    }

    public function videoForm(Request $request)
    {
        $videoTypes = DB::table('collection_video_types')->get();
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string',
                'typeOfFilm' => 'required',
                'description' => 'required',
                'runningTime' => 'nullable|date_format:h:i:s',
                'filmFormat' => 'string|nullable',
                'videoUrl' => [
                    'required',
                    'url',
                    'regex:/^((?:https?:)?\/\/)?((?:www|m)\.)?((?:youtube\.com|youtu.be))(\/(?:[\w\-]+\?v=|embed\/|v\/)?)([\w\-]+)(\S+)?$|(?:http|https)?:?\/?\/?(?:www\.|player\.)?vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/(?:[^\/]*)\/videos\/|video\/|)(\d+)(?:|\/\?)/',
                ],
                'writer' => 'string|nullable',
                'producer' => 'string|nullable',
                'director' => 'string|nullable',
                'company' => 'string|nullable',
                'editor' => 'string|nullable',
                'soundman' => 'string|nullable',
                'sound_post_or_design' => 'string|nullable',
                'composer' => 'string|nullable',
                'executive_producer' => 'string|nullable',
                'dop' => 'date|nullable',
                'confirmation' => 'accepted',
            ], [
                'dop.date' => 'The production date is not a valid date.',
                'runningTime.date_format' => 'Running Time is not valid. Please also check the format should be hh:mm:ss example (01:05:09)',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                if ($request->input('submit') == 'preview') {
                    $filledData = $request->all();

                    return view('front.post.video.videoForm', ['filledData' => $filledData, 'videoTypes' => $videoTypes]);
                } else {
                    $video = new Video;
                    $video->user_id = Auth::user()->id;
                    $video->title = $request->input('title');
                    $video->slug = SlugService::createSlug(Video::class, 'slug', $request->input('title'));
                    $video->type = $request->input('typeOfFilm');
                    $video->description = $request->input('description');
                    $video->running_time = $request->input('runningTime');
                    $video->film_format = $request->input('filmFormat');
                    $video->url = $request->input('videoUrl');
                    $video->writer = $request->input('writer');
                    $video->producer = $request->input('producer');
                    $video->director = $request->input('director');
                    $video->company = $request->input('company');
                    $video->editor = $request->input('editor');
                    $video->soundman = $request->input('soundman');
                    $video->sound_post_or_design = $request->input('sound_post_or_design');
                    $video->composer = $request->input('composer');
                    $video->executive_producer = $request->input('executive_producer');
                    $video->dop = $request->input('dop');
                    $video->save();

                    return redirect()->route('video.list')->withSuccess($request->input('title').' has been created.');
                }
            }
        }

        if ($request->isMethod('get')) {
            return view('front.post.video.videoForm', ['filledData' => '', 'videoTypes' => $videoTypes]);
        }
    }

    public function veiwVideo(Request $request, $slug)
    {
        if ($request->isMethod('get')) {
            $video = Video::where('slug', $slug)->first();

            return view('front.post.video.video', ['video' => $video]);
        }
    }

    public function videoList(Request $request)
    {
        if ($request->isMethod('get')) {
            $videoTypes = DB::table('collection_video_types')->get();
            $sql = Video::orderByDesc('id');
            if (! empty($request->input('type'))) {
                $sql->where('type', $request->input('type'));
            }
            $videos = $sql->where('is_inactive', 0)->paginate(12);

            return view('front.post.video.videoList', ['videos' => $videos, 'videoTypes' => $videoTypes]);
        }
    }

    public function videoEditForm(Request $request, $slug)
    {
        $videoTypes = DB::table('collection_video_types')->get();
        $video = Video::where('slug', $slug)->first();
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'title' => 'required|string',
                'typeOfFilm' => 'required',
                'description' => 'required',
                'runningTime' => 'nullable|date_format:h:i:s',
                'filmFormat' => 'string|nullable',
                'videoUrl' => [
                    'required',
                    'url',
                    'regex:/^((?:https?:)?\/\/)?((?:www|m)\.)?((?:youtube\.com|youtu.be))(\/(?:[\w\-]+\?v=|embed\/|v\/)?)([\w\-]+)(\S+)?$|(?:http|https)?:?\/?\/?(?:www\.|player\.)?vimeo\.com\/(?:channels\/(?:\w+\/)?|groups\/(?:[^\/]*)\/videos\/|video\/|)(\d+)(?:|\/\?)/',
                ],
                'writer' => 'string|nullable',
                'producer' => 'string|nullable',
                'director' => 'string|nullable',
                'company' => 'string|nullable',
                'editor' => 'string|nullable',
                'soundman' => 'string|nullable',
                'sound_post_or_design' => 'string|nullable',
                'composer' => 'string|nullable',
                'executive_producer' => 'string|nullable',
                'dop' => 'date|nullable',
                'confirmation' => 'accepted',
            ], [
                'dop.date' => 'The production date is not a valid date.',
                'runningTime.date_format' => 'Running Time is not valid. Please also check the format should be hh:mm:ss example (01:05:09)',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                if ($request->input('submit') == 'preview') {
                    $filledData = $request->all();

                    return view('front.post.video.videoEditForm', ['filledData' => $filledData, 'videoTypes' => $videoTypes, 'video' => $video]);
                } else {
                    $videoData = [
                        'title' => $request->input('title'),
                        'slug' => ($request->input('title') != $video->title) ? SlugService::createSlug(Video::class, 'slug', $request->input('title')) : $video->slug,
                        'type' => $request->input('typeOfFilm'),
                        'description' => $request->input('description'),
                        'running_time' => $request->input('runningTime'),
                        'film_format' => $request->input('filmFormat'),
                        'url' => $request->input('videoUrl'),
                        'writer' => $request->input('writer'),
                        'producer' => $request->input('producer'),
                        'director' => $request->input('director'),
                        'company' => $request->input('company'),
                        'editor' => $request->input('editor'),
                        'soundman' => $request->input('soundman'),
                        'sound_post_or_design' => $request->input('sound_post_or_design'),
                        'composer' => $request->input('composer'),
                        'executive_producer' => $request->input('executive_producer'),
                        'dop' => $request->input('dop'),
                    ];

                    Video::where('slug', $slug)->update($videoData);

                    return redirect()->route('video.list')->withSuccess($request->input('title').' has been saved.');
                }
            }
        }

        if ($request->isMethod('get')) {
            return view('front.post.video.videoEditForm', ['filledData' => '', 'videoTypes' => $videoTypes, 'video' => $video]);
        }
    }

    public function communityForm(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'topic' => 'required',
                'subCategory' => 'required',
                'description' => 'required',
                'confirmation' => 'accepted',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                if ($request->input('submit') == 'preview') {
                    $filledData = $request->all();

                    return view('front.post.community.commuForm', ['filledData' => $filledData]);
                } else {
                    $com = new Community;
                    $com->user_id = Auth::user()->id;
                    $com->topic = $request->input('topic');
                    $com->slug = SlugService::createSlug(Community::class, 'slug', $request->input('topic'));
                    $com->category = $request->input('subCategory');
                    $com->description = $request->input('description');
                    $com->save();

                    if ($request->input('subCategory') == 1) {
                        return redirect()->route('com.lounge.post', ['slug' => $com->slug])->withSuccess($request->input('topic').' has been created.');
                    } else {
                        return redirect()->route('com.discourse.post', ['slug' => $com->slug])->withSuccess($request->input('topic').' has been created.');
                    }
                }
            }
        }

        if ($request->isMethod('get')) {
            return view('front.post.community.commuForm', ['filledData' => null]);
        }
    }

    public function communityEditForm(Request $request, $slug)
    {
        $post = Community::where('slug', $slug)->first();
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'topic' => 'required',
                'subCategory' => 'required',
                'description' => 'required',
                'confirmation' => 'accepted',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                if ($request->input('submit') == 'preview') {
                    $filledData = $request->all();

                    return view('front.post.community.commuEditForm', ['filledData' => $filledData, 'post' => $post]);
                } else {
                    $postData = [
                        'topic' => $request->input('topic'),
                        'slug' => ($request->input('topic') != $post->topic) ? SlugService::createSlug(Community::class, 'slug', $request->input('topic')) : $post->slug,
                        'category' => $request->input('subCategory'),
                        'description' => $request->input('description'),
                    ];
                    Community::where('slug', $slug)->update($postData);

                    if ($request->input('subCategory') == 1) {
                        return redirect()->route('com.lounge.post', ['slug' => $postData['slug']])->withSuccess($request->input('topic').' has been saved.');
                    } else {
                        return redirect()->route('com.discourse.post', ['slug' => $postData['slug']])->withSuccess($request->input('topic').' has been saved.');
                    }
                }
            }
        }

        if ($request->isMethod('get')) {
            return view('front.post.community.commuEditForm', ['filledData' => null, 'post' => $post]);
        }
    }

    public function comOne(Request $request, $slug)
    {
        if ($request->isMethod('get')) {
            $post = Community::where(['slug' => $slug, 'category' => 1])->first();
            $comments = $post->comment()->simplePaginate(5);
            if (Auth::check()) {
                return view('front.post.community.lounge.post', ['post' => $post, 'comments' => $comments]);
            } else {
                return view('front.user.no-access');
            }
        }
    }

    public function comtwo(Request $request, $slug)
    {
        if ($request->isMethod('get')) {
            $post = Community::where(['slug' => $slug, 'category' => 2])->first();
            $comments = $post->comment()->simplePaginate(5);
            if (Auth::check()) {
                return view('front.post.community.discourse.post', ['post' => $post, 'comments' => $comments]);
            } else {
                return view('front.user.no-access');
            }
        }
    }

    public function comOneList(Request $request)
    {
        if ($request->isMethod('get')) {
            $posts = Community::where('category', 1)->where('is_inactive', 0)->orderByDesc('id')->simplePaginate(10);

            return view('front.post.community.lounge.list', ['posts' => $posts]);
        }
    }

    public function comtwoList(Request $request)
    {
        if ($request->isMethod('get')) {
            $posts = Community::where('category', 2)->where('is_inactive', 0)->orderByDesc('id')->simplePaginate(10);

            return view('front.post.community.discourse.list', ['posts' => $posts]);
        }
    }

    public function storeComment(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'comment' => 'required',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                $comment = new Comment;
                $comment->comment = $request->input('comment');
                $comment->user()->associate($request->user());

                $com = Community::find($request->input('post_id'));
                $com->comment()->save($comment);

                return back()->withSuccess('Your comment has been posted.');
            }
        }
    }

    public function storeReplies(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'reply' => 'required',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                $reply = new Comment;
                $reply->comment = $request->input('reply');
                $reply->user()->associate($request->user());
                $reply->parent_id = $request->input('comment_id');

                $com = Community::find($request->input('post_id'));
                $com->comment()->save($reply);

                return back()->withSuccess('Your reply has been posted.');
            }
        }
    }

    public function userPostList(Request $request)
    {
        if ($request->isMethod('get')) {
            $filmArray = [];
            $callArray = [];
            $noticeArray = [];
            $videoArray = [];

            $films = Auth::user()->jobs()->orderByDesc('id')->get();
            $calls = Auth::user()->auditions()->orderByDesc('id')->get();
            $notices = Auth::user()->notices()->orderByDesc('id')->get();
            $videos = Auth::user()->videos()->orderByDesc('id')->get();

            foreach ($films as $key => $film) {
                $filmArray[$key]['type'] = 'Film & TV Jobs';
                $filmArray[$key]['title'] = $film->title;
                $filmArray[$key]['created_at'] = date('d M, Y', strtotime($film->created_at));
                $filmArray[$key]['url'] = route('jobs.job', ['slug' => $film->slug]);
            }

            foreach ($calls as $key => $call) {
                $callArray[$key]['type'] = 'Casting Calls & Auditions';
                $callArray[$key]['title'] = $call->title;
                $callArray[$key]['created_at'] = date('d M, Y', strtotime($call->created_at));
                $callArray[$key]['url'] = route('auditions.audition', ['slug' => $call->slug]);
            }

            foreach ($notices as $key => $notice) {
                $noticeArray[$key]['type'] = 'Notices';
                $noticeArray[$key]['title'] = $notice->topic;
                $noticeArray[$key]['created_at'] = date('d M, Y', strtotime($notice->created_at));
                $noticeArray[$key]['url'] = route('notice.notice', ['slug' => $notice->slug]);
            }

            foreach ($videos as $key => $video) {
                $videoArray[$key]['type'] = 'Videos';
                $videoArray[$key]['title'] = $video->title;
                $videoArray[$key]['created_at'] = date('d M, Y', strtotime($video->created_at));
                $videoArray[$key]['url'] = route('video.video', ['slug' => $video->slug]);
            }

            $mixed = array_merge($filmArray, $callArray, $noticeArray, $videoArray);
            usort($mixed, [$this, 'compareArrayDates']);

            $comments = Comment::where('user_id', Auth::user()->id)->orderByDesc('id')->get();

            $community = Auth::user()->posts()->orderByDesc('id')->get();

            return view('front.post.postList', ['community' => $community, 'posts' => $mixed, 'comments' => $comments]);
        }
    }

    private function compareArrayDates($a, $b)
    {
        $t1 = strtotime($a['created_at']);
        $t2 = strtotime($b['created_at']);

        return $t2 - $t1;
    }
}
