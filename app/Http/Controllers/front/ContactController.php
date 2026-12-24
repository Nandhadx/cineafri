<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use App\Mail\ContactMail;
use App\Mail\UserContact;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    public function userContact(Request $request, $id)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required',
                'subject' => 'required',
                'message' => 'required',
                'notBot' => 'required',
            ], [
                'notBot.required' => 'Please confirm that you\'re not a bot.',
            ]);

            if ($validator->fails()) {
                if ($request->expectsJson()) {
                    return $this->sendApiError('Validation Error.', $validator->errors(), 400);
                } else {
                    return back()->withErrors($validator)->withInput($request->all());
                }
            } else {
                // Send mail
                $applicant = Auth::user();
                $user = User::find(base64_decode(urldecode($id)));
                $mailInfo = new \stdClass();
                $mailInfo->email = $request->input('email');
                $mailInfo->subject = $request->input('subject');
                $mailInfo->message = $request->input('message');

                if ($request->has('sendCopy')) {
                    Mail::to($request->input('sendTo'))->cc($request->input('email'))->send(new UserContact($user, $applicant, $mailInfo));
                } else {
                    Mail::to($request->input('sendTo'))->send(new UserContact($user, $applicant, $mailInfo));
                }

                if ($request->expectsJson()) {
                    return $this->sendApiResponse([], 'Your message has been sent.');
                } else {
                    return redirect()->route('login', ['id' => urlencode(base64_encode($user->id))])->withSuccess('Your message has been sent.');
                }
            }
        }

        if ($request->isMethod('get')) {
            $user_id = base64_decode(urldecode($id));
            if (Auth::user()->id == $user_id) {
                return view('front.user.invalid-access');
            } else {
                $user = User::find($user_id);

                return view('front.user.contact', ['user' => $user]);
            }
        }
    }

    public function contactCine(Request $request)
    {
        if ($request->isMethod('post')) {
            $validator = Validator::make($request->all(), [
                'name' => 'required',
                'email' => 'required',
                'subject' => 'required',
                'department' => 'required',
                'message' => 'required',
                'notBot' => 'required',
            ], [
                'notBot.required' => 'Please confirm that you\'re not a bot.',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput($request->all());
            } else {
                $mailInfo = new \stdClass();
                $mailInfo->name = $request->input('name');
                $mailInfo->email = $request->input('email');
                $mailInfo->subject = $request->input('subject');
                $mailInfo->department = $request->input('department');
                $mailInfo->message = $request->input('message');

                Mail::to(env('ADMIN_MAIL'))->send(new ContactMail($mailInfo));

                return back()->withSuccess('Your message has been sent.');
            }
        }
        if ($request->isMethod('get')) {
            return view('front.contact');
        }
    }
}
