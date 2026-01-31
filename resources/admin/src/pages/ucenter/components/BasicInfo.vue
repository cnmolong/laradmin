<template>
	<scForm :form-items="formItems" :initial-values="initialValues" :loading="loading" @finish="handleFinish"
		@reset="handleReset" />
</template>

<script setup>
import { ref, computed } from 'vue'
import { message } from 'ant-design-vue'
import scForm from '@/components/scForm/index.vue'
import api from '@/api/auth'
import { useUserStore } from '@/stores/modules/user'

const props = defineProps({
	userInfo: {
		type: Object,
		default: () => ({}),
	},
})

const emit = defineEmits(['update'])

const userStore = useUserStore()
const loading = ref(false)

// 表单初始值
const initialValues = computed(() => ({
	username: props.userInfo.username || '',
	nickname: props.userInfo.nickname || '',
	mobile: props.userInfo.mobile || '',
	email: props.userInfo.email || '',
	gender: props.userInfo.gender || 0,
	birthday: props.userInfo.birthday || null,
	bio: props.userInfo.bio || '',
}))

// 表单项配置
const formItems = [
	{ field: 'username', label: '用户名', type: 'input' },
	{
		field: 'nickname', label: '昵称', type: 'input', required: true,
		rules: [
			{ required: true, message: '请输入昵称', trigger: 'blur' },
			{ min: 2, max: 20, message: '昵称长度在 2 到 20 个字符', trigger: 'blur' },
		],
	},
	{
		field: 'phone', label: '手机号', type: 'input',
		rules: [{ pattern: /^1[3-9]\d{9}$/, message: '请输入正确的手机号', trigger: 'blur' }],
	},
	{
		field: 'email', label: '邮箱', type: 'input',
		rules: [{ type: 'email', message: '请输入正确的邮箱地址', trigger: 'blur' }],
	},
	{
		field: 'gender', label: '性别', type: 'radio',
		options: [
			{ label: '男', value: 1 },
			{ label: '女', value: 2 },
			{ label: '保密', value: 0 },
		],
	},
	{ field: 'remark', label: '个人简介', type: 'textarea', rows: 4, maxLength: 200, showCount: true, },
]

// 表单提交
const handleFinish = async (values) => {
	try {
		loading.value = true

		// 调用更新当前用户信息接口
		let res = await api.users.edit.post({
			username: values.username,
			nickname: values.nickname,
			mobile: values.mobile,
			email: values.email,
			gender: values.gender,
			remark: values.remark,
		})

		if (!res || res.code !== 1) {
			throw new Error(res.message || '保存失败，请重试')
		}
		// 重新获取用户信息
		const response = await api.user.get()
		if (response && response.data) {
			userStore.setUserInfo(response.data)
		}

		// 通知父组件更新
		emit('update', values)
		message.success('保存成功')
	} catch (error) {
		message.error(error.message || '保存失败，请重试')
	} finally {
		loading.value = false
	}
}

// 重置表单
const handleReset = () => {
	message.info('已重置')
}
</script>

<style scoped lang="scss"></style>
