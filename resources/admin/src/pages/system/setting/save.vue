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
				{ name: 'title', label: '配置标题', type: 'string' },
				{ name: 'name', label: '配置名称', type: 'string' },
				{ name: 'group', label: '配置分组', type: 'sSelect', dic: 'setting_group' },
				{ name: 'values', label: '配置值', type: 'string' },
				{ name: 'type', label: '配置类型', type: 'sSelect', dic: 'field_type' },
				{ name: 'remark', label: '配置描述', type: 'textarea' },
				{ name: 'option', label: '扩展配置', type: 'keylist' },
				{ name: 'sort', label: '排序', type: 'number' },
				{ name: 'status', label: '状态', type: 'boolean' }
			],
			rules: {
				title: [{ required: true, message: '请输入模型标题' }],
				name: [{ required: true, message: '请输入模型标识' }],
				group: [{ required: true, message: '请选择字段类型' }],
				values: [{ required: true, message: '请输入配置值' }],
				type: [{ required: true, message: '请选择字段类型' }]
			},
			apiObj: this.$API.system.setting.add,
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
				this.apiObj = this.$API.system.setting.edit
			}else{
				this.apiObj = this.$API.system.setting.add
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
