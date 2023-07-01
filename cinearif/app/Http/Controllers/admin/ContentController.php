<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Content;
use App\Models\Footer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ContentController extends Controller
{
    public function aboutPage(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'body' => 'required',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                $save = Content::updateOrCreate([
                    'page_name' => 'about',
                ],
                    [
                        'page_name' => 'about',
                        'page_title' => $request->input('title'),
                        'meta_description' => $request->input('metaDescription'),
                        'keywords' => $request->input('keywords'),
                        'body_intro' => $request->input('intro'),
                        'body_main' => $request->input('body'),
                    ]);

                return back()->withSuccess('Changes have been saved.');
            }
        }

        if ($request->isMethod('get')) {
            $content = Content::where('page_name', 'about')->first();

            return view('admin.content.about', ['pageName' => 'Manage Content', 'content' => $content]);
        }
    }

    public function termsPage(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'title' => 'required',
                'body' => 'required',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                $save = Content::updateOrCreate([
                    'page_name' => 'terms',
                ],
                    [
                        'page_name' => 'terms',
                        'page_title' => $request->input('title'),
                        'meta_description' => $request->input('metaDescription'),
                        'keywords' => $request->input('keywords'),
                        'body_main' => $request->input('body'),
                    ]);

                return back()->withSuccess('Changes have been saved.');
            }
        }

        if ($request->isMethod('get')) {
            $content = Content::where('page_name', 'terms')->first();

            return view('admin.content.terms', ['pageName' => 'Manage Content', 'content' => $content]);
        }
    }

    public function eligibilityPage(Request $request, $target = '')
    {
        if ($request->isMethod('post')) {
            $Eligibility = [
                'individual' => [],
                'company' => [],
            ];

            $offset = 0; // default offset
            $limit = 10; // default limit
            $order = 'desc'; //default order

            if ($target === 'ind') {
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
                            $col = 'skills';
                            break;
                        default:
                            $col = 'id';
                            break;
                    }
                }

                $searchValue = $request['search.value'];

                if ($searchValue) {
                    $skills = DB::table('skill_set_individual')
                    ->where('skills', 'like', '%'.$searchValue.'%')
                    ->orderBy($col, $order)->offset($offset)->limit($limit)->get();
                } else {
                    $skills = DB::table('skill_set_individual')->orderBy($col, $order)->offset($offset)->limit($limit)->get();
                }

                $total = DB::table('skill_set_individual')->count();

                foreach ($skills as $index => $skill) {
                    $Eligibility['individual'][$index] = [
                        '<p class="text-sm font-weight-bold mb-0">'.$skill->id.'</p>',
                        '<h6 class="mb-0 text-sm">'.$skill->skills.'</h6>',
                        '<div class="dropdown">
                            <button class="btn btn-link text-secondary mx-auto mb-0 dropdown-toggle" id="drop-btn'.$index.'" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-ellipsis-v text-xs" aria-hidden="true"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="drop-btn'.$index.'">
                                <li><a class="dropdown-item" href="javascript:void(0)" onclick="editItem(\'ind\', '.$skill->id.', \''.$skill->skills.'\')">Edit</a></li>
                                <li><a class="dropdown-item" href="javascript:void(0)" onclick="deleteItem(\'ind\', '.$skill->id.')">Delete</a></li>
                            </ul>
                        </div>',
                    ];
                }

                return [
                    'recordsTotal' => $total,
                    'recordsFiltered' => $total,
                    'data' => (! empty($Eligibility['individual'])) ? $Eligibility['individual'] : [],
                ];
            } elseif ($target === 'com') {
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
                            $col = 'services';
                            break;
                        default:
                            $col = 'id';
                            break;
                    }
                }

                $searchValue = $request['search.value'];

                if ($searchValue) {
                    $services = DB::table('service_set_corporate')
                    ->where('services', 'like', '%'.$searchValue.'%')
                    ->orderBy($col, $order)->offset($offset)->limit($limit)->get();
                } else {
                    $services = DB::table('service_set_corporate')->orderBy($col, $order)->offset($offset)->limit($limit)->get();
                }

                $total = DB::table('service_set_corporate')->count();

                foreach ($services as $index => $service) {
                    $Eligibility['company'][$index] = [
                        '<p class="text-sm font-weight-bold mb-0">'.$service->id.'</p>',
                        '<h6 class="mb-0 text-sm">'.$service->services.'</h6>',
                        '<div class="dropdown">
                            <button class="btn btn-link text-secondary mx-auto mb-0 dropdown-toggle" id="drop-btn'.$index.'" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fa fa-ellipsis-v text-xs" aria-hidden="true"></i>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="drop-btn'.$index.'">
                                <li><a class="dropdown-item" href="javascript:void(0)" onclick="editItem(\'com\', '.$service->id.', \''.$service->services.'\')">Edit</a></li>
                                <li><a class="dropdown-item" href="javascript:void(0)" onclick="deleteItem(\'com\', '.$service->id.')">Delete</a></li>
                            </ul>
                        </div>',
                    ];
                }

                return [
                    'recordsTotal' => $total,
                    'recordsFiltered' => $total,
                    'data' => (! empty($Eligibility['company'])) ? $Eligibility['company'] : [],
                ];
            } else {
                return [
                    'recordsTotal' => 0,
                    'recordsFiltered' => 0,
                    'data' => [],
                ];
            }
        }

        if ($request->isMethod('get')) {
            return view('admin.content.eligibility', ['pageName' => 'Manage Content']);
        }
    }

    public function addEligibility(Request $request, $target = '')
    {
        if ($request->isMethod('post')) {
            if ($target === 'ind') {
                $tableName = 'skill_set_individual';
                $colName = 'skills';
            } elseif ($target === 'com') {
                $tableName = 'service_set_corporate';
                $colName = 'services';
            }

            $validator = Validator::make($request->all(), [
                'eligibilityName' => 'required|unique:'.$tableName.','.$colName,
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                $save = DB::table($tableName)->insert([$colName => $request->input('eligibilityName')]);
                if ($save == true) {
                    return back()->withSuccess('Your changes have been saved.');
                } else {
                    return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
                }
            }
        }
    }

    public function editElegibility(Request $request, $target = '')
    {
        if ($request->isMethod('post')) {
            if ($target === 'ind') {
                $tableName = 'skill_set_individual';
                $colName = 'skills';
            } elseif ($target === 'com') {
                $tableName = 'service_set_corporate';
                $colName = 'services';
            }

            $validator = Validator::make($request->all(), [
                'eligibilityName' => 'required|unique:'.$tableName.','.$colName,
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                $id = $request->input('eligibleId');
                $save = DB::table($tableName)->where('id', $id)->update([$colName => $request->input('eligibilityName')]);
                if ($save == true) {
                    return back()->withSuccess('Your changes have been saved.');
                } else {
                    return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
                }
            }
        }
    }

    public function deleteElegibility(Request $request, $target = '')
    {
        if ($request->isMethod('post')) {
            if ($target === 'ind') {
                $tableName = 'skill_set_individual';
            } elseif ($target === 'com') {
                $tableName = 'service_set_corporate';
            }
            $id = $request->input('key');
            $delete = DB::table($tableName)->where('id', $id)->delete();
            if ($delete == true) {
                return back()->withSuccess('Your changes have been saved.');
            } else {
                return back()->withErrors(['critical' => 'Something went wrong. Please check your internet connection and try again.']);
            }
        }
    }

    public function footerContent(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'upperBody' => 'required',
                'lowerBody' => 'required',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                $save = Footer::updateOrCreate([
                    'id' => 1,
                ],
                    [
                        'upper_body' => $request->input('upperBody'),
                        'lower_body' => $request->input('lowerBody'),
                    ]);

                return back()->withSuccess('Changes have been saved.');
            }
        }

        if ($request->isMethod('get')) {
            $content = Footer::where('id', 1)->first();

            return view('admin.content.footerContent', ['pageName' => 'Manage Content', 'content' => $content]);
        }
    }
}
