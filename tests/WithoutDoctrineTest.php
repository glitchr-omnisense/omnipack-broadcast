<?php

namespace Base\Broadcast\Tests;

use Base\Database\Repository\Repositories;
use Base\Testing\PackageKernel;
use Base\Testing\WithoutPackages;
use PHPUnit\Framework\Attributes\PreserveGlobalState;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;
use PHPUnit\Framework\TestCase;

/**
 * omnipack/broadcast 2.2 requires no Doctrine package: Doctrine's namespaces made absent from the process
 * (Base\Testing\WithoutPackages), the bundle on the core alone and omnibridge/eloquent on SQLite
 * (Base\Testing\PackageKernel). Its entities are discovered (src/Entity), omnibridge:schema:create makes their
 * tables, a programme is written and read back through the repositories, and no class of doctrine/orm is loaded.
 */
final class WithoutDoctrineTest extends TestCase
{
    /**
     * @runInSeparateProcess
     *
     * @preserveGlobalState disabled
     */
    #[RunInSeparateProcess]
    #[PreserveGlobalState(false)]
    public function testTheBroadcastsRunWithoutDoctrine(): void
    {
        if (!class_exists(PackageKernel::class) || !class_exists('Omnibridge\\Eloquent\\Omnibase\\EloquentPersistence') || !\extension_loaded('pdo_sqlite')) {
            self::markTestSkipped('Needs omnisense/omnibase 7.2, omnibridge/eloquent and pdo_sqlite.');
        }
        ini_set('memory_limit', '1G');
        WithoutPackages::install();
        self::assertFalse(class_exists(\Doctrine\ORM\EntityManager::class));

        $kernel = new PackageKernel([\Base\Admin\AdminBundle::class, \Base\Video\VideoBundle::class, \Base\Music\MusicBundle::class, \Base\Broadcast\BroadcastBundle::class], name: 'broadcast-without-doctrine');
        $kernel->clean();
        ob_start(); // omnibase's cache warmers say what they warm
        try {
            $kernel->createSchema();
        } finally {
            ob_end_clean();
        }
        $container = $kernel->getContainer();
        self::assertSame('eloquent', $container->getParameter('base.persistence'));

        $pdo = $container->get('omnibridge.eloquent.connection')->getPdo();
        $tables = $pdo->query("SELECT name FROM sqlite_master WHERE type = 'table'")->fetchAll(\PDO::FETCH_COLUMN);
        foreach (['broadcast_programme', 'broadcast_episode', 'broadcast_performance'] as $table) {
            self::assertContains($table, $tables, $table.' made by omnibridge:schema:create');
        }

        $unitOfWork = $container->get(\Base\Contract\UnitOfWork::class);
        $repositories = $container->get(Repositories::class);
        $unitOfWork->persist(new \Base\Broadcast\Entity\Programme('The show', 'the-show'));
        $unitOfWork->flush();
        $unitOfWork->clear();
        self::assertSame('The show', $repositories->of(\Base\Broadcast\Entity\Programme::class)->findOneBy(['slug' => 'the-show'])?->getName());

        self::assertSame([], array_values(array_filter(get_declared_classes(), static fn (string $class): bool => str_starts_with($class, 'Doctrine\\ORM\\') || str_starts_with($class, 'Symfony\\Bridge\\Doctrine\\'))));
        $kernel->shutdown();
        $kernel->clean();
    }
}
