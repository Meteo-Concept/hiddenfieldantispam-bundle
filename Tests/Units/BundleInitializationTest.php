<?php

namespace MeteoConcept\HiddenFieldAntispamBundle\Tests\Units;

use Nyholm\BundleTest\TestKernel;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use Symfony\Component\HttpKernel\KernelInterface;

use MeteoConcept\HiddenFieldAntispamBundle\MeteoConceptHiddenFieldAntispamBundle;

class BundleInitializationTest extends KernelTestCase
{
    protected static function getKernelClass(): string
    {
        return TestKernel::class;
    }

    protected static function createKernel(array $options = []): KernelInterface
    {
        /** @var TestKernel $kernel */
        $kernel = parent::createKernel($options);
        $kernel->addTestBundle(MeteoConceptHiddenFieldAntispamBundle::class);
        $kernel->handleOptions($options);

        return $kernel;
    }

    public function test_the_container_is_buildable()
    {
        self::bootKernel();

        $this->assertNotNull(self::getContainer());
    }
}
