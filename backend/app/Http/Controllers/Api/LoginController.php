<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function __invoke(Request $request)
    {
        // Debug: Check JWT configuration
        \Log::info('Login attempt', [
            'email' => $request->email,
            'jwt_secret_set' => !empty(config('jwt.secret')),
            'jwt_algo' => config('jwt.algo'),
        ]);
        
        //set validation
        $validator = Validator::make($request->all(), [
            'email'     => 'required',
            'password'  => 'required'
        ]);

        //if validation fails
        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        //get credentials from request
        $credentials = $request->only('email', 'password');
        
        // Debug: Check if user exists
        \Log::info('Credentials:', $credentials);

        // Try to authenticate with better error handling
        try {
            // First, let's check if user exists
            $user = \App\Models\User::where('email', $request->email)->first();
            
            if (!$user) {
                \Log::warning('User not found: ' . $request->email);
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 401);
            }
            
            // Try different authentication methods
            $token = null;
            
            // Method 1: Using JWTAuth facade
            $token = JWTAuth::attempt($credentials);
            
            if (!$token) {
                \Log::warning('JWTAuth::attempt failed for: ' . $request->email);
                
                // Method 2: Using auth('api') guard
                $token = auth('api')->attempt($credentials);
                
                if (!$token) {
                    \Log::warning('auth("api")->attempt also failed');
                    
                    // Method 3: Manual password check
                    if (\Hash::check($request->password, $user->password)) {
                        \Log::info('Password is correct manually, trying to generate token');
                        $token = JWTAuth::fromUser($user);
                    } else {
                        \Log::warning('Password mismatch for: ' . $request->email);
                        return response()->json([
                            'success' => false,
                            'message' => 'Invalid password'
                        ], 401);
                    }
                }
            }
            
            if (!$token) {
                throw new \Exception('Could not generate token');
            }
            
            // Get authenticated user
            $user = auth()->user();
            
            // Get role
            $role = '';
            if ($user->hasRole('admin')) {
                $role = 'admin';
            } else if ($user->hasRole('user')) {
                $role = 'user';
            }

            //if auth success
            \Log::info('Login successful for: ' . $user->email);
            return response()->json([
                'success' => true,
                'user'    => $user,   
                'role'    => $role, 
                'token'   => $token   
            ], 200);
            
        } catch (\Exception $e) {
            \Log::error('Login error: ' . $e->getMessage());
            \Log::error('Trace: ' . $e->getTraceAsString());
            
            return response()->json([
                'success' => false,
                'message' => 'Authentication error: ' . $e->getMessage(),
                'debug' => 'Check server logs for details'
            ], 500);
        }
    }
}