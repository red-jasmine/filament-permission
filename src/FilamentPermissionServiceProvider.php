<?php

namespace RedJasmine\FilamentPermission;

use BezhanSalleh\FilamentShield\Facades\FilamentShield;
use Filament\Pages\Page;
use Filament\Resources\Resource;
use Filament\Support\Assets\Asset;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentIcon;
use RedJasmine\Support\Foundation\Facades\PermissionFacade;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentPermissionServiceProvider extends PackageServiceProvider
{
    public static string $name = 'red-jasmine-filament-permission';

    public static string $viewNamespace = 'red-jasmine-filament-permission';

    public function configurePackage(Package $package) : void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package->name(static::$name)
                ->hasCommands($this->getCommands())
                ->hasInstallCommand(function (InstallCommand $command) {

                });

        $configFileName = $package->shortName();

        if (file_exists($package->basePath("/../config/{$configFileName}.php"))) {
            $package->hasConfigFile();
        }

        if (file_exists($package->basePath('/../database/migrations'))) {
            $package->hasMigrations($this->getMigrations());
        }

        if (file_exists($package->basePath('/../resources/lang'))) {
            $package->hasTranslations();
        }

        if (file_exists($package->basePath('/../resources/views'))) {
            $package->hasViews(static::$viewNamespace);
        }
    }

    public function packageRegistered() : void
    {

        FilamentShield::buildPermissionKeyUsing(
            function (string $entity, string $affix, string $subject, string $case, string $separator) {

                $entity = resolve($entity);
                if ($entity instanceof Resource) {
                    $model = $subject;
                    if (method_exists($entity::class, 'getModel')) {
                        $model = $entity::getModel();
                    }
                    return PermissionFacade::buildClassPermissionKey($model, $affix);
                }
                if ($entity instanceof Page) {
                    return PermissionFacade::buildClassPermissionKey(get_class($entity), $affix);
                }
                return class_basename($entity);
            }

        );

    }

    public function packageBooted() : void
    {
        // Asset Registration
        FilamentAsset::register(
            $this->getAssets(),
            $this->getAssetPackageName()
        );

        FilamentAsset::registerScriptData(
            $this->getScriptData(),
            $this->getAssetPackageName()
        );

        // Icon Registration
        FilamentIcon::register($this->getIcons());

        // Handle Stubs
        if (app()->runningInConsole()) {

        }

        // Testing

    }

    protected function getAssetPackageName() : ?string
    {
        return 'red-jasmine/filament-permission';
    }

    /**
     * @return array<Asset>
     */
    protected function getAssets() : array
    {
        return [
            // AlpineComponent::make('filament-permission', __DIR__ . '/../resources/dist/components/filament-permission.js'),
            //Css::make('filament-permission-styles', __DIR__ . '/../resources/dist/filament-permission.css'),
            //Js::make('filament-permission-scripts', __DIR__ . '/../resources/dist/filament-permission.js'),
        ];
    }

    /**
     * @return array<class-string>
     */
    protected function getCommands() : array
    {
        return [
            // FilamentPermissionCommand::class,
        ];
    }

    /**
     * @return array<string>
     */
    protected function getIcons() : array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    protected function getRoutes() : array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getScriptData() : array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    protected function getMigrations() : array
    {
        return [

        ];
    }
}
