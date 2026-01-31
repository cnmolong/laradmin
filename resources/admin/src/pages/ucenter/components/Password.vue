<template>
	<scForm :form-items="formItems" :initial-values="initialValues" :loading="loading" submit-text="修改密码"
		@finish="handleFinish" @reset="handleReset" />
</template>

<script setup>
import { ref } from 'vue'
import { message } from 'ant-design-vue'
import scForm from '@/components/scForm/index.vue'

const emit = defineEmits(['success'])

const loading = ref(false)

// 表单初始值
const initialValues = {
	oldPassword: '',
	newPassword: '',
	confirmPassword: '',
}

// 表单项配置
const formItems = [
	{
		field: 'oldPassword',
		label: '原密码',
		type: 'password',
		required: true,
		rules: [{ required: true, message: '请输入原密码', trigger: 'blur' }],
	},
	{
		field: 'newPassword',
		label: '新密码',
		type: 'password',
		required: true,
		rules: [
			{ required: true, message: '请输入新密码', trigger: 'blur' },
			{ min: 6, max: 20, message: '密码长度在 6 到 20 个字符', trigger: 'blur' },
		],
	},
	{
		field: 'confirmPassword',
		label: '确认密码',
		type: 'password',
		required: true,
		rules: [
			{ required: true, message: '请再次输入新密码', trigger: 'blur' },
			{
				validator: (rule, value) => {
					if (value !== initialValues.newPassword) {
						return Promise.reject('两次输入的密码不一致')
					}
					return Promise.resolve()
				},
				trigger: 'blur',
			},
		],
	},
]

// 表单提交
const handleFinish = (values) => {
	loading.value = true
	// 模拟接口请求
	setTimeout(() => {
		message.success('密码修改成功，请重新登录')
		emit('success')
		handleReset()
		loading.value = false
	}, 1000)
}

// 重置表单
const handleReset = () => {
	initialValues.oldPassword = ''
	initialValues.newPassword = ''
	initialValues.confirmPassword = ''
}
</script>

<style scoped lang="scss"></style>
