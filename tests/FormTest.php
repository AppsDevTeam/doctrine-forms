<?php

declare(strict_types=1);

namespace ADT\DoctrineForms\Tests;

use ADT\DoctrineForms\Form;
use PHPUnit\Framework\TestCase;

/**
 * Component mappers and factories are kept per component instance (keyed by spl_object_id()).
 */
final class FormTest extends TestCase
{
	public function testMappersAndFactoryBelongToTheirComponentOnly(): void
	{
		$form = new Form();
		$name = $form->addText('name');
		$email = $form->addText('email');
		$formMapper = static fn() => null;
		$entityMapper = static fn() => null;
		$entityFactory = static fn() => null;

		$form->setComponentFormMapper($name, $formMapper)
			->setComponentEntityMapper($name, $entityMapper)
			->setComponentEntityFactory($name, $entityFactory);

		self::assertSame($formMapper, $form->getComponentFormMapper($name));
		self::assertSame($entityMapper, $form->getComponentEntityMapper($name));
		self::assertSame($entityFactory, $form->getComponentEntityFactory($name));
		self::assertNull($form->getComponentFormMapper($email));
		self::assertNull($form->getComponentEntityMapper($email));
		self::assertNull($form->getComponentEntityFactory($email));
	}
}
