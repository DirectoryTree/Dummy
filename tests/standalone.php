<?php

use DirectoryTree\Dummy\Factory;

require getcwd().'/vendor/autoload.php';

$instance = Factory::new(['name' => 'Taylor'])->make();

assert($instance->name === 'Taylor');

$records = Factory::new()->forEachSequence(
    ['id' => 1],
    ['id' => 2],
)->raw();

assert($records === [['id' => 1], ['id' => 2]]);
