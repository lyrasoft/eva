<?php

declare(strict_types=1);

use Asika\SimpleConsole\Console;
use Composer\Semver\Comparator;
use Windwalker\Data\Collection;
use Windwalker\Filesystem\Filesystem;

include __DIR__ . '/../vendor/autoload.php';
include_once __DIR__ . '/Console.php';

define('PROJECT_ROOT', realpath(dirname(__DIR__)));
define('VENDOR_PATH', PROJECT_ROOT . '/vendor');

class MergeComposerDev extends Console
{
    protected function configure(): void
    {
        $this->addParameter(
            name: 'packages',
            type: $this::ARRAY,
            description: 'The packages to merge. Default: windwalker related packages in vendor.',
        );
    }

    public function getDefaultPackages(): array
    {
        return [
            'windwalker/core',
            'windwalker/unicorn',
            'lyrasoft/luna',
            'lyrasoft/toolkit',
            'lyrasoft/agents',

            // Packages
            'lyrasoft/action-log',
            'lyrasoft/attachment',
            'lyrasoft/backup',
            'lyrasoft/banner',
            'lyrasoft/contact',
            'lyrasoft/event-booking',
            'lyrasoft/faq',
            'lyrasoft/favorite',
            'lyrasoft/feedback',
            'lyrasoft/firewall',
            'lyrasoft/formkit',
            'lyrasoft/investor',
            'lyrasoft/melo',
            'lyrasoft/member',
            'lyrasoft/portfolio',
            'lyrasoft/security',
            'lyrasoft/sequence',
            'lyrasoft/shopgo',
            'lyrasoft/shopgo-ecpay',
            'lyrasoft/theme-nexus',
            'lyrasoft/throttle',
            'lyrasoft/token-coin',
        ];
    }

    /**
     * doExecute
     *
     * @return  int
     */
    protected function doExecute(): int
    {
        $selectedPackages = (array) ($this->get('packages') ?: $this->getDefaultPackages());

        $rootJsonFile = PROJECT_ROOT . '/composer.json';
        $rootJson = Collection::from($rootJsonFile);

        // $rootJson['replace'] = [];

        $vendors = Filesystem::folders(VENDOR_PATH);

        foreach ($vendors as $vendor) {
            $packages = $vendor->folders();

            foreach ($packages as $package) {
                $packageName = $vendor->getFilename() . '/' . $package->getFilename();

                if (!in_array($packageName, $selectedPackages, true)) {
                    continue;
                }

                if (!is_file($composerFile = $package->getPathname() . '/composer.json')) {
                    continue;
                }

                $json = Collection::from($composerFile);

                if (!$json->get('name')) {
                    continue;
                }

                // $this->mergeRequires($rootJson, $json, 'require');
                $this->mergeRequires($rootJson, $json, 'require-dev');
                // $this->mergeRequires($rootJson, $json, 'suggest');
                // $this->mergeRequires($rootJson, $json, 'provide');

                // $this->mergeAutoload($rootJson, $json, 'autoload.psr-4', 'src');
                // $this->mergeAutoload($rootJson, $json, 'autoload.files', 'src/bootstrap.php');
                // $this->mergeAutoload($rootJson, $json, 'autoload-dev.psr-4', 'test');
                // $this->mergeReplace($rootJson, $json);
            }
        }

        Filesystem::write(
            $rootJsonFile,
            $rootJson->toJson(['options' => JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES])
        );

        $this->writeln('Sync to composer.json');

        return 1;
    }

    protected function mergeRequires(Collection $rootJson, Collection $json, string $path): void
    {
        $rootRequires = $rootJson->proxy($path);

        $requires = $json->getDeep($path) ?? [];

        foreach ($requires as $package => $pkgVersion) {
            if (str_starts_with($package, 'windwalker')) {
                continue;
            }

            if (!$rootRequires[$package]) {
                $rootRequires[$package] = $pkgVersion;
                continue;
            }

            $rootVersion = explode('|', (string) $rootRequires[$package]);
            $rootVersion = $rootVersion[array_key_last($rootVersion)];
            $version = explode('|', (string) $pkgVersion);
            $version = $version[array_key_last($version)];

            if (Comparator::greaterThan($version, $rootVersion)) {
                $rootRequires[$package] = $pkgVersion;
            } elseif (Comparator::lessThan($version, $rootVersion) && str_starts_with($path, 'require')) {
                $this->writeln(
                    sprintf(
                        '[Warning] %s: %s in %s less than root %s.',
                        $package,
                        $pkgVersion,
                        $json->getDeep('name'),
                        $rootRequires[$package]
                    )
                );
            }
        }
    }

    protected function mergeAutoload(Collection $rootJson, Collection $json, string $path, string $dir): void
    {
        $target = $rootJson->proxy($path);

        $name = explode('/', $json->get('name'))[1];

        foreach ((array) $json->getDeep($path) as $key => $item) {
            if (is_numeric($key)) {
                $target->append("packages/$name/$dir")
                    ->apply(fn ($storage) => array_unique($storage))
                    ->sort()
                    ->values();
            } else {
                $target->set($key, "packages/$name/$dir")
                    ->sortKeys();
            }
        }
    }

    protected function mergeReplace(Collection $rootJson, Collection $json): void
    {
        $target = $rootJson->proxy('replace');
        $target[$json->get('name')] = 'self.version';
        $target->sortKeys();
    }
}

new MergeComposerDev()->execute($argv);
