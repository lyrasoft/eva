# PHP Code Quality Guidelines

## General standards

@./general-code-quality.md

## Declare parameters and services centrally

Declare parameters and services near the top of a block; avoid compressing them into a single line:

```php
// Bad
$foo = $this->app->retrieve(FooService::class)->getFoo($io->getArgument('foo'));

// Good
$foo = $io->getArgument('foo');
$bar = $io->getArgument('bar');

$fooService = $this->app->retrieve(FooService::class);
$barService = $this->app->retrieve(BarService::class);

$foo = $fooService->getFoo($foo);
```

However, when multiple blocks have distinct logic and responsibilities, group them separately (this also works for Vue Composition API code):

```php
// Foo
$foo = $io->getArgument('foo');

$fooService = $this->app->retrieve(FooService::class);
$foo = $fooService->getFoo($foo);

// Bar
$bar = $io->getArgument('bar');

$barService = $this->app->retrieve(BarService::class);
$bar = $barService->getBar($bar);
```

## Find the Windwalker standard approach for each feature

For example, file writing:

```php
// When filesystem operations are detected
mkdir(dirname($file));
file_put_contents($file, $content);

// Search for the Windwalker standard approach using `filesystem`
\Windwalker\Filesystem\Filesystem::write($file, $content); // Auto create folders
```

For example, cURL or HTTP calls:

```php
// When cURL operations are detected
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
// ...

// Search for the Windwalker standard approach using `http client` or `cURL`
$http = new \Windwalker\Http\HttpClient();
$res = $http->get($url);
```
