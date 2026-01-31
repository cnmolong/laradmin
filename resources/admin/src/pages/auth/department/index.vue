<template>
	<div class="pages department-page">
		<div class="tool-bar">
			<div class="left-panel">
				<a-form layout="inline" :model="searchForm">
					<a-form-item>
						<a-input v-model:value="searchForm.keyword" placeholder="请输入部门名称" allow-clear style="width: 200px" />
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
			</div>
		</div>
		<div class="table-content">
			<scTable ref="tableRef" :columns="columns" :data-source="tableData" :loading="loading" :pagination="false"
				:row-key="rowKey" :row-selection="rowSelection" @refresh="refreshTable" @select="handleSelectChange"
				@selectAll="handleSelectAll">
				<template #action="{ record }">
					<a-space>
						<a-button type="link" size="small" @click="handleView(record)">查看</a-button>
						<a-button type="link" size="small" @click="handleEdit(record)">编辑</a-button>
						<a-popconfirm title="确定删除该部门吗？" @confirm="handleDelete(record)">
							<a-button type="link" size="small" danger>删除</a-button>
						</a-popconfirm>
					</a-space>
				</template>
			</scTable>
		</div>
	</div>

	<!-- 新增/编辑部门弹窗 -->
	<save-dialog v-if="dialog.save" ref="saveDialogRef" @success="handleSaveSuccess" @closed="dialog.save = false" />
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { message, Modal } from 'ant-design-vue'
import scTable from '@/components/scTable/index.vue'
import saveDialog from './save.vue'
import authApi from '@/api/auth'
import { useTable } from '@/hooks/useTable'

defineOptions({
	name: 'authDepartment'
})

// 使用useTable hooks
const {
	tableRef,
	searchForm,
	tableData,
	loading,
	selectedRows,
	rowSelection,
	handleSearch,
	handleReset,
	handleSelectChange,
	handleSelectAll,
	refreshTable
} = useTable({
	api: authApi.department.list.get,
	searchForm: {
		keyword: ''
	},
	columns: [],
	needPagination: false,
	needSelection: true,
	immediateLoad: false
})

// 对话框状态
const dialog = reactive({
	save: false
})

// 弹窗引用
const saveDialogRef = ref(null)

// 行key
const rowKey = 'id'

// 表格列配置
const columns = [
	{ title: '#', dataIndex: '_index', key: '_index', width: 60, align: 'center' },
	{ title: '部门名称', dataIndex: 'title', key: 'title', width: 300 },
	{ title: '部门标识', dataIndex: 'name', key: 'name', width: 200 },
	{ title: '排序', dataIndex: 'sort', key: 'sort', width: 100, align: 'center' },
	{ title: '操作', dataIndex: 'action', key: 'action', width: 220, align: 'center', slot: 'action', fixed: 'right' }
]


// 新增部门
const handleAdd = () => {
	dialog.save = true
	setTimeout(() => {
		saveDialogRef.value?.open('add')
	}, 0)
}

// 查看部门
const handleView = (record) => {
	dialog.save = true
	setTimeout(() => {
		saveDialogRef.value?.open('show').setData(record)
	}, 0)
}

// 编辑部门
const handleEdit = (record) => {
	dialog.save = true
	setTimeout(() => {
		saveDialogRef.value?.open('edit').setData(record)
	}, 0)
}

// 删除部门
const handleDelete = async (record) => {
	try {
		const res = await authApi.department.delete.post({ id: record.id })
		if (res.code === 1) {
			message.success('删除成功')
			refreshTable()
		} else {
			message.error(res.message || '删除失败')
		}
	} catch (error) {
		console.error('删除部门失败:', error)
		message.error('删除失败')
	}
}

// 批量删除
const handleBatchDelete = () => {
	if (selectedRows.value.length === 0) {
		message.warning('请选择要删除的部门')
		return
	}

	Modal.confirm({
		title: '确认删除',
		content: `确定删除选中的 ${selectedRows.value.length} 个部门吗？如果删除项中含有子集将会被一并删除`,
		okText: '确定',
		cancelText: '取消',
		okType: 'danger',
		onOk: async () => {
			try {
				const ids = selectedRows.value.map(item => item.id)
				const res = await authApi.department.delete.post({ ids })
				if (res.code === 1) {
					message.success('删除成功')
					selectedRows.value = []
					refreshTable()
				} else {
					message.error(res.message || '删除失败')
				}
			} catch (error) {
				console.error('批量删除部门失败:', error)
				message.error('删除失败')
			}
		}
	})
}

// 保存成功回调
const handleSaveSuccess = () => {
	refreshTable()
}

// 初始化
onMounted(() => {
	refreshTable()
})
</script>

<style scoped lang="scss">
.department-page {
	display: flex;
	flex-direction: column;
	height: 100%;
	padding: 0;

	.table-content {
		flex: 1;
		overflow: hidden;
		background: #f5f5f5;
	}
}
</style>
