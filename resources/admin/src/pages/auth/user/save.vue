<template>
	<a-modal :title="titleMap[mode]" :open="visible" :width="500" :destroy-on-close="true" :mask-closable="false"
		:footer="null" @cancel="handleCancel">
		<a-form :model="form" :rules="rules" :disabled="mode === 'show'" ref="dialogForm" :label-col="{ span: 5 }"
			:wrapper-col="{ span: 18 }">
			<a-form-item label="头像" name="avatar">
				<sc-upload v-model="form.avatar" :cropper="true" :aspectRatio="1" title="上传头像"></sc-upload>
			</a-form-item>
			<a-form-item label="登录账号" name="username">
				<a-input v-model:value="form.username" placeholder="用于登录系统" allow-clear />
			</a-form-item>
			<a-form-item label="姓名" name="nickname">
				<a-input v-model:value="form.nickname" placeholder="请输入完整的真实姓名" allow-clear />
			</a-form-item>
			<template v-if="mode === 'add'">
				<a-form-item label="登录密码" name="password">
					<a-input-password v-model:value="form.password" allow-clear />
				</a-form-item>
				<a-form-item label="确认密码" name="password2">
					<a-input-password v-model:value="form.password2" allow-clear />
				</a-form-item>
			</template>
			<a-form-item label="所属部门" name="department_id">
				<a-tree-select v-model:value="form.department_id" :tree-data="department"
					:field-names="departmentFieldNames" :tree-default-expand-all="false" show-icon placeholder="请选择部门" allow-clear
					tree-node-filter-prop="title" />
			</a-form-item>
			<a-form-item label="所属角色" name="roles">
				<a-tree-select v-model:value="form.roles" :tree-data="groups" :field-names="groupsFieldNames"
					:tree-default-expand-all="false" :tree-checkable="true" placeholder="请选择角色" allow-clear
					tree-node-filter-prop="title" multiple />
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
import scUpload from '@/components/scUpload/index.vue'
import authApi from '@/api/auth'

const emit = defineEmits(['success', 'closed'])

const mode = ref('add')
const titleMap = {
	add: '新增用户',
	edit: '编辑用户',
	show: '查看'
}
const visible = ref(false)
const isSaveing = ref(false)

// 表单数据
const form = reactive({
	username: '',
	avatar: '',
	department_id: 0,
	roles: []
})

// 表单引用
const dialogForm = ref()

// 验证规则
const rules = {
	username: [{ required: true, message: '请输入登录账号', trigger: 'blur' }],
	nickname: [{ required: true, message: '请输入真实姓名', trigger: 'blur' }],
	password: [
		{ required: true, message: '请输入登录密码', trigger: 'blur' },
		{
			validator: (rule, value) => {
				if (form.password2 !== '') {
					dialogForm.value?.validateFields('password2')
				}
				return Promise.resolve()
			},
			trigger: 'change'
		}
	],
	password2: [
		{ required: true, message: '请再次输入密码', trigger: 'blur' },
		{
			validator: (rule, value) => {
				if (value !== form.password) {
					return Promise.reject(new Error('两次输入密码不一致!'))
				}
				return Promise.resolve()
			},
			trigger: 'blur'
		}
	]
}

// 所需数据选项
const department = ref([])
const departmentFieldNames = {
	value: 'id',
	label: 'title',
	children: 'children'
}

const groups = ref([])
const groupsFieldNames = {
	value: 'id',
	label: 'title',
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

// 加载树数据
const getGroup = async () => {
	const res = await authApi.role.list.get({ is_tree: 1 })
	groups.value = res.data
}

const getDepartment = async () => {
	const res = await authApi.department.list.get({ is_tree: 1 })
	department.value = res.data
}

// 表单提交方法
const submit = async () => {
	try {
		await dialogForm.value.validate()
		isSaveing.value = true
		let res = {}
		if (mode.value === 'add') {
			res = await authApi.users.add.post(form)
		} else {
			res = await authApi.users.edit.post(form)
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
	}
}

// 表单注入数据
const setData = (data) => {
	form.uid = data.uid
	form.username = data.username
	form.avatar = data.avatar
	form.nickname = data.nickname
	form.department_id = data.department_id
	form.roles = data.roles.map(item => item.id)
}

// 组件挂载时加载数据
getGroup()
getDepartment()

// 暴露方法给父组件
defineExpose({
	open,
	setData,
	close
})
</script>

<style></style>
