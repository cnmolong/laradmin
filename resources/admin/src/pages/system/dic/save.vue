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
				{ name: 'title', label: '名称', type: 'string' },
				{ name: 'values', label: '键值', type: 'string' },
				{ name: 'sort', label: '排序', type: 'number' },
				{ name: 'status', label: '状态', type: 'boolean' }
			],
			rules: {
				title: [{ required: true, message: '请输入模型标题' }]
			},
			apiObj: this.$API.system.dictionary.add,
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
				this.apiObj = this.$API.system.dictionary.edit
			}else{
				this.apiObj = this.$API.system.dictionary.add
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
