<template>
<a-card>
	<template #title>
		<component :is="icon" />
		<span style="padding-left: 5px;">{{title}}</span>
	</template>
	<sent-form v-model="form" :fields="fields" :apiObj="apiObj" @onSuccess="onSuccess" />
</a-card>
</template>

<script>
export default {
	name: 'password',
	props: {
		icon: {
			type: String,
			default: 'a-icon-lock'
		},
		title: {
			type: String,
			default: '修改密码'
		}
	},
	data(){
		return {
			form: {
				old_password: '',
				password: '',
				password_confirmation: ''
			},
			fields: [
				{
					type: 'password',
					name: 'old_password',
					label: '旧密码',
					rules: [
						{ required: true, message: '请输入旧密码', trigger: 'blur' }
					]
				},
				{
					type: 'password',
					name: 'password',
					label: '新密码',
					rules: [
						{ required: true, message: '请输入新密码', trigger: 'blur' },

					]
				},
				{
					type: 'password',
					name: 'password_confirmation',
					label: '确认密码',
					rules: [
						{ required: true, message: '请再次输入新密码', trigger: 'blur' }
					]
				}
			],
			apiObj: this.$API.auth.users.uppasswd
		}
	},
	mounted(){
	},
	methods:{
		onSuccess(){
			this.$alert("密码修改成功，是否跳转至登录页使用新密码登录", "修改成功", {
				type: 'success',
				center: true
			}).then(() => {
				this.$router.replace({
					path: '/login'
				})
			}).catch(() => {})
		}
	}
}
</script>

<style scoped>
</style>
