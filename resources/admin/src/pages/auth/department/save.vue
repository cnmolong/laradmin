<template>
	<a-modal :title="titleMap[mode]" :open="visible" :width="500" :destroy-on-close="true" :footer="null"
		@cancel="handleCancel">
		<a-form :model="form" :rules="rules" :disabled="mode === 'show'" ref="dialogForm" :label-col="{ span: 5 }"
			:wrapper-col="{ span: 18 }">
			<a-form-item label="上级部门" name="parent_id">
				<a-tree-select v-model:value="form.parent_id" :tree-data="departments"
					:field-names="departmentFieldNames" :tree-default-expand-all="false" placeholder="请选择上级部门"
					allow-clear tree-node-filter-prop="title"
					:dropdown-style="{ maxHeight: '400px', overflow: 'auto' }" />
			</a-form-item>
			<a-form-item label="部门名称" name="title">
				<a-input v-model:value="form.title" placeholder="请输入部门名称" allow-clear></a-input>
			</a-form-item>
			<a-form-item label="部门别名" name="name">
				<a-input v-model:value="form.name" placeholder="请输入部门别名" allow-clear></a-input>
			</a-form-item>
			<a-form-item label="排序" name="sort">
				<a-input-number v-model:value="form.sort" :min="1" :step="1" style="width: 100%" placeholder="请输入排序" />
			</a-form-item>
			<a-form-item :wrapper-col="{ offset: 5 }">
				<div style="display: flex; gap: 10px">
					<a-button v-if="mode !== 'show'" type="primary" :loading="isSaveing" @click="submit">保 存</a-button>
					<a-button @click="handleCancel">取 消</a-button>
				</div>
			</a-form-item>
		</a-form>
	</a-modal>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { message } from 'ant-design-vue'
import authApi from '@/api/auth'

defineOptions({
	name: 'DepartmentSave'
})

const emit = defineEmits(['success', 'closed'])

const mode = ref('add')
const titleMap = {
	add: '新增部门',
	edit: '编辑部门',
	show: '查看部门'
}
const visible = ref(false)
const isSaving = ref(false)

// 表单数据
const form = reactive({
	id: '',
	title: '',
	name: '',
	sort: 1,
	parent_id: null
})

// 表单引用
const dialogForm = ref()

// 验证规则
const rules = {
	title: [{ required: true, message: '请输入部门名称', trigger: 'blur' }],
	name: [{ required: true, message: '请输入部门别名', trigger: 'blur' }],
	sort: [
		{ required: true, message: '请输入排序', trigger: 'change' },
		{ type: 'number', message: '排序必须为数字', trigger: 'change' }
	]
}

// 部门数据
const departments = ref([])
const departmentFieldNames = {
	title: 'title',
	value: 'id',
	children: 'children'
}

// 显示对话框
const open = (openMode = 'add') => {
	mode.value = openMode
	visible.value = true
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

// 表单提交方法
const submit = async () => {
	try {
		await dialogForm.value.validate()
		isSaving.value = true
		let res = {}
		form.parent_id = form.parent_id || 0

		if (mode.value === 'add') {
			res = await authApi.department.add.post(form)
		} else {
			res = await authApi.department.edit.post(form)
		}

		isSaving.value = false
		if (res.code === 1) {
			emit('success', form, mode.value)
			visible.value = false
			message.success('操作成功')
		} else {
			message.error(res.message)
		}
	} catch (error) {
		console.error('表单验证失败', error)
		isSaving.value = false
	}
}

// 加载部门树数据
const loadDepartments = async () => {
	try {
		const res = await authApi.department.list.get({ is_tree: 1 })
		departments.value = res.data || []
	} catch (error) {
		console.error('加载部门树失败:', error)
		message.error('加载部门树失败')
	}
}

// 表单注入数据
const setData = (data) => {
	form.id = data.id
	form.title = data.title
	form.name = data.name
	form.sort = data.sort
	form.parent_id = data.parent_id || null
}

// 组件挂载时加载数据
loadDepartments()

// 暴露方法给父组件
defineExpose({
	open,
	setData,
	close
})
</script>

<style></style>
