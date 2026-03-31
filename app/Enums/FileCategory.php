<?php

namespace App\Enums;

enum FileCategory: string
{
    case Identity = 'identity';
    case Supporting = 'supporting';
    case Forms = 'forms';

    /**
     * Human-readable labels for each category, used in the frontend and API responses.
     * 
     * @return string
     */
    public function label(): string
    {
        return match ($this) {
            self::Identity => 'Identity Documents',
            self::Supporting => 'Supporting Documents',
            self::Forms => 'Official Forms',
        };
    }

    /**
     * Used by the frontend to populate the category selector.
     * Returning this from the API avoids hardcoding values in the UI.
     * 
     * @return list<array{value: string, label: string}>
     */
    public static function options(): array
    {
        return array_map(
            fn(self $case) => ['value' => $case->value, 'label' => $case->label()],
            self::cases()
        );
    }
}
