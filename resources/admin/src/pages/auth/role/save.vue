<template>
	<a-modal :title="titleMap[mode]" :open="visible" :width="500" :destroy-on-close="true" :footer="null"
		@cancel="handleCancel">
		<a-form :model="form" :rules="rules" :disabled="mode === 'show'" ref="dialogForm" :label-col="{ span: 5 }"
			:wrapper-col="{ span: 18 }">
			<a-form-item label="角色名称" name="title">
				<a-input v-model:value="form.title" placeholder="请输入角色名称" allow-clear></a-input>
			</a-form-item>
			<a-form-item label="角色别名" name="name">
				<a-input v-model:value="form.name" placeholder="请输入角色别名" allow-clear></a-input>
			</a-form-item>
			<a-form-item label="排序" name="sort">
				<a-input-number v-model:value="form.sort" :min="1" :step="1" style="width: 100%" placeholder="请输入排序" />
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
import authApi from '@/api/auth'

const emit = defineEmits(['success', 'closed'])

const mode = ref('add')
const titleMap = {
	add: '新增角色',
	edit: '编辑角色',
	show: '查看角色'
}
const visible = ref(false)
const isSaveing = ref(false)

// 表单数据
const form = reactive({
	id: '',
	title: '',
	name: '',
	sort: 1
})

// 表单引用
const dialogForm = ref()

// 验证规则
const rules = {
	title: [{ required: true, message: '请输入角色名称', trigger: 'blur' }],
	name: [{ required: true, message: '请输入角色别名', trigger: 'blur' }],
	sort: [
		{ required: true, message: '请输入排序', trigger: 'change' },
		{ type: 'number', message: '排序必须为数字', trigger: 'change' }
	]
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
		isSaveing.value = true
		let res = {}
		if (mode.value === 'add') {
			res = await authApi.role.add.post(form)
		} else {
			res = await authApi.role.edit.post(form)
		}

		isSaveing.value = false
		if (res.code === 1) {
			emit('success', form, mode.value)
			visible.value = false
			message.success('操作成功')
		} else {
			message.error(res.message)
		}
	} catch (error) {
		console.error('表单验证失败', error)
		isSaveing.value = false
	}
}

// 表单注入数据
const setData = (data) => {
	form.id = data.id
	form.title = data.title
	form.name = data.name
	form.sort = data.sort
}

// 暴露方法给父组件
defineExpose({
	open,
	setData,
	close
})
</script>

<style></style>
