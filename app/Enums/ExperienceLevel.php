<?php

namespace App\Enums;

enum ExperienceLevel: string
{
    case Beginner = 'beginner';
    case Intermediate = 'intermediate';
    case Expert = 'expert';

    public function label(): string
    {
        return match ($this) {
            self::Beginner => 'مبتدئ',
            self::Intermediate => 'متوسط',
            self::Expert => 'خبير',
        };
    }
}
