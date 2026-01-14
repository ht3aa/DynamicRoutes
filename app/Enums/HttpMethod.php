<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum HttpMethod: string implements HasLabel, HasColor, HasIcon
{
    case Get = 'GET';
    case Post = 'POST';
    case Put = 'PUT';
    case Patch = 'PATCH';
    case Delete = 'DELETE';

    public function getLabel(): ?string
    {
        return $this->value;
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::Get => 'info',
            self::Post => 'success',
            self::Put => 'warning',
            self::Patch => 'primary',
            self::Delete => 'danger',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::Get => 'heroicon-m-arrow-down-tray',
            self::Post => 'heroicon-m-plus-circle',
            self::Put => 'heroicon-m-arrow-path',
            self::Patch => 'heroicon-m-pencil-square',
            self::Delete => 'heroicon-m-trash',
        };
    }
}
