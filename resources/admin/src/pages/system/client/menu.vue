<template>
	<a-drawer :title="detail.title + '菜单'" :open="visible" width="80%" :destroy-on-close="true"
		:mask-closable="false" @close="handleClose">
		<div class="menu-drawer">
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
							<a-input v-model:value="searchForm.title" placeholder="请输入名称" allow-clear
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
			</div>
			<div class="table-content">
				<scTable ref="tableRef" :columns="columns" :data-source="tableData" :loading="loading"
					:pagination="pagination" :row-key="rowKey" @refresh="loadData" @paginationChange="handlePaginationChange"
					:row-selection="rowSelection">
					<template #client="{ record }">
						{{ record.client?.title || '-' }}
					</template>
					<template #action="{ record }">
						<a-space>
							<a-button type="link" size="small" @click="handleView(record)">查看</a-button>
							<a-button type="link" size="small" @click="handleEdit(record)">编辑</a-button>
							<a-popconfirm title="确定删除吗？" @confirm="handleDelete(record)">
								<a-button type="link" size="small" danger>删除</a-button>
							</a-popconfirm>
						</a-space>
					</template>
				</scTable>
			</div>
		</div>
	</a-drawer>

	<!-- 菜单表单弹窗 -->
	<menu-form-dialog v-if="dialog.form" ref="formDialogRef" @success="handleFormSuccess"
		@closed="dialog.form = false" />
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { message, Modal } from 'ant-design-vue'
import { SearchOutlined, RedoOutlined, DeleteOutlined, PlusOutlined } from '@ant-design/icons-vue'
import scTable from '@/components/scTable/index.vue'
import menuFormDialog from './menuform.vue'
import systemApi from '@/api/system'

const emit = defineEmits(['closed'])

const visible = ref(false)
const detail = ref({})

// 对话框状态
const dialog = reactive({
	form: false
})

// 弹窗引用
const formDialogRef = ref(null)

// 选中的行
const selectedRowKeys = ref([])

// 行选择配置
const rowSelection = computed(() => ({
	selectedRowKeys: selectedRowKeys.value,
	onChange: (selectedKeys) => {
		selectedRowKeys.value = selectedKeys
	},
}))

// 搜索表单
const searchForm = reactive({
	title: '',
	client_id: null
})

// 表格数据
const tableData = ref([])
const loading = ref(false)

// 分页配置
const pagination = reactive({
	current: 1,
	pageSize: 20,
	total: 0,
	showSizeChanger: true,
	showTotal: (total) => `共 ${total} 条`,
	pageSizeOptions: ['20', '50', '100', '200']
})

// 行key
const rowKey = 'id'

// 表格列配置
const columns = [
	{ title: 'ID', dataIndex: 'id', key: 'id', width: 80 },
	{ title: '名称', dataIndex: 'title', key: 'title', width: 200 },
	{ title: '所属客户端', dataIndex: 'client', key: 'client', width: 180, slot: 'client' },
	{ title: '链接', dataIndex: 'url', key: 'url', width: 260 },
	{ title: '排序', dataIndex: 'sort', key: 'sort', width: 80 },
	{ title: '添加时间', dataIndex: 'created_at', key: 'created_at', width: 180 },
	{ title: '更新时间', dataIndex: 'updated_at', key: 'updated_at', width: 180 },
	{ title: '操作', dataIndex: 'action', key: 'action', width: 180, align: 'center', slot: 'action', fixed: 'right' }
]

// 显示抽屉
const open = () => {
	visible.value = true
	return {
		setData,
		open,
		close
	}
}

// 关闭抽屉
const close = () => {
	visible.value = false
}

// 处理关闭
const handleClose = () => {
	emit('closed')
	visible.value = false
}

// 设置数据
const setData = (data) => {
	detail.value = data
	searchForm.client_id = data.id
	loadData()
}

// 加载菜单列表数据
const loadData = async () => {
	loading.value = true
	try {
		const params = {
			page: pagination.current,
			limit: pagination.pageSize,
			client_id: searchForm.client_id,
			title: searchForm.title,
			is_tree: 0
		}
		const res = await systemApi.client.menu.list.get(params)
		if (res.code === 1) {
			tableData.value = res.data?.data || []
			pagination.total = res.data?.total || 0
		} else {
			message.error(res.message || '加载数据失败')
		}
	} catch (error) {
		console.error('加载菜单列表失败:', error)
		message.error('加载数据失败')
	} finally {
		loading.value = false
	}
}

// 分页变化处理
const handlePaginationChange = ({ page, pageSize }) => {
	pagination.current = page
	pagination.pageSize = pageSize
	loadData()
}

// 搜索
const handleSearch = () => {
	pagination.current = 1
	loadData()
}

// 重置
const handleReset = () => {
	searchForm.title = ''
	pagination.current = 1
	loadData()
}

// 新增菜单
const handleAdd = () => {
	dialog.form = true
	setTimeout(() => {
		formDialogRef.value?.open('add').setData({ client_id: detail.value.id })
	}, 0)
}

// 查看菜单
const handleView = (record) => {
	dialog.form = true
	setTimeout(() => {
		formDialogRef.value?.open('show').setData(record)
	}, 0)
}

// 编辑菜单
const handleEdit = (record) => {
	dialog.form = true
	setTimeout(() => {
		formDialogRef.value?.open('edit').setData(record)
	}, 0)
}

// 删除菜单
const handleDelete = async (record) => {
	try {
		const res = await systemApi.client.menu.delete.post({ id: record.id })
		if (res.code === 1) {
			message.success('删除成功')
			loadData()
			selectedRowKeys.value = []
		} else {
			message.error(res.message || '删除失败')
		}
	} catch (error) {
		console.error('删除菜单失败:', error)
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
				const promises = selectedRowKeys.value.map(id => systemApi.client.menu.delete.post({ id }))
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

// 表单成功回调
const handleFormSuccess = () => {
	loadData()
}

// 暴露方法给父组件
defineExpose({
	open,
	setData,
	close
})
</script>

<style scoped lang="scss">
.menu-drawer {
	display: flex;
	flex-direction: column;
	height: 100%;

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
		background: #f5f5f5;
		padding: 16px;
	}
}
</style>
