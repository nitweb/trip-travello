<?php

namespace App\Inc;

class Settings
{
    public static function getUserRoles()
    {
        return [
            'admin' => 'Admin',
            'user' => 'User',
        ];
    }

    public static function getGlobalStatus()
    {
        return [
            'active' => 'Active',
            'inactive' => 'Inactive',
        ];
    }

    public static function getHotelBookingStatus()
    {
        return [
            'Pending' => 'Pending',
            'Confirmed' => 'Confirmed',
            'Cancelled' => 'Cancelled',
        ];
    }

    public static function getGlobalVisaType()
    {
        return [
            'tourist' => 'Tourist Visa',
            'student' => 'Student Visa',
            'work_permit' => 'Work Permit Visa',
            'medical' => 'Medical Visa',
        ];
    }
}
