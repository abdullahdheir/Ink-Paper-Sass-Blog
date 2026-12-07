<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

/**
 * NewsletterController
 * 
 * Handles newsletter subscription requests
 * with CSRF protection via web routes
 */
class NewsletterController extends Controller
{
    /**
     * Subscribe user to the Sunday Edition newsletter
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255',
        ]);
        
        if ($validator->fails()) {
            return response()->json([
                'message' => 'Invalid email address',
                'errors' => $validator->errors(),
            ], 422);
        }
        
        // TODO: Implement actual newsletter subscription logic
        // For now, just return success
        // You might want to:
        // 1. Save to database
        // 2. Add to Mailchimp/ConvertKit/etc
        // 3. Send confirmation email
        
        return response()->json([
            'message' => 'Successfully subscribed to The Sunday Edition',
        ]);
    }
}
