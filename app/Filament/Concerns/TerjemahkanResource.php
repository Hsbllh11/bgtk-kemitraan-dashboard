<?php

namespace App\Filament\Concerns;

trait TerjemahkanResource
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

    public static function getModelLabel(): string
    {
        return t(static::$modelLabel ?? parent::getModelLabel());
    }

    public static function getPluralModelLabel(): string
    {
        return t(static::$pluralModelLabel ?? parent::getPluralModelLabel());
    }
}