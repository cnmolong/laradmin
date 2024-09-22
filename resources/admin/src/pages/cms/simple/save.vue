<template>
<el-drawer :title="titleMap[mode]" v-model="visible" :size="1000" destroy-on-close :close-on-click-modal="false" @closed="$emit('closed')">
	<el-main>
		<el-form ref="dialogForm" :model="form" :rules="rules" label-width="140px">
			<el-form-item label="标题" prop="title">
				<el-input v-model="form.title" placeholder="请输入标题" clearable />
			</el-form-item>
			<el-form-item label="标识名称" prop="name">
				<el-input v-model="form.name" placeholder="请输入标识名称" clearable />
			</el-form-item>
			<el-form-item label="封面图" prop="cover">
				<sc-upload v-model="form.cover" />
			</el-form-item>
			<el-form-item label="描述" prop="description">
				<el-input type="textarea" v-model="form.description" placeholder="请输入描述" clearable />
			</el-form-item>
			<el-form-item>
				<el-button type="success" size="small" @click="diyField">自定义字段</el-button>
			</el-form-item>
			<template v-if="Object.keys(form.diy_fields).length > 0">
			<el-form-item :label="item.title" :prop="item.name" v-for="(item, index) in form.diy_fields" :key="index">
				<fieldTemplate :field="item" v-model="form.fields_content[item.name]" />
			</el-form-item>
			</template>
			<el-form-item label="内容" prop="content" v-if="Object.keys(form.diy_fields).length == 0">
				<scEditor v-model="form.content" />
			</el-form-item>
			<el-form-item label="状态" prop="status">
				<el-select v-model="form.status" placeholder="请选择状态" style="width: 120px;">
					<el-option v-for="(item, index) in [{label: '开启', value: 1}, {label: '禁用', value: 0}]" :key="index" :label="item.label" :value="item.value" />
				</el-select>
			</el-form-item>
		</el-form>
	</el-main>
	<template #footer>
		<el-button type="primary" @click="onSubmit">确认提交</el-button>
	</template>
	<field v-if="dialog.field" ref="fieldBox" @success="setField" @closed="dialog.field = false" />
</el-drawer>
</template>

<script>
import scEditor from '@/components/scEditor'
import field from './field'
import fieldTemplate from './fieldTemplate.vue'

export default {
	emits: ['success', 'closed'],
	data() {
		return {
			mode: "add",
			titleMap: {
				add: '新增',
				edit: '编辑',
				copy: '复制'
			},
			dialog: {field: false},
			form: {diy_fields: []},
			rules: {
				title: [{required: true, message: '请输入标题', trigger: 'blur'}],
				name: [{required: true, message: '请输入标识名称', trigger: 'blur'}],
				status: [{required: true, message: '请选择状态', trigger: 'blur'}]
			},
			visible: false,
			isSaveing: false,
			langTabs: 'cn',
			cache: {}
		}
	},
	components: {
		scEditor,
		field,
		fieldTemplate
	},
	mounted() {
	},
	methods: {
		//显示
		open(mode='add'){
			this.mode = mode;
			this.visible = true;
			return this;
		},
		diyField(){
			this.dialog.field = true
			this.$nextTick(() => {
				this.$refs.fieldBox.open().setData(this.form.fields)
			})
		},
		setField(field){
			this.form.diy_fields = field
			field.forEach(item => {
				this.form.fields_content[item.name] = this.form.fields_content[item.name] ? this.form.fields_content[item.name] : ''
			})
		},
		//表单提交方法
		onSubmit(){
			this.$refs.dialogForm.validate(async (valid) => {
				if (valid) {
					this.isSaveing = true;
					let res
					if(this.form.id){
						res = await this.$API.cms.simple.edit.post(this.form);
					}else{
						res = await this.$API.cms.simple.add.post(this.form);
					}
					this.isSaveing = false;
					if(res.code == 1){
						this.$emit('success', res.data)
						this.visible = false;
						this.$message.success("操作成功")
					}else{
						this.$message.error(res.message)
					}
				}
			})
		},
		//表单注入数据
		setData(data){
			this.loading = true
			Object.assign(this.form, data)
			this.form.fields_content = this.form.fields_content ? this.form.fields_content : {}
		}
	}
}
</script>

<style>
</style>
