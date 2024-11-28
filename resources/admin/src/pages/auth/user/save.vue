<template>
<a-modal v-model:open="visiabled" :title="titleMap[mode]" width="50%" :footer="null">
	<a-layout-content>
		<s-form :apiObj="apiObj" v-model="form" :rules="rules" :fields="fields" :disabled="mode == 'show'" @onSuccess="onSuccess"></s-form>
	</a-layout-content>
</a-modal>
</template>

<script>
export default {
	emits: ['success', 'closed'],
	data(){
		return {
			mode: 'add',
			titleMap: { add: '添加', edit: '编辑', show: '查看' },
			form: {status: 1},
			fields: [
				{ name: 'avatar', label: '头像', type: 'image' },
				{ name: 'username', label: '用户名', type: 'string' },
				{ name: 'nickname', label: '昵称/姓名', type: 'string' },
				{ name: 'email', label: '邮箱', type: 'string' },
				{ name: 'mobile', label: '手机号', type: 'string' },
				{ name: 'password', label: '密码', type: 'string' },
				{ name: 'department_id', label: '所属部门', type: 'sSelectTree', apiObj: this.$API.auth.department.list, props: {label: 'title', value: 'id'} },
				{ name: 'roles_id', label: '角色', type: 'sSelect', apiObj: this.$API.auth.role.list, props: {label: 'title', value: 'id'}, multiple: true },
				{ name: 'status', label: '状态', type: 'boolean' }
			],
			rules: {
				title: [{ required: true, message: '请输入模型标题' }],
				name: [{ required: true, message: '请输入模型标识' }]
			},
			apiObj: this.$API.auth.users.add,
			visiabled: false,
			isSaveing: false
		}
	},
	mounted(){
	},
	methods:{
		open(mode){
			this.mode = mode;
			this.visiabled = true;
			return this;
		},
		setData(data){
			if(this.mode == 'edit'){
				this.apiObj = this.$API.auth.users.edit
				this.form.uid = data.uid
				this.fields.forEach(item => {
					this.form[item.name] = data[item.name]
				})
				this.form.roles_id = data.roles.map(item => item.id)
			}else{
				this.form = {status: 1}
				this.apiObj = this.$API.auth.users.add
			}
		},
		onSuccess(res){
			if(res.code == 1){
				this.$emit('success', res)
				this.visiabled = false
				this.isSaveing = false
				this.$message.success("操作成功！")
			}else{
				this.$message.error(res.message)
				this.isSaveing = false
			}
		},
	}
}
</script>

<style scoped>
</style>
