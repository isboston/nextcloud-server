<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2018 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files_Trashbin\Sabre;

use OCP\Files\ForbiddenException;
use Sabre\DAV\Exception\Forbidden;
use Sabre\DAV\Exception\NotFound;
use Sabre\DAV\IFile;

abstract class AbstractTrashFile extends AbstractTrash implements IFile, ITrash {
	/** @return resource */
	protected function openFile(string $path) {
		try {
			$stream = $this->data->getStorage()->fopen($path, 'rb');
		} catch (ForbiddenException) {
			throw new Forbidden();
		}
		if ($stream === false) {
			throw new NotFound();
		}
		return $stream;
	}

	#[\Override]
	public function put($data) {
		throw new Forbidden();
	}

	#[\Override]
	public function setName($name) {
		throw new Forbidden();
	}
}
