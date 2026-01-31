<template>
	<a-modal :title="titleMap[mode]" :open="visible" :width="500" :destroy-on-close="true" :mask-closable="false"
		:footer="null" @cancel="handleCancel">
		<a-form :model="form" :rules="rules" :disabled="mode === 'show'" ref="dialogForm" :label-col="{ span: 5 }"
			:wrapper-col="{ span: 18 }">
			<a-form-item label="客户端名称" name="title">
				<a-input v-model:value="form.title" placeholder="请输入客户端名称" allow-clear />
			</a-form-item>
			<a-form-item label="客户端ID" name="app_id">
				<a-input v-model:value="form.app_id" placeholder="客户端APPID" allow-clear :disabled="mode !== 'add'" />
			</a-form-item>
			<a-form-item label="客户端密匙" name="secret">
				<a-input v-model:value="form.secret" placeholder="客户端密匙" allow-clear :disabled="mode !== 'add'" />
			</a-form-item>
			<a-form-item label="状态" name="status">
				<a-radio-group v-model:value="form.status">
					<a-radio :value="1">正常</a-radio>
					<a-radio :value="0">禁用</a-radio>
				</a-radio-group>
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
const isSaveing = ref(false)

// 表单数据
const form = reactive({
	id: null,
	title: '',
	app_id: '',
	secret: '',
	status: 1
})

// 表单引用
const dialogForm = ref()

// 验证规则
const rules = {
	title: [
		{ required: true, message: '请输入客户端名称', trigger: 'blur' }
	],
	app_id: [
		{ required: true, message: '请输入客户端ID', trigger: 'blur' }
	],
	secret: [
		{ required: true, message: '请输入客户端密匙', trigger: 'blur' }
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
			res = await systemApi.client.add.post(form)
		} else {
			res = await systemApi.client.edit.post(form)
		}

		isSaveing.value = false
		if (res.code === 1) {
			emit('success', form, mode.value)
			visible.value = false
			message.success('操作成功')
		} else {
			message.error(res.message || '操作失败')
		}
	} catch (error) {
		isSaveing.value = false
		console.error('表单验证失败', error)
	}
}

// 表单注入数据
const setData = (data) => {
	if (mode.value === 'edit') {
		form.id = data.id
		form.title = data.title || ''
		form.app_id = data.app_id || ''
		form.secret = data.secret || ''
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
