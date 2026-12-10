<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\TextTemplates\AuditLog;

use OCP\Log\Audit\CriticalActionPerformedEvent;

/**
 * Operations written to the admin audit log.
 */
final class Operation {
	public const ADMIN_TEMPLATE_CREATED = 'text_templates.admin_template.created';
	public const ADMIN_TEMPLATE_UPDATED = 'text_templates.admin_template.updated';
	public const ADMIN_TEMPLATE_DELETED = 'text_templates.admin_template.deleted';

	/**
	 * Builds the audit event; the operation is attached on servers whose event supports it (Nextcloud 36+).
	 * Null parameters are logged as empty strings, as admin_audit drops entries with null parameters.
	 *
	 * @param self::* $operation
	 * @param array<string, string|int|null> $parameters named scalar parameters
	 */
	public static function event(string $operation, string $message, array $parameters = []): CriticalActionPerformedEvent {
		$parameters = array_map(static fn (string|int|null $value): string|int => $value ?? '', $parameters);
		$arguments = [$message, $parameters, false];
		if (method_exists(CriticalActionPerformedEvent::class, 'getOperation')) {
			$arguments[] = $operation;
		}
		return new CriticalActionPerformedEvent(...$arguments);
	}
}
