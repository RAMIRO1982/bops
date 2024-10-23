<?php

namespace App\Enums;

enum RequestSuggestionType: string
{
    case Supplier = 'supplier';
    case Colleagues = 'colleagues';
    case Ads = 'ads';

    public function label(): string
    {
        return match ($this) {
            self::Supplier => 'I have had it as a supplier',
            self::Colleagues => 'Colleagues recommended it to me',
            self::Ads => 'Advertising, social networks or business fairs',
        };
    }
}
