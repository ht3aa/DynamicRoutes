<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum MiddlewareType: string implements HasLabel, HasColor, HasIcon
{
    case Api = 'api';
    case Web = 'web';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::Api => 'API',
            self::Web => 'WEB',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::Api => 'warning',
            self::Web => 'success',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Api => 'heroicon-m-code-bracket',
            self::Web => 'heroicon-m-globe-alt',
        };
    }
}
