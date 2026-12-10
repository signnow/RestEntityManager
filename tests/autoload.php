<?php
declare(strict_types = 1);

use Doctrine\Common\Annotations\AnnotationRegistry;

require_once __DIR__ . '/../vendor/autoload.php';

// doctrine/annotations 2 removed the registry and loads annotation classes with the autoloader.
if (method_exists(AnnotationRegistry::class, 'registerLoader')) {
    AnnotationRegistry::registerLoader('class_exists');
}
