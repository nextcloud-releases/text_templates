<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\TextTemplates\AuditLog;

/**
 * Operations written to the admin audit log.
 */

enum Operation: string {
	case AdminTemplateCreated = 'text_templates.admin_template.created';
	case AdminTemplateUpdated = 'text_templates.admin_template.updated';
	case AdminTemplateDeleted = 'text_templates.admin_template.deleted';

}
