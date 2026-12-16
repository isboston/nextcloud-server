/*!
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

import type { AxiosResponse } from '@nextcloud/axios'
import type { IView } from '@nextcloud/files'
import type { IStorage } from '../types.ts'

import { Folder, Permission } from '@nextcloud/files'
import { expect, test, vi } from 'vitest'
import { getStatus } from '../services/externalStorage.ts'
import { StorageStatus } from '../types.ts'
import { action } from './inlineStorageCheckAction.ts'

vi.mock('../services/externalStorage.ts')

test('renders no inline status after a successful storage check', async () => {
	const storage = new Folder({
		id: 1,
		source: 'https://cloud.domain.com/remote.php/dav/files/admin/Foo/',
		owner: 'admin',
		root: '/files/admin',
		permissions: Permission.ALL,
	})
	vi.mocked(getStatus).mockResolvedValue({ data: { status: StorageStatus.Success } } as AxiosResponse<IStorage>)

	const result = await action.renderInline!({
		nodes: [storage],
		view: { id: 'extstoragemounts' } as IView,
		folder: {} as Folder,
		contents: [],
	})

	expect(result).toBeNull()
})
