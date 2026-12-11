<?php

declare (strict_types=1);

use Neos\Rector\Generic\Rules\RemoveTraitUseRector;
use Rector\Config\RectorConfig;

$rectorConfig = RectorConfig::configure();
$rectorConfig->withConfiguredRule(RemoveTraitUseRector::class, [
    'Foo\Bar\SomeTrait'
]);
return $rectorConfig;
