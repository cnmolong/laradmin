<template>
<a-card>
	<template #title>
		<component :is="icon" />
		<span style="padding-left: 5px;">{{title}}</span>
	</template>
	<sent-form v-model="form" :fields="fields" :apiObj="apiObj" @onSuccess="onSuccess">

	</sent-form>
</a-card>
</template>

<script>
export default {
	name: 'account',
	props: {
		icon: {
			type: String,
			default: 'a-icon-user'
		},
		title: {
			type: String,
			default: '个人资料'
		}
	},
	data(){
		return {
			fields: [
				{name: 'avatar', label: '头像', type: 'image', multiple: true},
				{name: 'username', label: '用户名', type: 'string', disabled: true},
				{name: 'nickname', label: '昵称', type: 'string'},
				{name: 'email', label: '邮箱', type: 'string'},
				{name: 'gender', label: '性别', type: 'multiple', options: [
					{label: '男', value: 1},
					{label: '女', value: 2}
				]},
				{name: 'remark', label: '简介', type: 'textarea'}
			],
			form: {},
			apiObj: this.$API.auth.users.edit
		}
	},
	mounted(){
		this.getUserInfo()
	},
	methods:{
		async getUserInfo(){
			let res = await this.$API.auth.user.get();
			if(res.code == 1){
				this.form = {avatar: res.data.avatar,username: res.data.username, nickname: res.data.nickname, email: res.data.email, gender: res.data.gender, remark: res.data.remark, uid: res.data.uid}
			}
		},
		onSuccess(){
			this.$message.success('修改成功')
		}
	}
}
</script>

<style scoped>
</style>
