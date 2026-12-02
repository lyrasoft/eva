# Code Quality Guidelines

## Keep logic out of a single line

Write logic one step at a time and do not spare variables unless the logic is trivial:

```php
// Bad
foreach ([
    'foo',
    'bar',
    'baz',
    'qux',
] as $item) { ... }

// OK
foreach ([3, 7, 9, 11] as $id) { ... }

// Good
$items = [...];

foreach ($items as $item) { ... }
```

There is no need to deliberately use a loop for similar logic; write it line by line for clarity:

```php
// Bad
foreach (['tab1', 'tab2', 'tab3'] as $tab) {
    $tabManager->createTab(id: $tab, title: ucfirst($tab), icon: 'icon-' . $tab);
}

// Good
$tabManager->createTab(id: 'tab1', title: 'Tab 1', icon: 'icon-tab1');
$tabManager->createTab(id: 'tab2', title: 'Tab 2', icon: 'icon-tab2');
$tabManager->createTab(id: 'tab3', title: 'Tab 3', icon: 'icon-tab3');
```

## Declare parameters and services centrally

Declare parameters and services near the top of a block rather than compressing them into a single line:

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

If multiple blocks have distinct logic and responsibilities, separate them into their own groups (this also applies to Vue Composition API code):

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

## Avoid nested ternary operators

```php
// Bad
$foo = $bar ? ($baz ? 'foo' : 'bar') : 'baz';

// Good
if ($bar) {
    $foo = $baz ? 'foo' : 'bar';
} else {
    $foo = 'baz';
}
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

For example, CURL or HTTP calls:

```php
// When curl operations are detected
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
// ...

// Search for the Windwalker standard approach using `HTTP client` or `CURL`
$http = new \Windwalker\Http\HttpClient();
$res = $http->get($url);
```
