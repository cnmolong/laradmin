<template>
	<div class="pages role-page">
		<div class="tool-bar">
			<div class="left-panel">
				<a-form layout="inline" :model="searchForm">
					<a-form-item>
						<a-input v-model:value="searchForm.keyword" placeholder="请输入角色名称" allow-clear
							style="width: 200px" />
					</a-form-item>
					<a-form-item>
						<a-space>
							<a-button type="primary" @click="handleSearch">
								<template #icon><search-outlined /></template>
							</a-button>
							<a-button @click="handleReset">
								<template #icon><redo-outlined /></template>
							</a-button>
						</a-space>
					</a-form-item>
				</a-form>
			</div>
			<div class="right-panel">
				<a-button type="primary" @click="handleAdd">
					<template #icon><plus-outlined /></template>
				</a-button>
				<a-button danger :disabled="selectedRows.length === 0" @click="handleBatchDelete">
					<template #icon><delete-outlined /></template>
				</a-button>
				<a-button :disabled="selectedRows.length !== 1" @click="handlePermission">
					<template #icon><key-outlined /></template>
				</a-button>
			</div>
		</div>
		<div class="table-content">
			<scTable ref="tableRef" :columns="columns" :data-source="tableData" :loading="loading"
				:pagination="pagination" :row-key="rowKey" :row-selection="rowSelection" @refresh="refreshTable"
				@paginationChange="handlePaginationChange" @select="handleSelectChange" @selectAll="handleSelectAll">
				<template #status="{ record }">
					<a-tag :color="record.status === 1 ? 'success' : 'error'">
						{{ record.status === 1 ? '正常' : '禁用' }}
					</a-tag>
				</template>
				<template #action="{ record }">
					<a-space>
						<a-button type="link" size="small" @click="handleView(record)">查看</a-button>
						<a-button type="link" size="small" @click="handleEdit(record)">编辑</a-button>
						<a-popconfirm title="确定删除该角色吗？" @confirm="handleDelete(record)">
							<a-button type="link" size="small" danger>删除</a-button>
						</a-popconfirm>
					</a-space>
				</template>
			</scTable>
		</div>
	</div>

	<!-- 新增/编辑角色弹窗 -->
	<save-dialog v-if="dialog.save" ref="saveDialogRef" @success="handleSaveSuccess" @closed="dialog.save = false" />

	<!-- 权限设置弹窗 -->
	<permission-dialog v-if="dialog.permission" ref="permissionDialogRef" @success="permissionSuccess"
		@closed="dialog.permission = false" />
</template>

<script setup>
import { ref, reactive } from 'vue'
import { message, Modal } from 'ant-design-vue'
import scTable from '@/components/scTable/index.vue'
import saveDialog from './save.vue'
import permissionDialog from './permission.vue'
import authApi from '@/api/auth'
import { useTable } from '@/hooks/useTable'

defineOptions({
	name: 'authRole'
})

// 使用useTable hooks
const {
	tableRef,
	searchForm,
	tableData,
	loading,
	pagination,
	selectedRows,
	rowSelection,
	handleSearch,
	handleReset,
	handlePaginationChange,
	handleSelectChange,
	handleSelectAll,
	refreshTable
} = useTable({
	api: authApi.role.list.get,
	searchForm: {
		keyword: ''
	},
	columns: [],
	needPagination: true,
	needSelection: true
})

// 对话框状态
const dialog = reactive({
	save: false,
	permission: false
})

// 弹窗引用
const saveDialogRef = ref(null)
const permissionDialogRef = ref(null)

// 行key
const rowKey = 'id'

// 表格列配置
const columns = [
	{ title: 'ID', dataIndex: 'id', key: 'id', width: 80, align: 'center' },
	{ title: '角色名称', dataIndex: 'title', key: 'title', width: 200 },
	{ title: '别名', dataIndex: 'name', key: 'name', width: 200 },
	{ title: '排序', dataIndex: 'sort', key: 'sort', width: 100, align: 'center' },
	{ title: '状态', dataIndex: 'status', key: 'status', width: 100, align: 'center', slot: 'status' },
	{ title: '操作', dataIndex: 'action', key: 'action', width: 200, align: 'center', slot: 'action', fixed: 'right' }
]


// 新增角色
const handleAdd = () => {
	dialog.save = true
	setTimeout(() => {
		saveDialogRef.value?.open('add')
	}, 0)
}

// 查看角色
const handleView = (record) => {
	dialog.save = true
	setTimeout(() => {
		saveDialogRef.value?.open('show').setData(record)
	}, 0)
}

// 编辑角色
const handleEdit = (record) => {
	dialog.save = true
	setTimeout(() => {
		saveDialogRef.value?.open('edit').setData(record)
	}, 0)
}

// 删除角色
const handleDelete = async (record) => {
	try {
		const res = await authApi.role.delete.post({ id: record.id })
		if (res.code === 1) {
			message.success('删除成功')
			refreshTable()
		} else {
			message.error(res.message || '删除失败')
		}
	} catch (error) {
		console.error('删除角色失败:', error)
		message.error('删除失败')
	}
}

// 批量删除
const handleBatchDelete = () => {
	if (selectedRows.value.length === 0) {
		message.warning('请选择要删除的角色')
		return
	}

	Modal.confirm({
		title: '确认删除',
		content: `确定删除选中的 ${selectedRows.value.length} 个角色吗？`,
		okText: '确定',
		cancelText: '取消',
		okType: 'danger',
		onOk: async () => {
			try {
				const ids = selectedRows.value.map(item => item.id)
				const res = await authApi.role.delete.post({ ids })
				if (res.code === 1) {
					message.success('删除成功')
					selectedRows.value = []
					refreshTable()
				} else {
					message.error(res.message || '删除失败')
				}
			} catch (error) {
				console.error('批量删除角色失败:', error)
				message.error('删除失败')
			}
		}
	})
}

// 权限设置
const handlePermission = () => {
	if (selectedRows.value.length !== 1) {
		message.error('请选择一个角色进行权限设置')
		return
	}
	dialog.permission = true
	setTimeout(() => {
		permissionDialogRef.value?.open().setData(selectedRows.value[0])
	}, 0)
}

// 保存成功回调
const handleSaveSuccess = () => {
	refreshTable()
}

// 权限设置成功回调
const permissionSuccess = () => {
	refreshTable()
}
</script>

<style scoped lang="scss">
.role-page {
	display: flex;
	flex-direction: column;
	height: 100%;
	padding: 0;

	.table-content {
		flex: 1;
		overflow: hidden;
	}
}
</style>
