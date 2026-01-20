<?php

namespace RedJasmine\FilamentPermission;

use Filament\Facades\Filament;
use RedJasmine\Support\Foundation\Facades\PermissionFacade;

trait HasPageShield
{


    protected static ?string $pagePermissionKey = null;

    public static function shouldRegisterNavigation() : bool
    {
        return static::canAccess() && parent::shouldRegisterNavigation();
    }


    public static function canAccess() : bool
    {

        $permission = static::getPagePermission();
        $user       = Filament::auth()?->user();

        // 判断是是否为系统管理
        if (PermissionFacade::isAdministratorOrMaster($user)) {
            return true;
        }

        return $permission && $user
            ? $user->can($permission)
            : parent::canAccess();
    }

    protected static function getPagePermission() : ?string
    {
        if (static::$pagePermissionKey === null) {

            static::$pagePermissionKey = PermissionFacade::buildClassPermissionKey(static::class);

        }

        return static::$pagePermissionKey;
    }
}