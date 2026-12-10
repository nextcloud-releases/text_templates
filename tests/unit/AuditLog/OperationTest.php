<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\TextTemplates\Tests\AuditLog;

use OCA\TextTemplates\AuditLog\Operation;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

class OperationTest extends TestCase {
	public function testOperationIdsMatchServerFormat(): void {
		foreach ((new ReflectionClass(Operation::class))->getConstants() as $operation) {
			$this->assertMatchesRegularExpression('/^[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*\.[a-z][a-z0-9_]*$/', $operation);
			$this->assertStringStartsWith('text_templates.', $operation);
		}
	}

	public function testEventCarriesMessageParametersAndOperation(): void {
		$event = Operation::event(Operation::ADMIN_TEMPLATE_CREATED, 'Admin text template %s was created', ['templateId' => 7]);

		$this->assertSame('Admin text template %s was created', $event->getLogMessage());
		$this->assertSame(['templateId' => 7], $event->getParameters());
		$this->assertFalse($event->getObfuscateParameters());
		if (method_exists($event, 'getOperation')) {
			$this->assertSame(Operation::ADMIN_TEMPLATE_CREATED, $event->getOperation());
		}
	}

	public function testNullParameterBecomesEmptyString(): void {
		$event = Operation::event(Operation::ADMIN_TEMPLATE_DELETED, '%s', ['templateId' => null]);

		$this->assertSame(['templateId' => ''], $event->getParameters());
	}
}
