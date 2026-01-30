<?php

require_once __DIR__ . '/bootstrap.php';
global $entityManager;

$parent1 = (new \App\Directory())
    ->setDirKey('parent01');
$entityManager->persist($parent1);

$child1 = (new \App\Directory())
    ->setDirKey('child01')
    ->setParent($parent1);
$entityManager->persist($child1);

$entityManager->flush();

echo 'seeded directories' . PHP_EOL;
