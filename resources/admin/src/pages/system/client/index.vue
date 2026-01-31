<template>
	<div class="pages client-page">
		<div class="tool-bar">
			<div class="left-panel">
				<a-button type="primary" @click="handleAdd">
					<template #icon><plus-outlined /></template>
					新增
				</a-button>
				<a-button danger @click="handleBatchDelete" :disabled="!selectedRowKeys.length">
					<template #icon><delete-outlined /></template>
					批量删除
				</a-button>
			</div>
			<div class="right-panel">
				<a-form layout="inline" :model="searchForm">
					<a-form-item>
						<a-input v-model:value="searchForm.title" placeholder="请输入名称" allow-clear style="width: 200px" />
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
		</div>
		<div class="table-content">
			<scTable ref="tableRef" :columns="columns" :data-source="tableData" :loading="loading"
				:pagination="pagination" :row-key="rowKey" @refresh="loadData" @paginationChange="handlePaginationChange"
				:row-selection="rowSelection">
				<template #action="{ record }">
					<a-space>
						<a-button type="link" size="small" @click="handleView(record)">查看</a-button>
						<a-button type="link" size="small" @click="handleEdit(record)">编辑</a-button>
						<a-button type="link" size="small" @click="handleMenu(record)">菜单</a-button>
						<a-popconfirm title="确定删除吗？" @confirm="handleDelete(record)">
							<a-button type="link" size="small" danger>删除</a-button>
						</a-popconfirm>
					</a-space>
				</template>
			</scTable>
		</div>
	</div>

	<!-- 新增/编辑客户端弹窗 -->
	<save-dialog v-if="dialog.save" ref="saveDialogRef" @success="handleSaveSuccess" @closed="dialog.save = false" />

	<!-- 菜单管理抽屉 -->
	<menu-drawer v-if="dialog.menu" ref="menuDrawerRef" @closed="dialog.menu = false" />
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { message, Modal } from 'ant-design-vue'
import { SearchOutlined, RedoOutlined, DeleteOutlined, PlusOutlined } from '@ant-design/icons-vue'
import scTable from '@/components/scTable/index.vue'
import saveDialog from './save.vue'
import menuDrawer from './menu.vue'
import systemApi from '@/api/system'
import { useTable } from '@/hooks/useTable'

defineOptions({
	name: 'systemClient'
})

// 对话框状态
const dialog = reactive({
	save: false,
	menu: false
})

// 弹窗引用
const saveDialogRef = ref(null)
const menuDrawerRef = ref(null)

// 使用useTable hooks
const {
	tableRef,
	searchForm,
	tableData,
	loading,
	pagination,
	rowSelection,
	selectedRowKeys,
	handleSearch,
	handleReset,
	loadData
} = useTable({
	api: systemApi.client.list.get,
	searchParams: {
		title: ''
	},
	rowSelection: true
})

// 行key
const rowKey = 'id'

// 表格列配置
const columns = [
	{ title: 'ID', dataIndex: 'id', key: 'id', width: 80 },
	{ title: '名称', dataIndex: 'title', key: 'title', width: 200 },
	{ title: '客户端ID', dataIndex: 'app_id', key: 'app_id', width: 200 },
	{ title: '客户端Secret', dataIndex: 'secret', key: 'secret', width: 300 },
	{ title: '添加时间', dataIndex: 'created_at', key: 'created_at', width: 180 },
	{ title: '更新时间', dataIndex: 'updated_at', key: 'updated_at', width: 180 },
	{ title: '操作', dataIndex: 'action', key: 'action', width: 220, align: 'center', slot: 'action', fixed: 'right' }
]

// 分页变化处理
const handlePaginationChange = ({ page, pageSize }) => {
	pagination.current = page
	pagination.pageSize = pageSize
	loadData()
}

// 新增客户端
const handleAdd = () => {
	dialog.save = true
	setTimeout(() => {
		saveDialogRef.value?.open('add').setData({})
	}, 0)
}

// 查看客户端
const handleView = (record) => {
	dialog.save = true
	setTimeout(() => {
		saveDialogRef.value?.open('show').setData(record)
	}, 0)
}

// 编辑客户端
const handleEdit = (record) => {
	dialog.save = true
	setTimeout(() => {
		saveDialogRef.value?.open('edit').setData(record)
	}, 0)
}

// 菜单管理
const handleMenu = (record) => {
	dialog.menu = true
	setTimeout(() => {
		menuDrawerRef.value?.open().setData(record)
	}, 0)
}

// 删除客户端
const handleDelete = async (record) => {
	try {
		const res = await systemApi.client.delete.post({ id: record.id })
		if (res.code === 1) {
			message.success('删除成功')
			loadData()
			selectedRowKeys.value = []
		} else {
			message.error(res.message || '删除失败')
		}
	} catch (error) {
		console.error('删除客户端失败:', error)
		message.error('删除失败')
	}
}

// 批量删除
const handleBatchDelete = () => {
	if (selectedRowKeys.value.length === 0) {
		message.warning('请先选择要删除的数据')
		return
	}

	Modal.confirm({
		title: '确认批量删除',
		content: `确定要删除选中的 ${selectedRowKeys.value.length} 项吗？`,
		okText: '确定',
		cancelText: '取消',
		onOk: async () => {
			try {
				const promises = selectedRowKeys.value.map(id => systemApi.client.delete.post({ id }))
				await Promise.all(promises)
				message.success('操作成功')
				selectedRowKeys.value = []
				loadData()
			} catch (error) {
				console.error('批量删除失败:', error)
				message.error('删除失败')
			}
		},
	})
}

// 保存成功回调
const handleSaveSuccess = () => {
	loadData()
}

// 初始化
onMounted(() => {
	loadData()
})
</script>

<style scoped lang="scss">
.client-page {
	display: flex;
	flex-direction: column;
	height: 100%;
	padding: 0;

	.tool-bar {
		padding: 16px;
		background: #fff;
		border-bottom: 1px solid #f0f0f0;
		display: flex;
		justify-content: space-between;
		align-items: center;

		.left-panel {
			display: flex;
			gap: 8px;
		}

		.right-panel {
			display: flex;
		}
	}

	.table-content {
		flex: 1;
		overflow: hidden;
	}
}
</style>
