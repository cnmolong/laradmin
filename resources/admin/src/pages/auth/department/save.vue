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
			form: {diy_fields: [], status: 1},
			fields: [
				{ name: 'parent_id', label: '上级分类', type: 'scSelect', apiObj: this.$API.auth.department.list, params: {is_tree: 1}, props: {label: 'title', value: 'id'} },
				{ name: 'title', label: '模型标题', type: 'string' },
				{ name: 'name', label: '模型标识', type: 'string' },
				{ name: 'sort', label: '排序', type: 'number' },
				{ name: 'description', label: '描述', type: 'textarea' },
				{ name: 'status', label: '状态', type: 'boolean' }
			],
			rules: {
				title: [{ required: true, message: '请输入模型标题' }],
				name: [{ required: true, message: '请输入模型标识' }]
			},
			apiObj: this.$API.auth.department.add,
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
				this.apiObj = this.$API.auth.department.edit
			}else{
				this.apiObj = this.$API.auth.department.add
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
