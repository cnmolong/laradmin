<template>
	<div class="pages log-page">
		<div class="left-box">
			<a-card>
				<a-tree v-model:selectedKeys="selectedKeys" show-line switcher-icon default-expand-all
					:tree-data="treeData" @select="onSelect">
					<template #icon="{ dataRef }">
						<folder-outlined v-if="dataRef.children" />
						<file-outlined v-else />
					</template>
				</a-tree>
			</a-card>
		</div>
		<div class="right-box">
			<div class="tool-bar">
			<div class="left-panel">
				<a-form layout="inline" :model="searchForm">
					<a-form-item>
						<a-input v-model:value="searchForm.title" placeholder="请输入请求名称" allow-clear
							style="width: 160px" />
					</a-form-item>
					<a-form-item>
						<a-range-picker v-model:value="searchForm.created_at" :placeholder="['开始时间', '结束时间']"
							show-time format="YYYY-MM-DD HH:mm:ss" value-format="YYYY-MM-DD HH:mm:ss" style="width: 340px" />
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
					<a-button danger @click="handleClearLog" :disabled="!selectedRowKeys.length">
						<template #icon><delete-outlined /></template>
						清空日志
					</a-button>
				</div>
			</div>
			<div class="table-content">
				<scTable ref="tableRef" :columns="columns" :data-source="tableData" :loading="loading"
					:pagination="pagination" :row-key="rowKey" @refresh="refreshTable" @paginationChange="handlePaginationChange"
					:row-selection="rowSelection">
					<template #method="{ record }">
						<a-tag :color="getMethodColor(record.method)">{{ record.method }}</a-tag>
					</template>
					<template #action="{ record }">
						<a-space>
							<a-button type="link" size="small" @click="handleView(record)">查看</a-button>
							<a-popconfirm title="确定删除该日志吗？" @confirm="handleDelete(record)">
								<a-button type="link" size="small" danger>删除</a-button>
							</a-popconfirm>
						</a-space>
					</template>
				</scTable>
			</div>
		</div>
	</div>

	<!-- 日志详情弹窗 -->
	<log-info-dialog v-if="dialog.info" ref="infoDialogRef" @closed="dialog.info = false" />
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { message, Modal } from 'ant-design-vue'
import { SearchOutlined, RedoOutlined, DeleteOutlined, FolderOutlined, FileOutlined } from '@ant-design/icons-vue'
import scTable from '@/components/scTable/index.vue'
import logInfoDialog from './info.vue'
import systemApi from '@/api/system'
import { useTable } from '@/hooks/useTable'

defineOptions({
	name: 'systemLog'
})

// 使用useTable hooks
const {
	tableRef,
	searchForm,
	tableData,
	loading,
	pagination,
	selectedRowKeys,
	rowSelection,
	handleSearch,
	handleReset,
	handlePaginationChange,
	refreshTable
} = useTable({
	api: systemApi.log.list.get,
	searchForm: {
		title: '',
		method: null,
		status: null,
		created_at: []
	},
	columns: [],
	needPagination: true,
	needSelection: true,
	immediateLoad: false
})

// 对话框状态
const dialog = reactive({
	info: false
})

// 弹窗引用
const infoDialogRef = ref(null)


// 树数据
const treeData = ref([
	{
		title: '请求分类',
		key: 'request',
		children: [
			{ title: 'GET请求', key: 'get' },
			{ title: 'POST请求', key: 'post' },
			{ title: 'PUT请求', key: 'put' },
			{ title: 'DELETE请求', key: 'delete' }
		]
	},
	{
		title: '响应状态',
		key: 'response',
		children: [
			{ title: '成功 (2xx)', key: 'success' },
			{ title: '重定向 (3xx)', key: 'redirect' },
			{ title: '客户端错误 (4xx)', key: 'client_error' },
			{ title: '服务器错误 (5xx)', key: 'server_error' }
		]
	}
])

// 选中的树节点
const selectedKeys = ref([])

// 行key
const rowKey = 'id'

// 获取请求方法颜色
const getMethodColor = (method) => {
	const colorMap = {
		'GET': 'green',
		'POST': 'blue',
		'PUT': 'orange',
		'DELETE': 'red'
	}
	return colorMap[method] || 'default'
}

// 表格列配置
const columns = [
	{ title: 'ID', dataIndex: 'id', key: 'id', width: 80 },
	{ title: '请求名称', dataIndex: 'title', key: 'title', width: 200 },
	{ title: '请求类型', dataIndex: 'method', key: 'method', width: 100, slot: 'method' },
	{ title: '请求地址', dataIndex: 'url', key: 'url', ellipsis: true },
	{ title: '状态码', dataIndex: 'status', key: 'status', width: 100 },
	{ title: '客户端IP', dataIndex: 'client_ip', key: 'client_ip', width: 140 },
	{ title: '请求时间', dataIndex: 'created_at', key: 'created_at', width: 180 },
	{ title: '操作', dataIndex: 'action', key: 'action', width: 150, align: 'center', slot: 'action', fixed: 'right' }
]


// 树节点选择事件
const onSelect = (selectedKeys, info) => {
	const key = selectedKeys[0]
	if (key) {
		// 根据选中的树节点过滤数据
		if (['get', 'post', 'put', 'delete'].includes(key)) {
			searchForm.method = key.toUpperCase()
		} else if (['success', 'redirect', 'client_error', 'server_error'].includes(key)) {
			const statusMap = {
				'success': '2xx',
				'redirect': '3xx',
				'client_error': '4xx',
				'server_error': '5xx'
			}
			searchForm.status = statusMap[key]
		} else {
			searchForm.method = null
			searchForm.status = null
		}
		pagination.current = 1
		refreshTable()
	}
}

// 查看日志详情
const handleView = (record) => {
	dialog.info = true
	setTimeout(() => {
		infoDialogRef.value?.open().setData(record)
	}, 0)
}

// 删除日志
const handleDelete = async (record) => {
	try {
		const res = await systemApi.log.delete.post({ id: record.id })
		if (res.code === 1) {
			message.success('删除成功')
			refreshTable()
			selectedRowKeys.value = []
		} else {
			message.error(res.message || '删除失败')
		}
	} catch (error) {
		console.error('删除日志失败:', error)
		message.error('删除失败')
	}
}

// 清空日志
const handleClearLog = () => {
	if (selectedRowKeys.value.length === 0) {
		message.warning('请先选择要删除的日志')
		return
	}

	Modal.confirm({
		title: '确认清空日志',
		content: `确定要删除选中的 ${selectedRowKeys.value.length} 条日志吗？`,
		okText: '确定',
		cancelText: '取消',
		onOk: async () => {
			try {
				// 批量删除
				const promises = selectedRowKeys.value.map(id => systemApi.log.delete.post({ id }))
				await Promise.all(promises)
				message.success('清空成功')
				selectedRowKeys.value = []
				refreshTable()
			} catch (error) {
				console.error('清空日志失败:', error)
				message.error('清空失败')
			}
		},
	})
}

// 初始化
onMounted(() => {
	refreshTable()
})
</script>

<style scoped lang="scss">
.log-page {
	display: flex;
	flex-direction: row;
	height: 100%;
	padding: 0;

	.left-box {
		width: 260px;
		border-right: 1px solid #f0f0f0;
		display: flex;
		flex-direction: column;
		background: #fff;
		overflow: hidden;

		:deep(.ant-card) {
			height: 100%;
			border: none;
			border-radius: 0;

			.ant-card-body {
				height: 100%;
				overflow-y: auto;
			}
		}
	}

	.right-box {
		flex: 1;
		display: flex;
		flex-direction: column;
		overflow: hidden;

		.table-content {
			flex: 1;
			overflow: hidden;
			background: #f5f5f5;
		}
	}
}
</style>
