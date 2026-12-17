<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\IntegrationGrist\AuditLog;

/**
 * Admin audit log operations of the app.
 */
enum Operation: string {
	case AccountConnected = 'integration_grist.account.connected';
	case AccountDisconnected = 'integration_grist.account.disconnected';
}
