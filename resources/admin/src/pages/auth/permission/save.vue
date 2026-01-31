<template>
	<div class="save-form">
		<a-form :model="form" :rules="rules" ref="dialogForm" :label-col="{ span: 4 }" :wrapper-col="{ span: 18 }">
			<!-- 第一行：显示名称和类型 -->
			<a-row :gutter="16">
				<a-col :span="12">
					<a-form-item label="显示名称" name="title">
						<a-input v-model:value="form.title" placeholder="菜单显示名字" allow-clear />
					</a-form-item>
				</a-col>
				<a-col :span="12">
					<a-form-item label="类型" name="type" :label-col="{ span: 6 }" :wrapper-col="{ span: 16 }">
						<a-radio-group v-model:value="form.type" button-style="solid">
							<a-radio-button value="menu">菜单</a-radio-button>
							<a-radio-button value="iframe">Iframe</a-radio-button>
							<a-radio-button value="link">外链</a-radio-button>
							<a-radio-button value="button">按钮</a-radio-button>
						</a-radio-group>
					</a-form-item>
				</a-col>
			</a-row>

			<!-- 第二行：上级菜单和别名 -->
			<a-row :gutter="16">
				<a-col :span="12">
					<a-form-item label="上级菜单" name="parent_id">
						<a-tree-select v-model:value="form.parent_id" :tree-data="menuOptions"
							:field-names="menuFieldNames" :tree-default-expand-all="false" show-icon placeholder="顶级菜单"
							allow-clear tree-node-filter-prop="title" :disabled="!!menuId" />
					</a-form-item>
				</a-col>
				<a-col :span="12">
					<a-form-item label="别名" name="name">
						<a-input v-model:value="form.name" placeholder="菜单别名" allow-clear />
						<div class="form-item-msg">系统唯一且与内置组件名一致，否则导致缓存失效</div>
					</a-form-item>
				</a-col>
			</a-row>

			<!-- 第三行：菜单图标和排序 -->
			<a-row :gutter="16">
				<a-col :span="12">
					<a-form-item label="菜单图标" name="icon">
						<sc-icon-picker v-model="form.icon" placeholder="请选择图标" />
					</a-form-item>
				</a-col>
				<a-col :span="12">
					<a-form-item label="排序" name="sort">
						<a-input-number v-model:value="form.sort" :min="0" :max="100" style="width: 100%" />
					</a-form-item>
				</a-col>
			</a-row>

			<!-- 第四行：路由地址和重定向 -->
			<a-row :gutter="16">
				<a-col :span="12">
					<a-form-item label="路由地址" name="path">
						<a-input v-model:value="form.path" placeholder="" allow-clear />
					</a-form-item>
				</a-col>
				<a-col :span="12">
					<a-form-item label="重定向" name="redirect">
						<a-input v-model:value="form.redirect" placeholder="" allow-clear />
					</a-form-item>
				</a-col>
			</a-row>

			<!-- 第五行：菜单高亮和视图 -->
			<a-row :gutter="16">
				<a-col :span="12">
					<a-form-item label="菜单高亮" name="active">
						<a-input v-model:value="form.active" placeholder="" allow-clear />
						<div class="form-item-msg">子节点或详情页需要高亮的上级菜单路由地址</div>
					</a-form-item>
				</a-col>
				<a-col :span="12">
					<a-form-item label="视图" name="component">
						<a-input v-model:value="form.component" placeholder="" allow-clear>
							<template #addonBefore>pages/</template>
						</a-input>
						<div class="form-item-msg">如父节点、链接或Iframe等没有视图的菜单不需要填写</div>
					</a-form-item>
				</a-col>
			</a-row>

			<!-- 第六行：颜色 -->
			<a-row :gutter="16">
				<a-col :span="12">
					<a-form-item label="颜色" name="color">
						<a-input v-model:value="form.color" placeholder="请输入颜色值" allow-clear />
					</a-form-item>
				</a-col>
			</a-row>

			<!-- 分隔线 -->
			<a-divider />

			<!-- 选项设置区域 -->
			<div class="options-section">
				<h4>选项设置</h4>
				<a-row :gutter="16">
					<a-col :span="8">
						<a-form-item label="是否隐藏" name="hidden" :label-col="{ span: 4 }" :wrapper-col="{ span: 18 }">
							<a-checkbox v-model:checked="form.hidden">隐藏菜单</a-checkbox>
							<a-checkbox v-model:checked="form.hiddenBreadcrumb">隐藏面包屑</a-checkbox>
						</a-form-item>
					</a-col>
					<a-col :span="8">
						<a-form-item label="是否固定" name="affix" :label-col="{ span: 8 }" :wrapper-col="{ span: 14 }">
							<a-switch v-model:checked="form.affix" />
						</a-form-item>
					</a-col>
					<a-col :span="8">
						<a-form-item label="是否全屏" name="fullpage" :label-col="{ span: 8 }" :wrapper-col="{ span: 14 }">
							<a-switch v-model:checked="form.fullpage" />
						</a-form-item>
					</a-col>
				</a-row>
			</div>

			<!-- 分隔线 -->
			<a-divider />

			<!-- 接口权限区域 -->
			<div class="api-section">
				<div class="section-header">
					<h4>接口权限</h4>
					<a-button type="primary" size="small" @click="addApiRow">
						<template #icon><plus-outlined /></template>
						添加接口权限
					</a-button>
				</div>

				<div class="api-list">
					<div v-for="(item, index) in form.apiList" :key="index" class="api-item">
						<a-row :gutter="8">
							<a-col :span="8">
								<a-input v-model:value="item.code" placeholder="标识" allow-clear />
							</a-col>
							<a-col :span="14">
								<a-input v-model:value="item.url" placeholder="Api url" allow-clear />
							</a-col>
							<a-col :span="2">
								<a-button type="text" danger @click="removeApiRow(index)">
									<template #icon><delete-outlined /></template>
								</a-button>
							</a-col>
						</a-row>
					</div>

					<a-empty v-if="form.apiList.length === 0" description="暂无接口权限"
						:image="Empty.PRESENTED_IMAGE_SIMPLE" />
				</div>
			</div>

			<!-- 操作按钮 -->
			<a-form-item :wrapper-col="{ span: 18, offset: 4 }" style="margin-top: 32px">
				<a-space>
					<a-button type="primary" @click="handleSave" :loading="loading" size="large">保存</a-button>
					<a-button @click="$emit('cancel')" size="large">取消</a-button>
				</a-space>
			</a-form-item>
		</a-form>
	</div>
</template>

<script setup>
import { ref, reactive, watch, onMounted } from 'vue'
import { message, Empty } from 'ant-design-vue'
import { PlusOutlined, DeleteOutlined } from '@ant-design/icons-vue'
import authApi from '@/api/auth'
import ScIconPicker from '@/components/scIconPicker/index.vue'

defineOptions({
	name: 'PermissionSave'
})

const props = defineProps({
	menu: { type: [Object, Array], default: () => [] },
	menuId: { type: [Number, String], default: null },
	parentId: { type: [Number, String], default: null }
})

const emit = defineEmits(['success', 'cancel'])

// 表单数据
const form = reactive({
	id: '',
	parent_id: 0,
	name: '',
	path: '',
	component: '',
	redirect: '',
	sort: 0,
	title: '',
	icon: '',
	active: '',
	color: '',
	type: 'menu',
	affix: false,
	hidden: false,
	hiddenBreadcrumb: false,
	fullpage: false,
	apiList: []
})

// 表单引用
const dialogForm = ref()
const loading = ref(false)

// 验证规则
const rules = {
	title: [{ required: true, message: '请输入显示名称', trigger: 'blur' }],
	name: [{ required: true, message: '请输入别名', trigger: 'blur' }],
	type: [{ required: true, message: '请选择类型', trigger: 'change' }]
}

// 菜单选项
const menuOptions = ref([])
const menuFieldNames = {
	value: 'id',
	label: 'title',
	children: 'children'
}

// 简单化菜单
const treeToMap = (tree) => {
	const map = []
	tree.forEach(item => {
		const obj = {
			id: item.id,
			parent_id: item.parent_id,
			title: item.title,
			children: item.children && item.children.length > 0 ? treeToMap(item.children) : null
		}
		map.push(obj)
	})
	return map
}

// 查找菜单节点
const findMenuNode = (tree, id) => {
	for (const node of tree) {
		if (node.id === id) {
			return node
		}
		if (node.children && node.children.length > 0) {
			const found = findMenuNode(node.children, id)
			if (found) return found
		}
	}
	return null
}

// 监听菜单树变化
watch(
	() => props.menu,
	(newVal) => {
		if (newVal) {
			menuOptions.value = treeToMap(newVal)
		}
	},
	{ deep: true, immediate: true }
)

// 监听 menuId 变化，从菜单树中查找并赋值
watch(
	() => props.menuId,
	(newVal) => {
		if (newVal && props.menu && props.menu.length > 0) {
			const menuNode = findMenuNode(props.menu, newVal)
			if (menuNode) {
				setData(menuNode, props.parentId)
			}
		} else if (!newVal) {
			// 清空表单
			setData({
				id: '',
				parent_id: 0,
				name: '',
				path: '',
				component: '',
				redirect: '',
				sort: 0,
				title: '',
				icon: '',
				active: '',
				color: '',
				type: 'menu',
				affix: false,
				hidden: false,
				hiddenBreadcrumb: false,
				fullpage: false,
				apiList: []
			})
		}
	}
)

// 添加接口权限行
const addApiRow = () => {
	form.apiList.push({
		code: '',
		url: ''
	})
}

// 删除接口权限行
const removeApiRow = (index) => {
	form.apiList.splice(index, 1)
}

// 加载菜单详情
const loadMenuDetail = async (id) => {
	try {
		const res = await authApi.menu.list.get({ id })
		if (res.code === 1 && res.data) {
			setData(res.data, props.parentId)
		}
	} catch (error) {
		console.error('加载菜单详情失败:', error)
	}
}

// 保存
const handleSave = async () => {
	try {
		await dialogForm.value.validate()
		loading.value = true
		let res = {}
		form.parent_id = form.parent_id || 0

		if (form.id) {
			res = await authApi.menu.edit.post(form)
		} else {
			res = await authApi.menu.add.post(form)
		}

		loading.value = false
		if (res.code === 1) {
			message.success('保存成功')
			emit('success')
		} else {
			message.error(res.message || '保存失败')
		}
	} catch (error) {
		console.error('表单验证失败', error)
		loading.value = false
	}
}

// 表单注入数据
const setData = (data, pid) => {
	form.id = data.id
	form.parent_id = data.parent_id || pid || 0
	form.name = data.name || ''
	form.path = data.path || ''
	form.component = data.component || ''
	form.redirect = data.redirect || ''
	form.sort = data.sort || 0
	form.title = data.title || ''
	form.icon = data.icon || ''
	form.active = data.active || ''
	form.color = data.color || ''
	form.type = data.type || 'menu'
	form.affix = data.affix == 1
	form.hidden = data.hidden == 1
	form.hiddenBreadcrumb = data.hiddenBreadcrumb == 1
	form.fullpage = data.fullpage == 1
	form.apiList = data.apiList || []
}

// 初始化
onMounted(() => {
	if (props.menuId) {
		loadMenuDetail(props.menuId)
	} else if (props.parentId) {
		form.parent_id = props.parentId
	}
})

// 暴露方法给父组件
defineExpose({
	setData
})
</script>

<style scoped lang="scss">
.save-form {
	padding: 24px;
	background: #fff;

	.form-item-msg {
		font-size: 12px;
		color: #8c8c8c;
		margin-top: 4px;
		line-height: 1.5;
	}

	.options-section {
		margin-top: 16px;

		h4 {
			font-size: 16px;
			font-weight: 500;
			color: #262626;
			margin-bottom: 24px;
		}
	}

	.api-section {
		margin-top: 16px;

		.section-header {
			display: flex;
			justify-content: space-between;
			align-items: center;
			margin-bottom: 16px;

			h4 {
				font-size: 16px;
				font-weight: 500;
				color: #262626;
				margin: 0;
			}
		}

		.api-list {
			background: #fafafa;
			border-radius: 4px;
			padding: 16px;

			.api-item {
				margin-bottom: 12px;
				padding: 12px;
				background: #fff;
				border-radius: 4px;
				border: 1px solid #f0f0f0;

				&:last-child {
					margin-bottom: 0;
				}

				&:hover {
					border-color: #d9d9d9;
				}
			}
		}
	}

	:deep(.ant-divider) {
		margin: 32px 0;
	}

	:deep(.ant-form-item) {
		margin-bottom: 24px;
	}

	:deep(.ant-empty) {
		padding: 24px 0;
	}
}
</style>
