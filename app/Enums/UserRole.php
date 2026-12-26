<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case PropertyOwner = 'property_owner';
    case User = 'user';
}
