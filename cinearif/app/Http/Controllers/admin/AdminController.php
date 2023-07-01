<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Post\CastingAudition;
use App\Models\Post\Community;
use App\Models\Post\FilmTvJobs;
use App\Models\Post\Notice;
use App\Models\Post\Video;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required',
            ]);

            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return $this->sendApiError('Validation Error.', $validator->errors(), 400);
                } else {
                    return back()->withErrors($validator)->withInput($request->all());
                }
            } else {
                $remember = (! empty($request->input(''))) ? true : false;
                if (Auth::attempt(['email' => $request->input('email'), 'password' => $request->input('password')], $remember)) {
                    if ($request->expectsJson()) {
                        $success['axs_token'] = Auth::user()->createToken(config('app.name'))->accessToken;

                        return $this->sendApiResponse($success, 'You have successfully Logged In.');
                    } else {
                        $request->session()->regenerate();

                        return redirect()->route('admin.dashboard');
                    }
                } else {
                    if ($request->expectsJson()) {
                        return $this->sendApiError('Unauthorised.', ['error' => 'The provided credentials do not match our records.'], 401);
                    } else {
                        return back()->withErrors(['login' => 'The provided credentials do not match our records.'])->withInput($request->all());
                    }
                }
            }
        }

        if ($request->isMethod('get')) {
            if (Auth::check()) {
                return redirect()->route('admin.dashboard');
            }

            return view('admin.login');
        }
    }

    public function dashboard(Request $request)
    {
        if ($request->isMethod('get')) {
            $total_count = new \stdClass();
            $total_count->members = User::count();
            $total_count->videos = Video::count();
            $total_count->jobs = FilmTvJobs::count();
            $total_count->auditions = CastingAudition::count();
            $total_count->notices = Notice::count();
            $total_count->posts = Community::count();

            return view('admin.dashboard', ['pageName' => 'dashboard', 'total_count' => $total_count]);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    public function userList(Request $request)
    {
        if ($request->isMethod('post')) {
            $Users = [];
            $total = User::count();

            $offset = 0; // default offset
            $limit = 10; // default limit
            $order = 'desc'; //default order

            if ($request['start']) {
                $offset = $request['start'];
            }
            if ($request['length']) {
                $limit = $request['length'];
            }

            // Sorting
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
                        $col = 'username';
                        break;
                    case 2:
                        $col = 'name';
                        break;
                    case 3:
                        $col = 'email';
                        break;
                    default:
                        $col = 'id';
                        break;
                }
            }

            $searchValue = $request['search.value'];

            if ($searchValue) {
                // fitering data, based on search value
                $users = User::with('detail')->where('name', 'like', '%'.$searchValue.'%')
                ->orWhere('email', 'like', '%'.$searchValue.'%')
                ->orWhere('username', 'like', '%'.$searchValue.'%')
                ->orderBy($col, $order)->offset($offset)->limit($limit)->get();
            } else {
                // show default data
                $users = User::with('detail')->orderBy($col, $order)->offset($offset)->limit($limit)->get();
            }

            foreach ($users as $index => $user) {
                if ($user->id != Auth::user()->id) {
                    $option = '<li><a class="dropdown-item" href="'.route('admin.user.edit', ['user' => urlencode(base64_encode($user->id))]).'" target="_blank">Edit</a></li><li><a class="dropdown-item" href="javascript:void(0)" onclick="delUser('.$user->id.')">Delete</a></li>';
                    $active_status = ($user->is_inactive == 0) ? '<a href="javascript:void(0)" onclick="blockUser('.$user->id.')"><span class="badge bg-gradient-success">Active</span></a>' : '<a href="javascript:void(0)" onclick="blockUser('.$user->id.')"><span class="badge bg-gradient-danger">Inactive</span></a>';
                } else {
                    $option = null;
                    $active_status = ($user->is_inactive == 0) ? '<a href="javascript:void(0)"><span class="badge bg-gradient-success">Active</span></a>' : '<a href="javascript:void(0)"><span class="badge bg-gradient-danger">Inactive</span></a>';
                }

                $membershipType = ($user->is_company == 1) ? 'Company' : 'Individual';
                $membershipClass = ($user->is_company == 1) ? 'text-dark' : 'text-primary';

                $Users[$index] = [
                    '<p class="text-sm font-weight-bold mb-0">'.$user->id.'</p>',
                    '<h6 class="mb-0 text-sm">'.$user->username.'</h6>',
                    '<h6 class="mb-0 text-sm">'.$user->name.'</h6>',
                    '<span class="text-xs font-weight-bold">'.$user->email.'</span>',
                    '<span class="text-xs text-uppercase font-weight-bold '.$membershipClass.'">'.$membershipType.'</span>',
                    ($user->is_admin == 1) ? '<a href="javascript:void(0)"><span class="badge bg-gradient-info">Admin</span>' : '<span class="badge bg-gradient-warning">Member</span></a>',
                    $active_status,
                    '<div class="dropdown">
                        <button class="btn btn-link text-secondary mx-auto mb-0 dropdown-toggle" id="drop-btn'.$index.'" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-ellipsis-v text-xs" aria-hidden="true"></i>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="drop-btn'.$index.'">
                            <li><a class="dropdown-item" href="javascript:void(0)" onclick="userDatail(event, '.htmlentities(json_encode($user)).')">View</a></li>'.$option.'
                        </ul>
                    </div>',
                ];
            }

            // Returning data as array
            return [
                'recordsTotal' => $total,
                'recordsFiltered' => $total,
                'data' => (! empty($Users)) ? $Users : [],
            ];
        }

        if ($request->isMethod('get')) {
            return view('admin.users.list', ['pageName' => 'users']);
        }
    }

    public function addUser(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                // 'name' => 'required',
                'accountType' => 'required',
                'username' => 'required|alpha_dash|min:4|unique:users',
                'email' => 'required|unique:users',
                'password' => 'required|confirmed|min:8',
            ],
                [
                    'name.required' => 'Please enter full name.',
                    'email.required' => 'Please enter email.',
                    'password.required' => 'Please enter password.',
                ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                $data = [
                    'name' => $request['name'],
                    'username' => $request['username'],
                    'email' => $request['email'],
                    'password' => Hash::make($request['password']),
                    'is_admin' => 0,
                    'is_staff' => (! empty($request['is_staff'])) ? $request['is_staff'] : 0,
                    'is_company' => $request['accountType'],
                ];

                $insert = User::create($data);
                if ($insert == true) {
                    return redirect()->route('admin.users.list')->withSuccess('The user has been successfully added!');
                } else {
                    return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
                }
            }
        }

        if ($request->isMethod('get')) {
            return view('admin.users.add', ['pageName' => 'Add New User']);
        }
    }

    public function editUser(Request $request, $user)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                // 'name' => 'required',
                'accountType' => 'required',
                'email' => 'required|unique:users,email,'.$user,
                'username' => 'required|alpha_dash|min:4|unique:users,username,'.$user,
                'password' => ! empty($request['password']) ? 'confirmed|min:8' : '',
            ],
                [
                    'name.required' => 'Please enter full name.',
                    'email.required' => 'Please enter email.',
                    'password.required' => 'Please enter password.',
                ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                if (! empty($request['password'])) {
                    $data = [
                        'name' => $request['fullname'],
                        'username' => $request['username'],
                        'email' => $request['email'],
                        'password' => Hash::make($request['password']),
                        'is_staff' => ! empty($request['is_staff']) ? 1 : 0,
                        'is_company' => $request['accountType'],
                    ];
                } else {
                    $data = [
                        'name' => $request['name'],
                        'username' => $request['username'],
                        'email' => $request['email'],
                        'is_staff' => ! empty($request['is_staff']) ? 1 : 0,
                        'is_company' => $request['accountType'],
                    ];
                }

                $update = User::where('id', $user)->update($data);
                if ($update == true) {
                    return redirect()->route('admin.users.list')->withSuccess('The user has been successfully updated!');
                } else {
                    return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
                }
            }
        }

        if ($request->isMethod('get')) {
            $detail = User::find($user);

            return view('admin.users.edit', ['pageName' => 'Edit User', 'user' => $user, 'detail' => $detail]);
        }
    }

    public function delUser(Request $request, $id = null)
    {
        if ($request->isMethod('post')) {
            $delete = User::destroy($request['key']);
            if ($delete == true) {
                return back()->withSuccess('The user has been successfully deleted!');
            } else {
                return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
            }
        }

        if ($request->isMethod('get')) {
            if (empty($id)) {
                return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
            }
            $userId = base64_decode(urldecode($id));
            $delete = User::destroy($userId);
            if ($delete == true) {
                return redirect()->route('about')->withSuccess('The user has been successfully deleted!');
            } else {
                return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
            }
        }
    }

    public function blockUser(Request $request)
    {
        $block = User::find($request['key']);
        if ($block->is_inactive == 1) {
            $block->is_inactive = 0;
        } else {
            $block->is_inactive = 1;
        }
        $save = $block->save();
        if ($save == true) {
            return back()->withSuccess('The user\'s status has been successfully changed!');
        } else {
            return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
        }
    }
}
