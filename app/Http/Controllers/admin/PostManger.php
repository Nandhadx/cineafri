<?php

namespace App\Http\Controllers\admin;

use App\Helpers\Helper;
use App\Http\Controllers\Controller;
use App\Models\Post\CastingAudition;
use App\Models\Post\Community;
use App\Models\Post\FilmTvJobs;
use App\Models\Post\Notice;
use App\Models\Post\Video;
use Illuminate\Http\Request;

class PostManger extends Controller
{
    public function filmTvJobList(Request $request)
    {
        if ($request->isMethod('post')) {
            $Jobs = [];
            $total = FilmTvJobs::count();

            $offset = 0; // default offset
            $limit = 10; // default limit
            $order = 'desc'; //default order

            if ($request['start']) {
                $offset = $request['start'];
            }
            if ($request['length']) {
                $limit = $request['length'];
            }

            foreach ($request['order'] as $req) {
                // Change order
                if ($req['dir']) {
                    $order = $req['dir'];
                }

                // Switching fields
                switch ($req['column']) {
                    case 0:
                        $col = 'id';
                        break;
                    case 1:
                        $col = 'title';
                        break;
                    default:
                        $col = 'id';
                        break;
                }
            }

            $searchValue = $request['search.value'];

            if ($searchValue) {
                $jobs = FilmTvJobs::where('title', 'like', '%'.$searchValue.'%')
                ->orderBy($col, $order)->offset($offset)->limit($limit)->get();
            } else {
                $jobs = FilmTvJobs::orderBy($col, $order)->offset($offset)->limit($limit)->get();
            }

            foreach ($jobs as $index => $job) {
                if ($job->is_inactive == 1) {
                    $status = '<a href="javascript:void(0)" onclick="blockJob('.$job->id.')"><span class="badge bg-gradient-danger">Inactive</span>';
                } else {
                    $status = '<a href="javascript:void(0)" onclick="blockJob('.$job->id.')"><span class="badge bg-gradient-success">Active</span>';
                }

                if ($job->user->is_admin == 0) {
                    $userURL = route('login', ['id' => urlencode(base64_encode($job->user_id))]);
                    $target = '_blank';
                } else {
                    $userURL = 'javascript:void(0)';
                    $target = '_self';
                }

                $Jobs[$index] = [
                    '<p class="text-sm font-weight-bold mb-0">'.$job->id.'</p>',
                    '<h6 class="mb-0 text-sm"><a href="'.route('jobs.job', ['slug' => $job->slug]).'" target="_blank">'.$job->title.'</a></h6>',
                    '<p class="text-xs font-weight-bold"><a href="'.$userURL.'" class="text-primary" target="'.$target.'">'.$job->user->username.'</a></p>',
                    '<p class="text-xs font-weight-bold">'.$job->location.', '.Helper::country($job->country).'</p>',
                    '<p class="text-sm font-weight-bold mb-0">'.date('j M, Y', strtotime($job->start_date)).'</p>',
                    '<p class="text-sm font-weight-bold mb-0">'.$status.'</p>',
                    '<div class="dropdown">
                        <button class="btn btn-link text-secondary mx-auto mb-0 dropdown-toggle" id="drop-btn'.$index.'" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-ellipsis-v text-xs" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="drop-btn'.$index.'">
                            <li><a class="dropdown-item" href="'.route('edit.job', ['slug' => $job->slug]).'" target="_blank">Edit</a></li>
                            <li><a class="dropdown-item" href="'.route('jobs.job', ['slug' => $job->slug]).'" target="_blank">View</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="delJob('.$job->id.')">Delete</a></li>
                        </ul>
                    </div>',
                ];
            }

            return [
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => (! empty($Jobs)) ? $Jobs : [],
            ];
        }

        if ($request->isMethod('get')) {
            return view('admin.posts.filmtv.list', ['pageName' => 'Film & TV Jobs']);
        }
    }

    public function delFilmTvJob(Request $request)
    {
        if ($request->isMethod('post')) {
            $delete = FilmTvJobs::destroy($request['key']);
            if ($delete == true) {
                return back()->withSuccess('The job has been successfully deleted!');
            } else {
                return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
            }
        }
    }

    public function toggleJobStatus(Request $request)
    {
        if ($request->isMethod('post')) {
            $status = FilmTvJobs::find($request['key']);
            if ($status->is_inactive == 1) {
                $status->is_inactive = 0;
            } else {
                $status->is_inactive = 1;
            }
            $save = $status->save();
            if ($save == true) {
                return back()->withSuccess('The job\'s status has been successfully changed!');
            } else {
                return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
            }
        }
    }

    public function auditionList(Request $request)
    {
        if ($request->isMethod('post')) {
            $Auditions = [];
            $total = CastingAudition::count();

            $offset = 0; // default offset
            $limit = 10; // default limit
            $order = 'desc'; //default order

            if ($request['start']) {
                $offset = $request['start'];
            }
            if ($request['length']) {
                $limit = $request['length'];
            }

            foreach ($request['order'] as $req) {
                // Change order
                if ($req['dir']) {
                    $order = $req['dir'];
                }

                // Switching fields
                switch ($req['column']) {
                    case 0:
                        $col = 'id';
                        break;
                    case 1:
                        $col = 'title';
                        break;
                    default:
                        $col = 'id';
                        break;
                }
            }

            $searchValue = $request['search.value'];

            if ($searchValue) {
                $auditions = CastingAudition::where('title', 'like', '%'.$searchValue.'%')
                ->orderBy($col, $order)->offset($offset)->limit($limit)->get();
            } else {
                $auditions = CastingAudition::orderBy($col, $order)->offset($offset)->limit($limit)->get();
            }

            foreach ($auditions as $index => $audition) {
                if ($audition->is_inactive == 1) {
                    $status = '<a href="javascript:void(0)" onclick="blockAudition('.$audition->id.')"><span class="badge bg-gradient-danger">Inactive</span>';
                } else {
                    $status = '<a href="javascript:void(0)" onclick="blockAudition('.$audition->id.')"><span class="badge bg-gradient-success">Active</span>';
                }

                if ($audition->user->is_admin == 0) {
                    $userURL = route('login', ['id' => urlencode(base64_encode($audition->user_id))]);
                    $target = '_blank';
                } else {
                    $userURL = 'javascript:void(0)';
                    $target = '_self';
                }

                $Auditions[$index] = [
                    '<p class="text-sm font-weight-bold mb-0">'.$audition->id.'</p>',
                    '<h6 class="mb-0 text-sm"><a href="'.route('auditions.audition', ['slug' => $audition->slug]).'" target="_blank">'.$audition->title.'</a></h6>',
                    '<p class="text-xs font-weight-bold"><a href="'.$userURL.'" class="text-primary" target="'.$target.'">'.$audition->user->username.'</a></p>',
                    '<p class="text-xs font-weight-bold">'.Helper::country($audition->country).'</p>',
                    '<p class="text-sm font-weight-bold mb-0">'.date('j M, Y', strtotime($audition->date)).'</p>',
                    '<p class="text-sm font-weight-bold mb-0">'.$status.'</p>',
                    '<div class="dropdown">
                        <button class="btn btn-link text-secondary mx-auto mb-0 dropdown-toggle" id="drop-btn'.$index.'" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-ellipsis-v text-xs" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="drop-btn'.$index.'">
                            <li><a class="dropdown-item" href="'.route('edit.audition', ['slug' => $audition->slug]).'" target="_blank">Edit</a></li>
                            <li><a class="dropdown-item" href="'.route('auditions.audition', ['slug' => $audition->slug]).'" target="_blank">View</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="delAudition('.$audition->id.')">Delete</a></li>
                        </ul>
                    </div>',
                ];
            }

            return [
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => (! empty($Auditions)) ? $Auditions : [],
            ];
        }

        if ($request->isMethod('get')) {
            return view('admin.posts.castingAudition.list', ['pageName' => 'Casting Calls & Auditions']);
        }
    }

    public function delAudition(Request $request)
    {
        if ($request->isMethod('post')) {
            $delete = CastingAudition::destroy($request['key']);
            if ($delete == true) {
                return back()->withSuccess('The job has been successfully deleted!');
            } else {
                return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
            }
        }
    }

    public function toggleAuditionStatus(Request $request)
    {
        $status = CastingAudition::find($request['key']);
        if ($status->is_inactive == 1) {
            $status->is_inactive = 0;
        } else {
            $status->is_inactive = 1;
        }
        $save = $status->save();
        if ($save == true) {
            return back()->withSuccess('The casting call/audition\'s status has been successfully changed!');
        } else {
            return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
        }
    }

    public function noticeList(Request $request)
    {
        if ($request->isMethod('post')) {
            $Notices = [];
            $total = Notice::count();

            $offset = 0; // default offset
            $limit = 10; // default limit
            $order = 'desc'; //default order

            if ($request['start']) {
                $offset = $request['start'];
            }
            if ($request['length']) {
                $limit = $request['length'];
            }

            foreach ($request['order'] as $req) {
                // Change order
                if ($req['dir']) {
                    $order = $req['dir'];
                }

                // Switching fields
                switch ($req['column']) {
                    case 0:
                        $col = 'id';
                        break;
                    case 1:
                        $col = 'title';
                        break;
                    default:
                        $col = 'id';
                        break;
                }
            }

            $searchValue = $request['search.value'];

            if ($searchValue) {
                $notices = Notice::where('topic', 'like', '%'.$searchValue.'%')
                ->orderBy($col, $order)->offset($offset)->limit($limit)->get();
            } else {
                $notices = Notice::orderBy($col, $order)->offset($offset)->limit($limit)->get();
            }

            foreach ($notices as $index => $notice) {
                if ($notice->is_inactive == 1) {
                    $status = '<a href="javascript:void(0)" onclick="blockNotice('.$notice->id.')"><span class="badge bg-gradient-danger">Inactive</span>';
                } else {
                    $status = '<a href="javascript:void(0)" onclick="blockNotice('.$notice->id.')"><span class="badge bg-gradient-success">Active</span>';
                }

                if ($notice->user->is_admin == 0) {
                    $userURL = route('login', ['id' => urlencode(base64_encode($notice->user_id))]);
                    $target = '_blank';
                } else {
                    $userURL = 'javascript:void(0)';
                    $target = '_self';
                }

                $Notices[$index] = [
                    '<p class="text-sm font-weight-bold mb-0">'.$notice->id.'</p>',
                    '<h6 class="mb-0 text-sm"><a href="'.route('notice.notice', ['slug' => $notice->slug]).'" target="_blank">'.$notice->topic.'</a></h6>',
                    '<p class="text-xs font-weight-bold"><a href="'.$userURL.'" class="text-primary" target="'.$target.'">'.$notice->user->username.'</a></p>',
                    '<p class="text-xs font-weight-bold">'.Helper::noticeCategory($notice->category).'</p>',
                    '<p class="text-xs font-weight-bold">'.Helper::country($notice->country).'</p>',
                    '<p class="text-sm font-weight-bold mb-0">'.date('j M, Y', strtotime($notice->created_at)).'</p>',
                    '<p class="text-sm font-weight-bold mb-0">'.$status.'</p>',
                    '<div class="dropdown">
                        <button class="btn btn-link text-secondary mx-auto mb-0 dropdown-toggle" id="drop-btn'.$index.'" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-ellipsis-v text-xs" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="drop-btn'.$index.'">
                            <li><a class="dropdown-item" href="'.route('edit.notice', ['slug' => $notice->slug]).'" target="_blank">Edit</a></li>
                            <li><a class="dropdown-item" href="'.route('notice.notice', ['slug' => $notice->slug]).'" target="_blank">View</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="delNotice('.$notice->id.')">Delete</a></li>
                        </ul>
                    </div>',
                ];
            }

            return [
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => (! empty($Notices)) ? $Notices : [],
            ];
        }

        if ($request->isMethod('get')) {
            return view('admin.posts.notice.list', ['pageName' => 'Notices']);
        }
    }

    public function delNotice(Request $request)
    {
        if ($request->isMethod('post')) {
            $delete = Notice::destroy($request['key']);
            if ($delete == true) {
                return back()->withSuccess('The notice has been successfully deleted!');
            } else {
                return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
            }
        }
    }

    public function toggleNoticeStatus(Request $request)
    {
        $status = Notice::find($request['key']);
        if ($status->is_inactive == 1) {
            $status->is_inactive = 0;
        } else {
            $status->is_inactive = 1;
        }
        $save = $status->save();
        if ($save == true) {
            return back()->withSuccess('The notice\'s status has been successfully changed!');
        } else {
            return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
        }
    }

    public function videoList(Request $request)
    {
        if ($request->isMethod('post')) {
            $Videos = [];
            $total = Video::count();

            $offset = 0; // default offset
            $limit = 10; // default limit
            $order = 'desc'; //default order

            if ($request['start']) {
                $offset = $request['start'];
            }
            if ($request['length']) {
                $limit = $request['length'];
            }

            foreach ($request['order'] as $req) {
                // Change order
                if ($req['dir']) {
                    $order = $req['dir'];
                }

                // Switching fields
                switch ($req['column']) {
                    case 0:
                        $col = 'id';
                        break;
                    case 1:
                        $col = 'title';
                        break;
                    default:
                        $col = 'id';
                        break;
                }
            }

            $searchValue = $request['search.value'];

            if ($searchValue) {
                $videos = Video::where('title', 'like', '%'.$searchValue.'%')
                ->orderBy($col, $order)->offset($offset)->limit($limit)->get();
            } else {
                $videos = Video::orderBy($col, $order)->offset($offset)->limit($limit)->get();
            }

            foreach ($videos as $index => $video) {
                if ($video->is_inactive == 1) {
                    $status = '<a href="javascript:void(0)" onclick="blockVideo('.$video->id.')"><span class="badge bg-gradient-danger">Inactive</span>';
                } else {
                    $status = '<a href="javascript:void(0)" onclick="blockVideo('.$video->id.')"><span class="badge bg-gradient-success">Active</span>';
                }

                if ($video->user->is_admin == 0) {
                    $userURL = route('login', ['id' => urlencode(base64_encode($video->user_id))]);
                    $target = '_blank';
                } else {
                    $userURL = 'javascript:void(0)';
                    $target = '_self';
                }

                $Videos[$index] = [
                    '<p class="text-sm font-weight-bold mb-0">'.$video->id.'</p>',
                    '<h6 class="mb-0 text-sm"><a href="'.route('video.video', ['slug' => $video->slug]).'" target="_blank">'.$video->title.'</a></h6>',
                    '<p class="text-xs font-weight-bold">'.Helper::videoType($video->type).'</p>',
                    '<p class="text-xs font-weight-bold"><a href="'.$userURL.'" class="text-primary" target="'.$target.'">'.$video->user->username.'</a></p>',
                    '<p class="text-sm font-weight-bold mb-0">'.$status.'</p>',
                    '<p class="text-sm font-weight-bold mb-0">'.date('j M, Y', strtotime($video->created_at)).'</p>',
                    '<div class="dropdown">
                        <button class="btn btn-link text-secondary mx-auto mb-0 dropdown-toggle" id="drop-btn'.$index.'" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-ellipsis-v text-xs" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="drop-btn'.$index.'">
                            <li><a class="dropdown-item" href="'.route('edit.video', ['slug' => $video->slug]).'" target="_blank">Edit</a></li>
                            <li><a class="dropdown-item" href="'.route('video.video', ['slug' => $video->slug]).'" target="_blank">View</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="delVideo('.$video->id.')">Delete</a></li>
                        </ul>
                    </div>',
                ];
            }

            return [
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => (! empty($Videos)) ? $Videos : [],
            ];
        }

        if ($request->isMethod('get')) {
            return view('admin.posts.video.list', ['pageName' => 'Videos']);
        }
    }

    public function delVideo(Request $request)
    {
        if ($request->isMethod('post')) {
            $delete = Video::destroy($request['key']);
            if ($delete == true) {
                return back()->withSuccess('The video has been successfully deleted!');
            } else {
                return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
            }
        }
    }

    public function toggleVideoStatus(Request $request)
    {
        $status = Video::find($request['key']);
        if ($status->is_inactive == 1) {
            $status->is_inactive = 0;
        } else {
            $status->is_inactive = 1;
        }
        $save = $status->save();
        if ($save == true) {
            return back()->withSuccess('The video\'s status has been successfully changed!');
        } else {
            return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
        }
    }

    public function comPost(Request $request)
    {
        if ($request->isMethod('post')) {
            $Posts = [];
            $total = Community::count();

            $offset = 0; // default offset
            $limit = 10; // default limit
            $order = 'desc'; //default order

            if ($request['start']) {
                $offset = $request['start'];
            }
            if ($request['length']) {
                $limit = $request['length'];
            }

            foreach ($request['order'] as $req) {
                // Change order
                if ($req['dir']) {
                    $order = $req['dir'];
                }

                // Switching fields
                switch ($req['column']) {
                    case 0:
                        $col = 'id';
                        break;
                    case 1:
                        $col = 'title';
                        break;
                    default:
                        $col = 'id';
                        break;
                }
            }

            $searchValue = $request['search.value'];

            if ($searchValue) {
                $posts = Community::where('topic', 'like', '%'.$searchValue.'%')
                ->orderBy($col, $order)->offset($offset)->limit($limit)->get();
            } else {
                $posts = Community::orderBy($col, $order)->offset($offset)->limit($limit)->get();
            }

            foreach ($posts as $index => $post) {
                if ($post->is_inactive == 1) {
                    $status = '<a href="javascript:void(0)" onclick="blockPost('.$post->id.')"><span class="badge bg-gradient-danger">Inactive</span>';
                } else {
                    $status = '<a href="javascript:void(0)" onclick="blockPost('.$post->id.')"><span class="badge bg-gradient-success">Active</span>';
                }

                if ($post->category == 1) {
                    $route = route('com.lounge.post', ['slug' => $post->slug]);
                } else {
                    $route = route('com.discourse.post', ['slug' => $post->slug]);
                }

                if ($post->user->is_admin == 0) {
                    $userURL = route('login', ['id' => urlencode(base64_encode($post->user_id))]);
                    $target = '_blank';
                } else {
                    $userURL = 'javascript:void(0)';
                    $target = '_self';
                }

                $Posts[$index] = [
                    '<p class="text-sm font-weight-bold mb-0">'.$post->id.'</p>',
                    '<h6 class="mb-0 text-sm"><a href="'.route('video.video', ['slug' => $post->slug]).'" target="_blank">'.$post->topic.'</a></h6>',
                    '<p class="text-xs font-weight-bold">'.Helper::communityCategory($post->category).'</p>',
                    '<p class="text-xs font-weight-bold"><a href="'.$userURL.'" class="text-primary" target="'.$target.'">'.$post->user->username.'</a></p>',
                    '<p class="text-sm font-weight-bold mb-0">'.$status.'</p>',
                    '<p class="text-sm font-weight-bold mb-0">'.date('j M, Y', strtotime($post->created_at)).'</p>',
                    '<div class="dropdown">
                        <button class="btn btn-link text-secondary mx-auto mb-0 dropdown-toggle" id="drop-btn'.$index.'" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-ellipsis-v text-xs" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="drop-btn'.$index.'">
                            <li><a class="dropdown-item" href="'.route('edit.post', ['slug' => $post->slug]).'" target="_blank">Edit</a></li>
                            <li><a class="dropdown-item" href="'.$route.'" target="_blank">View</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="delPost('.$post->id.')">Delete</a></li>
                        </ul>
                    </div>',
                ];
            }

            return [
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => (! empty($Posts)) ? $Posts : [],
            ];
        }

        if ($request->isMethod('get')) {
            return view('admin.posts.community.list', ['pageName' => 'Community Posts']);
        }
    }

    public function togglePostComStatus(Request $request)
    {
        if ($request->isMethod('post')) {
            $status = Community::find($request['key']);
            if ($status->is_inactive == 1) {
                $status->is_inactive = 0;
            } else {
                $status->is_inactive = 1;
            }
            $save = $status->save();
            if ($save == true) {
                return back()->withSuccess('The post\'s status has been successfully changed!');
            } else {
                return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
            }
        }
    }

    public function delComPost(Request $request)
    {
        if ($request->isMethod('post')) {
            $delete = Community::destroy($request['key']);
            if ($delete == true) {
                return back()->withSuccess('The post has been successfully deleted!');
            } else {
                return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
            }
        }
    }
}
