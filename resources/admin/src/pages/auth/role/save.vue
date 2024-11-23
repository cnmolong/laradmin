<template>
<a-modal v-model:open="visiabled" :title="titleMap[mode]" width="50%" :footer="null">
	<a-layout-content>
		<sent-form :apiObj="apiObj" v-model="form" :rules="rules" :fields="fields" :disabled="mode == 'show'" @onSuccess="onSuccess"></sent-form>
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
				{ name: 'title', label: '角色标题', type: 'string' },
				{ name: 'name', label: '角色别名', type: 'string' },
				{ name: 'status', label: '状态', type: 'boolean' }
			],
			rules: {
				title: [{ required: true, message: '请输入角色标题' }],
				name: [{ required: true, message: '请输入角色别名' }]
			},
			apiObj: this.$API.auth.role.add,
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
			this.form = {status: 1}
			if(this.mode == 'edit'){
				this.apiObj = this.$API.auth.role.edit
			}else{
				this.apiObj = this.$API.auth.role.add
			}
			Object.assign(this.form, data)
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
