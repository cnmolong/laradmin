<template>
<a-card :title="form.title" :style="{margin: '10px'}">
	<a-empty v-if="!form.id">
		<template #description>
			请选择左侧菜单后操作
		</template>
	</a-empty>
	<s-form v-model="form" :rules="rules" :fields="fields" :apiObj="apiObj" @onSuccess="onSuccess" v-if="form.id" />
</a-card>
</template>

<script>
export default {
	data(){
		return {
			form: {},
			fields: [
				{label: '名称', name: 'title', type: 'string'},
				{label: '类型', name: 'type', type: 'radio', options: [{label: '菜单', value: 'menu'}, {label: '外链', value: 'link'}, {label: '按钮', value: 'button'}]},
				{label: '别名', name: 'name', type: 'string'},
				{label: '路由地址', name: 'path', type: 'string'},
				{label: '重定向', name: 'redirect', type: 'string'},
				{label: '视图', name: 'component', type: 'string'},
				{label: '排序', name: 'sort', type: 'number'},
				{label: '是否隐藏', name: 'hidden', type: 'boolean'},
				{label: '隐藏面包屑', name: 'hiddenBreadcrumb', type: 'boolean'},
				{label: '是否固定', name: 'affix', type: 'boolean'},
				{label: '是否全屏', name: 'fullpage', type: 'boolean'}
			],
			rules: {
				title: [{ required: true, message: '请输入菜单名称' }],
				name: [{ required: true, message: '请输入菜单别名' }],
				type: [{ required: true, message: '请选择菜单类型' }]
			},
			apiObj: this.$API.auth.menu.edit
		}
	},
	mounted(){
	},
	methods:{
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
		//表单注入数据
		setData(data){
			this.form.id = data.id
			this.form.apiList = data.apiList || []
			this.form.parent_id = data.parent_id
			this.fields.forEach(item => {
				this.form[item.name] = data[item.name]
			})
		}
	}
}
</script>

<style scoped>
</style>
