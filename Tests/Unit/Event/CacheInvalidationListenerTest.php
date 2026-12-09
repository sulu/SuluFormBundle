<?php

/*
 * This file is part of Sulu.
 *
 * (c) Sulu GmbH
 *
 * This source file is subject to the MIT license that is bundled
 * with this source code in the file LICENSE.
 */

namespace Sulu\Bundle\FormBundle\Tests\Unit\Event;

use Doctrine\ORM\Event\LifecycleEventArgs;
use PHPUnit\Framework\TestCase;
use Prophecy\Argument;
use Prophecy\PhpUnit\ProphecyTrait;
use Prophecy\Prophecy\ObjectProphecy;
use Sulu\Bundle\FormBundle\Entity\Form;
use Sulu\Bundle\FormBundle\Entity\FormTranslation;
use Sulu\Bundle\FormBundle\Event\CacheInvalidationListener;
use Sulu\Bundle\HttpCacheBundle\Cache\CacheManagerInterface;

class CacheInvalidationListenerTest extends TestCase
{
    use ProphecyTrait;

    /**
     * @var CacheManagerInterface|ObjectProphecy
     */
    private $cacheManager;

    /**
     * @var CacheInvalidationListener
     */
    private $listener;

    public function setUp(): void
    {
        $this->cacheManager = $this->prophesize(CacheManagerInterface::class);

        $this->listener = new CacheInvalidationListener($this->cacheManager->reveal());
    }

    public function testPostUpdateForm(): void
    {
        $this->cacheManager->invalidateReference('form', '5')->shouldBeCalledOnce();

        $this->listener->postUpdate($this->createEventArgs($this->createForm(5)));
    }

    public function testPostUpdateFormTranslation(): void
    {
        $translation = $this->prophesize(FormTranslation::class);
        $translation->getForm()->willReturn($this->createForm(5));

        $this->cacheManager->invalidateReference('form', '5')->shouldBeCalledOnce();

        $this->listener->postUpdate($this->createEventArgs($translation->reveal()));
    }

    public function testPreRemoveForm(): void
    {
        $this->cacheManager->invalidateReference('form', '5')->shouldBeCalledOnce();

        $this->listener->preRemove($this->createEventArgs($this->createForm(5)));
    }

    public function testPostUpdateOtherEntity(): void
    {
        $this->cacheManager->invalidateReference(Argument::cetera())->shouldNotBeCalled();

        $this->listener->postUpdate($this->createEventArgs(new \stdClass()));
    }

    public function testWithoutCacheManager(): void
    {
        $listener = new CacheInvalidationListener(null);

        $listener->postUpdate($this->createEventArgs($this->createForm(5)));

        $this->addToAssertionCount(1);
    }

    private function createForm(int $id): Form
    {
        $form = $this->prophesize(Form::class);
        $form->getId()->willReturn($id);

        return $form->reveal();
    }

    private function createEventArgs(object $object): LifecycleEventArgs
    {
        $eventArgs = $this->prophesize(LifecycleEventArgs::class);
        $eventArgs->getObject()->willReturn($object);

        return $eventArgs->reveal();
    }
}
