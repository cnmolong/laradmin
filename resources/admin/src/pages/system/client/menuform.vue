<template>
<a-modal v-model:open="visiabled" :title="titleMap[mode]" width="50%" :footer="null" @cancel="$emit('closed')">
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
				{ name: 'title', label: '菜单名称', type: 'string' },
				{ name: 'name', label: '菜单标识', type: 'string' },
				{ name: 'parent_id', label: '上级菜单', type: 'sSelect', apiObj: this.$API.system.client.menu.list, props: {label: 'title', value: 'id'} },
				{ name: 'position', label: '菜单位置', type: 'sSelect', dic: 'client_menu_position' },
				{ name: 'cover', label: '菜单图片', type: 'image' },
				{ name: 'icon', label: '图标', type: 'icon' },
				{ name: 'url', label: '链接地址', type: 'string' },
				{ name: 'is_blank', label: '是否新窗口', type: 'boolean' },
				{ name: 'is_show', label: '是否显示', type: 'boolean' },
				{ name: 'description', label: '描述', type: 'textarea' },
				{ name: 'sort', label: '排序', type: 'number' },
				{ name: 'status', label: '状态', type: 'boolean' }
			],
			rules: {
				title: [{ required: true, message: '请输入菜单标题' }],
				position: [{ required: true, message: '请选择菜单位置' }],
				url: [{ required: true, message: '请输入配置值' }]
			},
			apiObj: this.$API.system.client.menu.add,
			visiabled: false,
			isSaveing: false
		}
	},
	mounted(){
	},
	methods:{
		open(mode){
			this.mode = mode
			this.visiabled = true
			this.isSaveing = false
			return this;
		},
		setData(data){
			this.form = {status: 1}
			this.form.client_id = data.client_id
			if(this.mode == 'edit'){
				this.form.id = data.id
				this.apiObj = this.$API.system.client.menu.edit
			}else{
				this.apiObj = this.$API.system.client.menu.add
			}
			this.isSaveing = false
			this.fields.map(item => {
				this.form[item.name] = data[item.name]
			})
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
