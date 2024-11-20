<template>
<a-modal v-model:open="visible" title="自定义字段" width="50%" @ok="onFieldSub">
	<a-layout style="background-color: #ffffff;">
		<a-table :dataSource="fields">
			<a-table-column title="字段标题" dataIndex="label" />
			<a-table-column title="字段名称" dataIndex="name" />
			<a-table-column title="字段类型" dataIndex="type" />
			<a-table-column title="操作" width="150">
				<template #default="{record}">
					<a-button-group>
						<a-button type="primary" @click="edit(record)">编辑</a-button>
						<a-button type="primary" danger @click="del(record)">删除</a-button>
					</a-button-group>
				</template>
			</a-table-column>
		</a-table>
		<a-layout-content :style="{padding: '10px'}">
			<a-form ref="dialogForm" :model="form" :rules="rules" :label-col="{ span: 4 }" :wrapper-col="{ span: 20 }">
				<a-form-item label="字段标题" name="label">
					<a-input v-model:value="form.label" placeholder="请输入字段标题" allowClear />
				</a-form-item>
				<a-form-item label="字段名称" name="name">
					<a-input v-model:value="form.name" placeholder="请输入字段名称" allowClear />
				</a-form-item>
				<a-form-item label="字段类型" name="type">
					<a-select v-model:value="form.type" placeholder="请选择字段类型" allowClear>
						<a-select-option v-for="(item, index) in config_type" :value="item.value">{{ item.label }}</a-select-option>
					</a-select>
				</a-form-item>
				<a-form-item :wrapper-col="{ offset: 4, span: 16 }">
					<a-button type="primary" @click="onSubmit" :loading="loading">确认提交</a-button>
				</a-form-item>
			</a-form>
		</a-layout-content>
	</a-layout>
</a-modal>
</template>

<script>
export default {
	data(){
		return {
			visible: false,
			form: {label: '', name: '', type: ''},
			rules: {
				label: [
					{ required: true, message: '请输入字段标题', trigger: 'blur' },
				],
				name: [
					{ required: true, message: '请输入字段名称', trigger: 'blur' },
				],
			},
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
			fields: [],
			loading: false
		}
	},
	mounted(){
	},
	methods:{
		open(){
			this.visible = true;
			return this;
		},
		setData(data){
			this.fields = data;
		},
		onSubmit(){
			this.loading = true
			this.$refs.dialogForm.validate().then(async () => {
				this.loading = true;

				this.fields = this.fields.filter(i => i.name != this.form.name)
				this.fields.push(this.form)
				this.form = {label: '', name: '', type: ''}
				this.loading = false;
			}).catch(error => {
				this.$message.error('请认真填写信息!')
				this.loading = false
			})
		}
	}
}
</script>

<style scoped>
</style>
