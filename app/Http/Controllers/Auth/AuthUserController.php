<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\UserForgetPasswordEmail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
// تأكد من وجود هذا السطر لضمان عمل دالة completeProfile
use Symfony\Component\HttpFoundation\Response; 

class AuthUserController extends Controller
{
    /**
     * توحيد شروط كلمة المرور لضمان عدم وجود فجوة بين الدوال
     */
    protected function passwordRules()
    {
        return [
            'required',
            'string',
            Password::min(6)
                ->letters()   // يجب أن تحتوي حروف
                ->numbers()   // يجب أن تحتوي أرقام
                ->symbols(),  // يجب أن تحتوي رموز مثل @$!%*#?&
        ];
    }

    public function register(Request $request)
    {
        $validator = Validator($request->all(), [
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => $this->passwordRules(),
            'password_confirmation' => 'required|string|same:password',
        ]);

        if (!$validator->fails()) {
            $user = new User();
            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->password = Hash::make($request->input('password'));
            $saved = $user->save();

            $token = null;
            if ($saved) {
                $token = $user->createToken('UserToken')->plainTextToken;
            }

            return response()->json([
                'status'  => $saved,
                'message' => $saved ? "Registered successfully" : "Registration failed",
                'token'   => $token,
                'user'    => $user
            ], $saved ? 201 : 400);
        } else {
            return response()->json([
                'status'  => false,
                'message' => $validator->getMessageBag()->first()
            ], 400);
        }
    }

    public function login(Request $request)
    {
        $validator = Validator($request->all(), [
            'email' => 'required|email|exists:users,email',
            'password' => 'required|string',
        ]);

        if (!$validator->fails()) {
            $user = User::where('email', $request->input('email'))->first();
            
            if (Hash::check($request->input('password'), $user->password)) {
                $token = $user->createToken('UserToken')->plainTextToken;

                return response()->json([
                    'status' => true,
                    'message' => 'Logged In Successfully',
                    'token' => $token,
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'phone' => $user->phone ?? "",
                        'birthdate' => $user->birthdate ?? "",
                        'image' => $user->image ?? "",
                        'gender' => $user->gender ?? "M",
                    ]
                ], 200);
            } else {
                return response()->json(['status' => false, 'message' => 'كلمة المرور غير صحيحة'], 400);
            }
        } else {
            return response()->json(['status' => false, 'message' => $validator->getMessageBag()->first()], 400);
        }
    }

    public function completeProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|min:7|max:20', 
            'birthdate' => 'required|date_format:Y/m/d|before:today',
            'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'gender' => ['required', Rule::in(['M', 'F'])],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => $validator->errors()->first()
            ], Response::HTTP_BAD_REQUEST);
        }

        try {
            $user = $request->user(); 
            
            $user->name = $request->input('name');
            $user->phone = $request->input('phone');
            $user->birthdate = $request->input('birthdate');
            $user->gender = $request->input('gender');

            if ($request->hasFile('image')) {
                if ($user->image) {
                    $oldPath = str_replace(url('/storage'), 'public', $user->image);
                    Storage::delete($oldPath);
                }
                $imagePath = $request->file('image')->store('public/images');
                $user->image = Storage::url($imagePath);
            }
            
            $user->save();

            return response()->json([
                'status' => true,
                'message' => 'Profile updated successfully',
                'user' => $user 
            ], Response::HTTP_OK);

        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Database Error: ' . $e->getMessage()
            ], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function logout(Request $request)
    {
        $revoked = $request->user()->currentAccessToken()->delete();
        return response()->json([
            'status' => $revoked, 
            'message' => $revoked ? "Logged out successfully" : "Logout failed"
        ], $revoked ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST);
    }

    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
        ]);

        if (!$validator->fails()) {
            $code = random_int(1000, 9999);
            $user = User::where('email', $request->input('email'))->first();
            $user->verification_code = Hash::make($code);
            $isSaved = $user->save();
            
            if ($isSaved) {
                Mail::to($user)->send(new UserForgetPasswordEmail($user, $code));
            }
            
            return response()->json([
                'status' => $isSaved, 
                'message' => $isSaved ? 'Forgot code sent successfully' : 'Forgot code sending failed!'
            ], $isSaved ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST);
        } else {
            return response()->json([
                'status' => false, 
                'message' => $validator->getMessageBag()->first()
            ], Response::HTTP_BAD_REQUEST);
        }
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|exists:users,email',
            'code' => 'required|numeric|digits:4',
            'password' => $this->passwordRules(), 
            'password_confirmation' => 'required|same:password'
        ]);

        if (!$validator->fails()) {
            $user = User::where('email', $request->input('email'))->first();
            if ($user->verification_code && Hash::check($request->input('code'), $user->verification_code)) {
                $user->password = Hash::make($request->input('password'));
                $user->verification_code = null;
                $isSaved = $user->save();
                
                return response()->json([
                    'status' => $isSaved, 
                    'message' => $isSaved ? 'Password changed successfully' : 'Password change failed!'
                ], $isSaved ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST);
            } else {
                return response()->json([
                    'status' => false, 
                    'message' => 'Verification code is not correct!'
                ], Response::HTTP_BAD_REQUEST);
            }
        } else {
            return response()->json([
                'status' => false, 
                'message' => $validator->getMessageBag()->first()
            ], Response::HTTP_BAD_REQUEST);
        }
    }

    public function changePassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|current_password',
            'new_password' => $this->passwordRules(),
        ]);

        if (!$validator->fails()) {
            $user = $request->user();
            $user->password = Hash::make($request->input('new_password'));
            $isSaved = $user->save();
            return response()->json([
                'status' => $isSaved, 
                'message' => $isSaved ? 'Password changed successfully' : 'Password change failed!'
            ], $isSaved ? Response::HTTP_OK : Response::HTTP_BAD_REQUEST);
        } else {
            return response()->json([
                'status' => false, 
                'message' => $validator->getMessageBag()->first()
            ], Response::HTTP_BAD_REQUEST);
        }
    }
}