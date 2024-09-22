<template>
<el-drawer title="字段管理" v-model="visible" :size="800" destroy-on-close :close-on-click-modal="false" @closed="$emit('closed')">
	<el-main>
		<el-table :data="fields" stripe>
			<el-table-column label="字段标题" prop="title" />
			<el-table-column label="字段名称" prop="name" />
			<el-table-column label="字段类型" prop="type" />
			<el-table-column label="操作">
				<template #default="scope">
					<el-button type="text" @click="edit(scope.row)">编辑</el-button>
					<el-button type="text" @click="del(scope.row)">删除</el-button>
				</template>
			</el-table-column>
		</el-table>
	</el-main>
	<el-main>
		<el-form ref="dialogForm" :model="form" :rules="rules" label-width="120px">
			<el-form-item label="字段标题" prop="title">
				<el-input v-model="form.title" placeholder="请输入标题" />
			</el-form-item>
			<el-form-item label="字段名称" prop="name">
				<el-input v-model="form.name" placeholder="请输入标题" />
			</el-form-item>
			<el-form-item label="配置类型" prop="type">
				<el-select v-model="form.type" placeholder="请选择配置类型" clearable filterable>
					<el-option v-for="item in config_type" :key="item.value" :label="item.label" :value="item.value" />
				</el-select>
			</el-form-item>
			<el-form-item>
				<el-button type="primary" @click="onSubmit">确认提交</el-button>
			</el-form-item>
		</el-form>
	</el-main>
	<template #footer>
		<el-button type="primary" @click="onFieldSub">确认字段</el-button>
	</template>
</el-drawer>
</template>

<script>
import scEditor from '@/components/scEditor'

export default {
	emits: ['success', 'closed'],
	data() {
		return {
			fields: [],
			config_type: [
				{label: '字符串', value: 'input'},
				{label: '数字', value: 'number'},
				{label: '布尔', value: 'boolean'},
				{label: '多行文本', value: 'textarea'},
				{label: '编辑器', value: 'editor'},
				{label: '图片', value: 'upload'},
				{label: '日期', value: 'date'},
				{label: '日期时间', value: 'datetime'},
				{label: '时间', value: 'time'}
			],
			form: {},
			rules: {
				title: [{required: true, message: '请输入配置标题', trigger: 'blur'}],
				name: [{required: true, message: '请输入配置名称', trigger: 'blur'}],
				type: [{required: true, message: '请选择配置类型', trigger: 'blur'}]
			},
			visible: false,
			isSaveing: false,
			cache: {}
		}
	},
	components: {
		scEditor
	},
	mounted() {
	},
	methods: {
		//显示
		open(){
			this.visible = true;
			return this;
		},
		//表单提交方法
		onSubmit(){
			this.$refs.dialogForm.validate(async (valid) => {
				if (valid) {
					this.isSaveing = true;
					
					this.fields = this.fields.filter(i => i.name != this.form.name)
					this.fields.push(this.form)
					this.form = {title: '', name: '', type: ''}
					this.isSaveing = false;
				}
			})
		},
		onFieldSub(){
			this.visible = false;
			this.$emit('success', this.fields)
		},
		edit(item){
			this.form = item
		},
		del(item){
			this.fields = this.fields.filter(i => i.name != item.name)
		},
		//表单注入数据
		setData(data){
			this.loading = true
			Object.assign(this.fields, data)
		}
	}
}
</script>

<style>
</style>