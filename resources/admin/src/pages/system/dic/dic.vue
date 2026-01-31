<template>
	<a-modal :title="titleMap[mode]" :open="visible" :width="400" :destroy-on-close="true" :mask-closable="false"
		:footer="null" @cancel="handleCancel">
		<a-form :model="form" :rules="rules" ref="dialogForm" :label-col="{ span: 5 }" :wrapper-col="{ span: 18 }">
			<a-form-item label="编码" name="name">
				<a-input v-model:value="form.name" placeholder="字典编码" allow-clear />
			</a-form-item>
			<a-form-item label="字典名称" name="title">
				<a-input v-model:value="form.title" placeholder="字典显示名称" allow-clear />
			</a-form-item>
			<a-form-item label="父路径" name="parent_id">
				<a-tree-select v-model:value="form.parent_id" :tree-data="dicData"
					:field-names="{ label: 'title', value: 'id', children: 'children' }" tree-default-expand-all
					show-search placeholder="请选择父路径" allow-clear tree-node-filter-prop="title" />
			</a-form-item>
		</a-form>
		<template #footer>
			<a-button @click="handleCancel">取 消</a-button>
			<a-button type="primary" :loading="isSaveing" @click="submit">保 存</a-button>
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
	add: '新增字典分类',
	edit: '编辑字典分类'
}
const visible = ref(false)
const isSaveing = ref(false)

// 表单数据
const form = reactive({
	id: '',
	title: '',
	name: '',
	parent_id: null
})

// 表单引用
const dialogForm = ref()

// 验证规则
const rules = {
	name: [
		{ required: true, message: '请输入编码', trigger: 'blur' }
	],
	title: [
		{ required: true, message: '请输入字典名称', trigger: 'blur' }
	]
}

// 字典树数据
const dicData = ref([])

// 显示对话框
const open = (openMode = 'add') => {
	mode.value = openMode
	visible.value = true
	loadDic()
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

// 加载字典列表
const loadDic = async () => {
	try {
		const res = await systemApi.dictionary.category.get({ is_tree: 1 })
		if (res.code === 1) {
			dicData.value = res.data || []
		}
	} catch (error) {
		console.error('加载字典列表失败:', error)
	}
}

// 表单提交方法
const submit = async () => {
	try {
		await dialogForm.value.validate()
		isSaveing.value = true
		let res = {}
		form.parent_id = form.parent_id || 0

		if (mode.value === 'add') {
			res = await systemApi.dictionary.addcate.post(form)
		} else {
			res = await systemApi.dictionary.editcate.post(form)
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
	form.id = data.id
	form.title = data.title
	form.name = data.name
	form.parent_id = data.parent_id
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
