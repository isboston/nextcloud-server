<?php

declare(strict_types=1);
/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Files_Trashbin\Tests\Sabre;

use OCA\Files_Trashbin\Sabre\TrashFile;
use OCA\Files_Trashbin\Sabre\TrashFolderFile;
use OCA\Files_Trashbin\Trash\ITrashItem;
use OCA\Files_Trashbin\Trash\ITrashManager;
use OCP\Files\NotFoundException;
use OCP\Files\Storage\IStorage;
use PHPUnit\Framework\Attributes\DataProvider;
use Sabre\DAV\Exception\NotFound;
use Test\TestCase;

class TrashFileTest extends TestCase {
	public function testGetPreservesDirectoryForLongFilename(): void {
		$name = str_repeat('я', 115) . '.txt';
		$directory = 'files_trashbin/files/';
		$stream = fopen('php://memory', 'rb');
		$storage = $this->createMock(IStorage::class);
		$storage->expects(self::once())->method('fopen')
			->with($directory . $name . '.d1700000000', 'rb')
			->willReturn($stream);
		$item = $this->createStub(ITrashItem::class);
		$item->method('getStorage')->willReturn($storage);
		$item->method('getInternalPath')->willReturn($directory . $name);
		$item->method('getName')->willReturn($name);
		$item->method('getDeletedTime')->willReturn(1700000000);

		$file = new TrashFile($this->createStub(ITrashManager::class), $item);
		self::assertSame($stream, $file->get());
		fclose($stream);
	}

	public static function trashFileClasses(): array {
		return [[TrashFile::class], [TrashFolderFile::class]];
	}

	#[DataProvider('trashFileClasses')]
	public function testGetMissingFileThrowsNotFound(string $class): void {
		$storage = $this->createStub(IStorage::class);
		$storage->method('fopen')->willReturn(false);
		$item = $this->createStub(ITrashItem::class);
		$item->method('getStorage')->willReturn($storage);
		$item->method('getInternalPath')->willReturn('files_trashbin/files/missing.txt');
		$item->method('getName')->willReturn('missing.txt');
		$item->method('getDeletedTime')->willReturn(1700000000);

		$this->expectException(NotFound::class);
		(new $class($this->createStub(ITrashManager::class), $item))->get();
	}

	public function testRestoreMissingItemIsNotFound(): void {
		$item = $this->createMock(ITrashItem::class);
		$trashManager = $this->createMock(ITrashManager::class);
		$trashManager->method('restoreItem')
			->with($item)
			->willThrowException(new NotFoundException('gone'));

		$this->expectException(NotFound::class);
		(new TrashFile($trashManager, $item))->restore();
	}
}
