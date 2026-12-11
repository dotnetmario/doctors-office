<?php

namespace App\Core\Helpers;

class Helper
{

    /**
     * normalize the phone number into this format: 
     * Format: +212 6 XX XX XX XX XX
     * 
     * Input	            Output
     * 0612345678	        +212 6 12 34 56 78 90
     * +212612345678	    +212 6 12 34 56 78 90
     * +212 7 87 65 43 21	+212 7 87 65 43 21 00
     * 
     */
    public static function normalizePhoneNumber(string $phone): string
    {
        $normalized = null;
        if (!empty($phone)) {
            $normalized = preg_replace('/\s+/', '', $phone);

            if (str_starts_with($normalized, '0')) {
                $normalized = '+212' . substr($normalized, 1);
            }

            // Format: +212 6 XX XX XX XX XX
            $normalized = '+212 ' . $normalized[4] . ' ' . implode(' ', str_split(substr($normalized, 5), 2));
        }

        return $normalized;
    }
}