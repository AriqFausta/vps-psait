<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ContactInfo;
use Illuminate\Http\Request;

class WhatsAppController extends Controller
{
    /**
     * Get WhatsApp contact info
     * Returns the phone number from contact_info table
     */
    public function getWhatsAppNumber()
    {
        try {
            $contactInfo = ContactInfo::first();
            
            if (!$contactInfo || !$contactInfo->phone) {
                return response()->json([
                    'success' => false,
                    'message' => 'WhatsApp number not found',
                    'phone' => null
                ]);
            }

            // Format phone number - remove special characters but keep only digits and +
            $phone = preg_replace('/[^\d+]/', '', $contactInfo->phone);

            // If phone doesn't start with +, assume it's Indonesian number (62)
            if (!str_starts_with($phone, '+') && !str_starts_with($phone, '62')) {
                // Remove leading 0 if exists
                $phone = ltrim($phone, '0');
                $phone = '62' . $phone;
            } elseif (str_starts_with($phone, '0')) {
                // If starts with 0, replace with 62
                $phone = '62' . substr($phone, 1);
            }

            return response()->json([
                'success' => true,
                'phone' => $phone,
                'waLink' => 'https://wa.me/' . $phone,
                'raw' => $contactInfo->phone
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving WhatsApp number',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get all contact info (for admin use)
     */
    public function getContactInfo()
    {
        try {
            $contactInfo = ContactInfo::first();

            if (!$contactInfo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Contact information not found'
                ]);
            }

            return response()->json([
                'success' => true,
                'data' => $contactInfo
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving contact information',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
