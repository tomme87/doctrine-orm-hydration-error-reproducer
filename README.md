# Reproducer for a hydration bug in doctrine orm

## Steps to reproduce
1. Clone the repository
2. Install dependencies: `composer install`
3. Create the database schema: `php bin/doctrine orm:schema-tool:create`
4. Seed the database: `php seed.php`
5. Run the script: `php run.php`

## Expected behavior
No errors should occur during the execution of `run.php`.

## Actual behavior
An error occurs indicating a issue in Doctrine ORM:
```
PHP Fatal error:  Uncaught ErrorException: Undefined array key "dir_key_2" in /doctrine-orm-hydration-error-reproducer/vendor/doctrine/orm/src/Internal/Hydration/ObjectHydrator.php:509
Stack trace:
#0 /doctrine-orm-hydration-error-reproducer/vendor/doctrine/orm/src/Internal/Hydration/ObjectHydrator.php(509): {closure:/doctrine-orm-hydration-error-reproducer/bootstrap.php:8}()
#1 /doctrine-orm-hydration-error-reproducer/vendor/doctrine/orm/src/Internal/Hydration/ObjectHydrator.php(149): Doctrine\ORM\Internal\Hydration\ObjectHydrator->hydrateRowData()
#2 /doctrine-orm-hydration-error-reproducer/vendor/doctrine/orm/src/Internal/Hydration/AbstractHydrator.php(276): Doctrine\ORM\Internal\Hydration\ObjectHydrator->hydrateAllData()
#3 /doctrine-orm-hydration-error-reproducer/vendor/doctrine/orm/src/Persisters/Entity/BasicEntityPersister.php(1057): Doctrine\ORM\Internal\Hydration\AbstractHydrator->hydrateAll()
#4 /doctrine-orm-hydration-error-reproducer/vendor/doctrine/orm/src/Persisters/Entity/BasicEntityPersister.php(1899): Doctrine\ORM\Persisters\Entity\BasicEntityPersister->loadCollectionFromStatement()
#5 /doctrine-orm-hydration-error-reproducer/vendor/doctrine/orm/src/UnitOfWork.php(3318): Doctrine\ORM\Persisters\Entity\BasicEntityPersister->loadOneToManyCollection()
#6 /doctrine-orm-hydration-error-reproducer/vendor/doctrine/orm/src/PersistentCollection.php(706): Doctrine\ORM\UnitOfWork->loadCollection()
#7 /doctrine-orm-hydration-error-reproducer/vendor/doctrine/orm/src/PersistentCollection.php(218): Doctrine\ORM\PersistentCollection->doInitialize()
#8 /doctrine-orm-hydration-error-reproducer/vendor/doctrine/collections/src/AbstractLazyCollection.php(315): Doctrine\ORM\PersistentCollection->initialize()
#9 /doctrine-orm-hydration-error-reproducer/run.php(13): Doctrine\Common\Collections\AbstractLazyCollection->getIterator()
#10 {main}
  thrown in /doctrine-orm-hydration-error-reproducer/vendor/doctrine/orm/src/Internal/Hydration/ObjectHydrator.php on line 509
```
