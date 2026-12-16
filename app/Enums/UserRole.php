<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasLabel, HasColor, HasIcon
{
    case SuperAdmin = 'super_admin';
    case Admin      = 'admin';
    case Owner      = 'owner';

    public function getLabel(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super Admin',
            self::Admin      => 'Admin',
            self::Owner      => 'Owner',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::SuperAdmin => 'danger',
            self::Admin      => 'warning',
            self::Owner      => 'gray',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::SuperAdmin => 'heroicon-m-shield-check',
            self::Admin      => 'heroicon-m-user-circle',
            self::Owner      => 'heroicon-m-eye',
        };
    }
}
