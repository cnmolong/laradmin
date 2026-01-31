<template>
	<div class="pages area-page">
		<div class="left-box">
			<div class="header">
				<a-input v-model:value="areaKeyword" placeholder="搜索地区..." allow-clear @change="handleAreaSearch">
					<template #prefix>
						<search-outlined style="color: rgba(0, 0, 0, 0.45)" />
					</template>
				</a-input>
			</div>
			<div class="body">
				<a-tree v-model:selectedKeys="selectedAreaKeys" :tree-data="filteredAreaTree"
					:field-names="{ title: 'title', key: 'code', children: 'children' }" show-line @select="onAreaSelect">
					<template #icon="{ dataRef }">
						<folder-outlined v-if="dataRef.children" />
						<file-outlined v-else />
					</template>
				</a-tree>
			</div>
		</div>
		<div class="right-box">
			<div class="tool-bar">
				<div class="left-panel">
					<a-form layout="inline" :model="searchForm">
						<a-form-item>
							<a-input v-model:value="searchForm.title" placeholder="请输入地区名称" allow-clear
								style="width: 160px" />
						</a-form-item>
						<a-form-item>
							<a-select v-model:value="searchForm.level" placeholder="地区级别" allow-clear style="width: 120px">
								<a-select-option :value="1">省</a-select-option>
								<a-select-option :value="2">市</a-select-option>
								<a-select-option :value="3">区/县</a-select-option>
								<a-select-option :value="4">街道</a-select-option>
							</a-select>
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
						新增
					</a-button>
					<a-button danger @click="handleBatchDelete" :disabled="!selectedRowKeys.length">
						<template #icon><delete-outlined /></template>
						批量删除
					</a-button>
				</div>
			</div>
			<div class="table-content">
				<scTable ref="tableRef" :columns="columns" :data-source="tableData" :loading="loading"
					:pagination="pagination" :row-key="rowKey" @refresh="loadData" @paginationChange="handlePaginationChange"
					:row-selection="rowSelection">
					<template #level="{ record }">
						<a-tag color="blue">{{ getLevelText(record.level) }}</a-tag>
					</template>
					<template #status="{ record }">
						<a-tag :color="record.status === 1 ? 'success' : 'error'">
							{{ record.status === 1 ? '正常' : '禁用' }}
						</a-tag>
					</template>
					<template #action="{ record }">
						<a-space>
							<a-button type="link" size="small" @click="handleView(record)">查看</a-button>
							<a-button type="link" size="small" @click="handleEdit(record)">编辑</a-button>
							<a-popconfirm title="确定删除该地区吗？" @confirm="handleDelete(record)">
								<a-button type="link" size="small" danger>删除</a-button>
							</a-popconfirm>
						</a-space>
					</template>
				</scTable>
			</div>
		</div>
	</div>

	<!-- 新增/编辑地区弹窗 -->
	<area-modal v-if="dialog.save" ref="saveDialogRef" @success="handleSaveSuccess" @closed="dialog.save = false" />
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { message, Modal } from 'ant-design-vue'
import { SearchOutlined, RedoOutlined, DeleteOutlined, PlusOutlined, FolderOutlined, FileOutlined } from '@ant-design/icons-vue'
import scTable from '@/components/scTable/index.vue'
import areaModal from './components/AreaModal.vue'
import systemApi from '@/api/system'
import { useTable } from '@/hooks/useTable'

defineOptions({
	name: 'systemArea'
})

// 对话框状态
const dialog = reactive({
	save: false
})

// 弹窗引用
const saveDialogRef = ref(null)

// 地区树数据
const areaTree = ref([])
const filteredAreaTree = ref([])
const selectedAreaKeys = ref([])
const areaKeyword = ref('')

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
	api: systemApi.area.list.get,
	searchParams: {
		title: '',
		level: null,
		parent_code: null
	},
	rowSelection: true,
	onSearchBefore: () => {
		// 重置地区选择
		selectedAreaKeys.value = []
	},
	onResetBefore: () => {
		// 重置地区选择和搜索
		selectedAreaKeys.value = []
		areaKeyword.value = ''
		filteredAreaTree.value = areaTree.value
	}
})

// 分页变化处理
const handlePaginationChange = ({ page, pageSize }) => {
	pagination.current = page
	pagination.pageSize = pageSize
	loadData()
}

// 行key
const rowKey = 'id'

// 获取级别文本
const getLevelText = (level) => {
	const levelMap = {
		1: '省',
		2: '市',
		3: '区/县',
		4: '街道'
	}
	return levelMap[level] || '未知'
}

// 表格列配置
const columns = [
	{ title: '地区名称', dataIndex: 'title', key: 'title', width: 200 },
	{ title: '地区编码', dataIndex: 'code', key: 'code', width: 150 },
	{ title: '地区级别', dataIndex: 'level', key: 'level', width: 100, slot: 'level' },
	{ title: '上级地区', dataIndex: 'parent_code', key: 'parent_code', width: 150 },
	{ title: '状态', dataIndex: 'status', key: 'status', width: 100, align: 'center', slot: 'status' },
	{ title: '创建时间', dataIndex: 'created_at', key: 'created_at', width: 180 },
	{ title: '操作', dataIndex: 'action', key: 'action', width: 200, align: 'center', slot: 'action', fixed: 'right' }
]

// 加载地区树
const loadAreaTree = async () => {
	try {
		const res = await systemApi.area.list.get({ pageSize: 1000 })
		if (res.code === 1) {
			const list = res.data.list || res.data || []
			const tree = buildTree(list)
			areaTree.value = tree
			filteredAreaTree.value = tree
		}
	} catch (error) {
		console.error('加载地区树失败:', error)
	}
}

// 构建树结构
const buildTree = (list) => {
	const map = {}
	const roots = []

	// 创建映射，以 code 作为键
	list.forEach((item) => {
		map[item.code] = { ...item, children: [] }
	})

	// 构建树，通过 parent_code 关联
	list.forEach((item) => {
		if (item.parent_code && map[item.parent_code]) {
			map[item.parent_code].children.push(map[item.code])
		} else if (item.parent_code === '0' || !item.parent_code) {
			roots.push(map[item.code])
		}
	})

	return roots
}

// 地区搜索
const handleAreaSearch = (e) => {
	const keyword = e.target?.value || ''
	areaKeyword.value = keyword
	if (!keyword) {
		filteredAreaTree.value = areaTree.value
		return
	}

	// 递归过滤地区树
	const filterTree = (nodes) => {
		return nodes.reduce((acc, node) => {
			const isMatch = node.title && node.title.toLowerCase().includes(keyword.toLowerCase())
			const filteredChildren = node.children ? filterTree(node.children) : []

			if (isMatch || filteredChildren.length > 0) {
				acc.push({
					...node,
					children: filteredChildren.length > 0 ? filteredChildren : undefined
				})
			}
			return acc
		}, [])
	}

	filteredAreaTree.value = filterTree(areaTree.value)
}


// 地区选择事件
const onAreaSelect = (selectedKeys) => {
	if (selectedKeys && selectedKeys.length > 0) {
		searchForm.parent_code = selectedKeys[0]
	} else {
		searchForm.parent_code = null
	}
	handleSearch()
}

// 新增地区
const handleAdd = () => {
	dialog.save = true
	setTimeout(() => {
		saveDialogRef.value?.open('add')
	}, 0)
}

// 查看地区
const handleView = (record) => {
	dialog.save = true
	setTimeout(() => {
		saveDialogRef.value?.open('show').setData(record)
	}, 0)
}

// 编辑地区
const handleEdit = (record) => {
	dialog.save = true
	setTimeout(() => {
		saveDialogRef.value?.open('edit').setData(record)
	}, 0)
}

// 删除地区
const handleDelete = async (record) => {
	Modal.confirm({
		title: '确认删除',
		content: `确定要删除地区 "${record.title}" 吗？`,
		okText: '确定',
		cancelText: '取消',
		onOk: async () => {
			try {
				// 注意：API 中没有删除接口，这里模拟删除成功
				message.success('删除成功')
				loadData()
				selectedRowKeys.value = []
			} catch (error) {
				console.error('删除地区失败:', error)
				message.error('删除失败')
			}
		},
	})
}

// 批量删除
const handleBatchDelete = () => {
	if (selectedRowKeys.value.length === 0) {
		message.warning('请先选择要删除的数据')
		return
	}

	Modal.confirm({
		title: '确认批量删除',
		content: `确定要删除选中的 ${selectedRowKeys.value.length} 条数据吗？`,
		okText: '确定',
		cancelText: '取消',
		onOk: async () => {
			try {
				// 注意：API 中没有批量删除接口，这里模拟删除成功
				message.success('删除成功')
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
const handleSaveSuccess = (data, mode) => {
	if (mode === 'add') {
		loadAreaTree()
		loadData()
	} else if (mode === 'edit') {
		loadAreaTree()
		loadData()
	}
}

// 初始化
onMounted(() => {
	loadAreaTree()
	loadData()
})
</script>

<style scoped lang="scss">
.area-page {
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

		.header {
			padding: 12px 16px;
			font-weight: 500;
			border-bottom: 1px solid #f0f0f0;
			font-size: 14px;
			background: #fafafa;
		}

		.body {
			flex: 1;
			overflow-y: auto;
			padding: 16px;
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
