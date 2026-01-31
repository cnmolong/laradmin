<template>
	<a-modal :title="titleMap[mode]" :open="visible" :width="600" :destroy-on-close="true" :mask-closable="false"
		:footer="null" @cancel="handleCancel">
		<a-form :model="form" :rules="rules" :disabled="mode === 'show'" ref="dialogForm" :label-col="{ span: 5 }"
			:wrapper-col="{ span: 18 }">
			<a-form-item label="名称" name="title">
				<a-input v-model:value="form.title" placeholder="请输入名称" allow-clear />
			</a-form-item>
			<a-form-item label="上级菜单" name="parent_id">
				<a-tree-select v-model:value="form.parent_id" :tree-data="menuTreeData"
					:field-names="{ label: 'title', value: 'id', children: 'children' }" tree-default-expand-all
					show-search placeholder="请选择上级菜单" allow-clear tree-node-filter-prop="title" />
			</a-form-item>
			<a-form-item label="链接" name="url">
				<a-input v-model:value="form.url" placeholder="请输入链接" allow-clear />
			</a-form-item>
			<a-form-item label="所属位置" name="position">
				<a-select v-model:value="form.position" placeholder="请选择所属位置" allow-clear>
					<a-select-option value="top">顶部</a-select-option>
					<a-select-option value="bottom">底部</a-select-option>
					<a-select-option value="left">左侧</a-select-option>
					<a-select-option value="right">右侧</a-select-option>
				</a-select>
			</a-form-item>
			<a-form-item label="图标" name="icon">
				<a-input v-model:value="form.icon" placeholder="请输入图标" allow-clear />
			</a-form-item>
			<a-form-item label="排序" name="sort">
				<a-input-number v-model:value="form.sort" :min="0" style="width: 100%" placeholder="请输入排序" />
			</a-form-item>
			<a-form-item label="是否显示" name="is_show">
				<a-switch v-model:checked="form.is_show" :checked-value="1" :un-checked-value="0" />
			</a-form-item>
			<a-form-item label="是否新窗口" name="is_blank">
				<a-switch v-model:checked="form.is_blank" :checked-value="1" :un-checked-value="0" />
			</a-form-item>
			<a-form-item label="状态" name="status">
				<a-switch v-model:checked="form.status" :checked-value="1" :un-checked-value="0" />
			</a-form-item>
		</a-form>
		<template #footer>
			<a-button @click="handleCancel">取 消</a-button>
			<a-button v-if="mode !== 'show'" type="primary" :loading="isSaveing" @click="submit">保 存</a-button>
		</template>
	</a-modal>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { message } from 'ant-design-vue'
import systemApi from '@/api/system'

const emit = defineEmits(['success', 'closed'])

const mode = ref('add')
const titleMap = {
	add: '添加',
	edit: '编辑',
	show: '查看'
}
const visible = ref(false)
const isSaving = ref(false)

// 表单数据
const form = reactive({
	id: null,
	title: '',
	parent_id: null,
	url: '',
	position: 'top',
	icon: '',
	sort: 0,
	is_show: 1,
	is_blank: 0,
	status: 1
})

// 表单引用
const dialogForm = ref()

// 验证规则
const rules = {
	title: [
		{ required: true, message: '请输入名称', trigger: 'blur' }
	]
}

// 菜单树数据
const menuTreeData = ref([])

// 显示对话框
const open = (openMode = 'add') => {
	mode.value = openMode
	visible.value = true
	loadMenuTree()
	return {
		setData,
		open,
		close
	}
}

// 关闭对话框
const close = () => {
	visible.value = false
}

// 处理取消
const handleCancel = () => {
	emit('closed')
	visible.value = false
}

// 加载菜单树数据
const loadMenuTree = async () => {
	try {
		const res = await systemApi.client.menu.list.get({ is_tree: 1 })
		if (res.code === 1) {
			const list = res.data || []
			menuTreeData.value = buildTree(list)
		}
	} catch (error) {
		console.error('加载菜单树失败:', error)
	}
}

// 构建树结构
const buildTree = (list) => {
	const map = {}
	const roots = []

	// 创建映射，以 id 作为键
	list.forEach((item) => {
		map[item.id] = { ...item, children: [] }
	})

	// 构建树，通过 parent_id 关联
	list.forEach((item) => {
		if (item.parent_id && map[item.parent_id]) {
			map[item.parent_id].children.push(map[item.id])
		} else if (!item.parent_id || item.parent_id === 0) {
			roots.push(map[item.id])
		}
	})

	return roots
}

// 表单提交方法
const submit = async () => {
	try {
		await dialogForm.value.validate()
		isSaving.value = true
		let res = {}

		if (mode.value === 'add') {
			res = await systemApi.client.menu.add.post(form)
		} else {
			res = await systemApi.client.menu.edit.post(form)
		}

		isSaving.value = false
		if (res.code === 1) {
			emit('success', form, mode.value)
			visible.value = false
			message.success('操作成功')
		} else {
			message.error(res.message || '操作失败')
		}
	} catch (error) {
		isSaving.value = false
		console.error('表单验证失败', error)
	}
}

// 表单注入数据
const setData = (data) => {
	if (mode.value === 'edit' || mode.value === 'show') {
		form.id = data.id
		form.title = data.title || ''
		form.parent_id = data.parent_id
		form.url = data.url || ''
		form.position = data.position || 'top'
		form.icon = data.icon || ''
		form.sort = data.sort || 0
		form.is_show = data.is_show ?? 1
		form.is_blank = data.is_blank ?? 0
		form.status = data.status ?? 1
	}
}

// 暴露方法给父组件
defineExpose({
	open,
	setData,
	close
})
</script>

<style scoped lang="scss">
// 弹窗样式可根据需要添加
</style>
