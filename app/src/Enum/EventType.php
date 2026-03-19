<?php

namespace App\Enum;

enum EventType: string
{
    case Jazz    = 'Jazz';
    case Yummy   = 'Yummy';
    case Dance   = 'Dance';
    case Stories = 'Stories';
    case History = 'History';

    public function id(): int
    {
        return match ($this) {
            self::Jazz => 1,
            self::Yummy => 2,
            self::Dance => 3,
            self::Stories => 4,
            self::History => 5,
        };
    }

    public function label(): string
    {
        return $this->value;
    }

    public function slug(): string
    {
        return strtolower($this->value);
    }

    public static function fromId(int $id): ?self
    {
        foreach (self::cases() as $case) {
            if ($case->id() === $id) {
                return $case;
            }
        }

        return null;
    }
}
