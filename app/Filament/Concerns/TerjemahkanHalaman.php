<?php

namespace App\Filament\Concerns;

use Illuminate\Contracts\Support\Htmlable;

trait TerjemahkanHalaman
{
    public static function getNavigationLabel(): string
    {
        return t(static::$navigationLabel ?? parent::getNavigationLabel());
    }

    public static function getNavigationGroup(): string|\UnitEnum|null
    {
        $grup = static::$navigationGroup;

        return is_string($grup) ? t($grup) : $grup;
    }

    public function getTitle(): string|Htmlable
    {
        return t((string) (static::$title ?? parent::getTitle()));
    }
}