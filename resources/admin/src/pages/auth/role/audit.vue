<template>
<a-modal v-model:open="visiabled" title="授权" width="50%">
	<a-form :model="form" :rules="rules" ref="formRef">
	<a-tabs v-model:activeKey="activeKey">
		<a-tab-pane key="permission" tab="权限">
			<a-tree v-model:selectedKeys="form.permissions" v-model:checkedKeys="form.permissions" :tree-data="permissionData" checkable checkStrictly></a-tree>
		</a-tab-pane>
		<a-tab-pane key="data_range" tab="数据权限">
			<a-form-item label="数据权限" name="data_range">
				<sent-select v-model:value="form.data_range" dic="data_auth" />
			</a-form-item>
		</a-tab-pane>
		<a-tab-pane key="dashboard" tab="仪表盘">
		</a-tab-pane>
	</a-tabs>
	</a-form>
	<template #footer>
		<a-button type="primary" :loading="isSaveing" @click="onSuccess">确定</a-button>
	</template>
</a-modal>
</template>

<script>
export default {
	emits: ['success', 'closed'],
	data(){
		return {
			activeKey: 'permission',
			form: {permissions: [], id: 0, data_range: ''},
			rules: {
				title: [{ required: true, message: '请输入角色标题' }],
				name: [{ required: true, message: '请输入角色别名' }]
			},
			visiabled: false,
			isSaveing: false,
			permissionData: []
		}
	},
	created(){
		this.getPermission()
	},
	methods:{
		open(){
			this.visiabled = true;
			return this;
		},
		setData(data){
			this.form.id = data.id
			this.form.permissions = data.permissions
			this.form.data_range = data.data_range
			console.log(this.form)
		},
		async getPermission(){
			let res = await this.$API.auth.menu.list.get({is_tree: 1})
			if(res.code == 1){
				this.permissionData = res.data
			}
		},
		onSuccess(){
			console.log(this.form)
			// if(res.code == 1){
			// 	this.$emit('success', res)
			// 	this.visiabled = false
			// 	this.isSaveing = false
			// 	this.$message.success("操作成功！")
			// }else{
			// 	this.$message.error(res.message)
			// 	this.isSaveing = false
			// }
		},
	}
}
</script>

<style scoped>
</style>
