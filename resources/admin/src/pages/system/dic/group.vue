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
	props: {
		dicType: {type: Array, default: () => {return []}}
	},
	data(){
		return {
			mode: 'add',
			titleMap: { add: '添加', edit: '编辑', show: '查看' },
			form: {status: 1},
			fields: [
				{ name: 'parent_id', label: '上级字典', type: 'scSelect', data: this.dicType, props: {label: 'title', value: 'id'}, disabled: true },
				{ name: 'name', label: '字典编码', type: 'string' },
				{ name: 'title', label: '字典名称', type: 'string' },
				{ name: 'status', label: '状态', type: 'boolean' }
			],
			rules: {
				title: [{ required: true, message: '请输入模型标题' }]
			},
			apiObj: this.$API.system.dictionary.addcate,
			visiabled: false,
		}
	},
	mounted(){
	},
	methods:{
		open(mode){
			this.mode = mode
			this.visiabled = true
			return this;
		},
		setData(data){
			this.form.group_id = data.group_id
			if(this.mode == 'edit'){
				this.form.id = data.id
				this.apiObj = this.$API.system.dictionary.editcate
			}else{
				this.apiObj = this.$API.system.dictionary.addcate
			}
			this.fields.map(item => {
				this.form[item.name] = data[item.name]
			})
		},
		onSuccess(res){
			if(res.code == 1){
				this.$emit('success', res)
				this.visiabled = false
				this.$message.success("操作成功！")
			}else{
				this.$message.error(res.message)
			}
		},
	}
}
</script>

<style scoped>
</style>
