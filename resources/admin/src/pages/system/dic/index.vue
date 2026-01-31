<template>
	<div class="pages dic-page">
		<div class="left-box">
			<div class="header">
				<a-input v-model:value="dicFilterText" placeholder="搜索字典..." allow-clear @change="handleDicSearch">
					<template #prefix>
						<search-outlined style="color: rgba(0, 0, 0, 0.45)" />
					</template>
				</a-input>
			</div>
			<div class="body">
				<a-tree v-model:selectedKeys="selectedDicKeys" :tree-data="filteredDicList"
					:field-names="{ title: 'title', key: 'id', children: 'children' }" show-line @select="onDicSelect">
					<template #title="{ title, name }">
						<div class="custom-tree-node">
							<span class="label">{{ title }}</span>
							<span class="code">{{ name }}</span>
						</div>
					</template>
					<template #icon="{ dataRef }">
						<folder-outlined v-if="dataRef.children" />
						<file-outlined v-else />
					</template>
				</a-tree>
			</div>
			<div class="footer">
				<a-button type="primary" @click="addDic" block>
					<template #icon><plus-outlined /></template>
					字典分类
				</a-button>
			</div>
		</div>
		<div class="right-box">
			<div class="tool-bar">
				<div class="left-panel">
					<a-button type="primary" @click="addInfo">
						<template #icon><plus-outlined /></template>
						新增项
					</a-button>
					<a-button danger @click="batchDel" :disabled="!selectedRowKeys.length">
						<template #icon><delete-outlined /></template>
						批量删除
					</a-button>
				</div>
			</div>
			<div class="table-content">
				<scTable ref="tableRef" :columns="columns" :data-source="tableData" :loading="loading"
					:pagination="pagination" :row-key="rowKey" @refresh="loadData" @paginationChange="handlePaginationChange"
					:row-selection="rowSelection">
					<template #status="{ record }">
						<a-tag :color="record.status === 1 ? 'success' : 'default'">
							{{ record.status === 1 ? '是' : '否' }}
						</a-tag>
					</template>
					<template #action="{ record }">
						<a-space>
							<a-button type="link" size="small" @click="tableEdit(record)">编辑</a-button>
							<a-popconfirm title="确定删除吗？" @confirm="tableDel(record)">
								<a-button type="link" size="small" danger>删除</a-button>
							</a-popconfirm>
						</a-space>
					</template>
				</scTable>
			</div>
		</div>
	</div>

	<!-- 字典分类弹窗 -->
	<dic-dialog v-if="dialog.dic" ref="dicDialogRef" @success="handleDicSuccess" @closed="dialog.dic = false" />

	<!-- 字典明细弹窗 -->
	<list-dialog v-if="dialog.list" ref="listDialogRef" @success="handleListSuccess" @closed="dialog.list = false" />
</template>

<script setup>
import { ref, reactive, computed, onMounted } from 'vue'
import { message, Modal } from 'ant-design-vue'
import scTable from '@/components/scTable/index.vue'
import dicDialog from './dic.vue'
import listDialog from './list.vue'
import systemApi from '@/api/system'

defineOptions({
	name: 'systemDic'
})

// 表格引用
const tableRef = ref(null)

// 对话框状态
const dialog = reactive({
	dic: false,
	list: false
})

// 弹窗引用
const dicDialogRef = ref(null)
const listDialogRef = ref(null)

// 字典树数据
const dicList = ref([])
const filteredDicList = ref([])
const selectedDicKeys = ref([])
const dicFilterText = ref('')

// 选中的行
const selectedRowKeys = ref([])

// 行选择配置
const rowSelection = computed(() => ({
	selectedRowKeys: selectedRowKeys.value,
	onChange: (selectedKeys) => {
		selectedRowKeys.value = selectedKeys
	},
}))

// 当前选中的字典
const currentDic = ref(null)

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
	{ title: '名称', dataIndex: 'title', key: 'title', width: 200 },
	{ title: '键值', dataIndex: 'values', key: 'values', width: 150 },
	{ title: '是否有效', dataIndex: 'status', key: 'status', width: 100, slot: 'status' },
	{ title: '排序', dataIndex: 'sort', key: 'sort', width: 100 },
	{ title: '创建时间', dataIndex: 'created_at', key: 'created_at', width: 180 },
	{ title: '操作', dataIndex: 'action', key: 'action', width: 150, align: 'center', slot: 'action', fixed: 'right' }
]

// 加载字典树
const loadDicTree = async () => {
	try {
		const res = await systemApi.dictionary.category.get({ is_tree: 1 })
		if (res.code === 1) {
			dicList.value = res.data || []
			filteredDicList.value = res.data || []

			// 获取第一个节点，设置选中 & 加载明细列表
			const firstNode = dicList.value[0]
			if (firstNode) {
				selectedDicKeys.value = [firstNode.id]
				currentDic.value = firstNode
				loadData()
			}
		}
	} catch (error) {
		console.error('加载字典树失败:', error)
	}
}

// 字典搜索
const handleDicSearch = (e) => {
	const keyword = e.target?.value || ''
	dicFilterText.value = keyword
	if (!keyword) {
		filteredDicList.value = dicList.value
		return
	}

	// 递归过滤字典树
	const filterTree = (nodes) => {
		return nodes.reduce((acc, node) => {
			const targetText = (node.title || '') + (node.name || '')
			const isMatch = targetText.toLowerCase().includes(keyword.toLowerCase())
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

	filteredDicList.value = filterTree(dicList.value)
}

// 加载字典明细列表数据
const loadData = async () => {
	if (!currentDic.value) return

	loading.value = true
	try {
		const params = {
			page: pagination.current,
			limit: pagination.pageSize,
			group_id: currentDic.value.id
		}
		const res = await systemApi.dictionary.list.get(params)
		if (res.code === 1) {
			tableData.value = res.data?.data || []
			pagination.total = res.data?.total || 0
		} else {
			message.error(res.message || '加载数据失败')
		}
	} catch (error) {
		console.error('加载字典明细列表失败:', error)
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

// 字典选择事件
const onDicSelect = (selectedKeys) => {
	if (selectedKeys && selectedKeys.length > 0) {
		const selectedId = selectedKeys[0]
		currentDic.value = findDicById(filteredDicList.value, selectedId)
		pagination.current = 1
		loadData()
	}
}

// 根据ID查找字典
const findDicById = (nodes, id) => {
	for (const node of nodes) {
		if (node.id === id) return node
		if (node.children) {
			const found = findDicById(node.children, id)
			if (found) return found
		}
	}
	return null
}

// 新增字典分类
const addDic = () => {
	dialog.dic = true
	setTimeout(() => {
		dicDialogRef.value?.open('add')
	}, 0)
}

// 编辑字典分类
const dicEdit = (data) => {
	dialog.dic = true
	setTimeout(() => {
		dicDialogRef.value?.open('edit').setData(data)
	}, 0)
}

// 删除字典分类
const dicDel = (node, data) => {
	Modal.confirm({
		title: '确认删除',
		content: `确定删除 ${data.name} 项吗？`,
		okText: '确定',
		cancelText: '取消',
		onOk: async () => {
			try {
				await systemApi.dictionary.delCate.post({ id: data.id })
				message.success('操作成功')
				loadDicTree()
			} catch (error) {
				console.error('删除字典分类失败:', error)
				message.error('删除失败')
			}
		},
	})
}

// 新增字典明细
const addInfo = () => {
	if (!currentDic.value) {
		message.warning('请先选择字典分类')
		return
	}
	dialog.list = true
	setTimeout(() => {
		listDialogRef.value?.open('add').setData({ dic_type: currentDic.value.code })
	}, 0)
}

// 编辑字典明细
const tableEdit = (record) => {
	dialog.list = true
	setTimeout(() => {
		listDialogRef.value?.open('edit').setData(record)
	}, 0)
}

// 删除字典明细
const tableDel = async (record) => {
	try {
		const res = await systemApi.dictionary.delete.post({ id: record.id })
		if (res.code === 1) {
			message.success('删除成功')
			loadData()
			selectedRowKeys.value = []
		} else {
			message.error(res.message || '删除失败')
		}
	} catch (error) {
		console.error('删除字典明细失败:', error)
		message.error('删除失败')
	}
}

// 批量删除字典明细
const batchDel = () => {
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
				const promises = selectedRowKeys.value.map(id => systemApi.dictionary.delete.post({ id }))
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

// 字典分类成功回调
const handleDicSuccess = (data, mode) => {
	if (mode === 'add') {
		loadDicTree()
	} else if (mode === 'edit') {
		loadDicTree()
	}
}

// 字典明细成功回调
const handleListSuccess = () => {
	loadData()
}

// 初始化
onMounted(() => {
	loadDicTree()
})
</script>

<style scoped lang="scss">
.dic-page {
	display: flex;
	flex-direction: row;
	height: 100%;
	padding: 0;

	.left-box {
		width: 300px;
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

			:deep(.ant-tree) {
				.ant-tree-treenode {
					position: relative;

					&:hover {
						.code {
							display: none;
						}
						.do {
							display: flex;
						}
					}
				}
			}
		}

		.footer {
			padding: 12px 16px;
			border-top: 1px solid #f0f0f0;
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

.custom-tree-node {
	display: flex;
	flex: 1;
	align-items: center;
	justify-content: space-between;
	font-size: 14px;
	padding-right: 24px;
	height: 100%;

	.code {
		font-size: 12px;
		color: #999;
		margin-left: 8px;
	}

	.do {
		display: none;
		gap: 8px;

		.ant-btn-link {
			padding: 4px;
		}
	}
}
</style>
