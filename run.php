<?php

require_once __DIR__ . '/bootstrap.php';
global $entityManager;

$repo = $entityManager->getRepository(\App\Directory::class);

$entityManager->getFilters()->suspend('my_filter');

$directories = $repo->findBy(['parent' => null]);
//$directories = [$repo->findOneBy(['dirKey' => 'parent01'])]; // This does not generate an error..?

$entityManager->getFilters()->restore('my_filter');

foreach ($directories as $directory) {
    foreach ($directory->getChildren() as $key => $child) { // Error happens here.
        echo 'Directory ID: ' . $directory->getId() . ' has child Directory ID: ' . $child->getId() . ' Key: ' . $key . PHP_EOL;
    }
}

echo 'done' . PHP_EOL;
