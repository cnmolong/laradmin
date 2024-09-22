<template>
<el-dialog :title="titleMap[mode]" v-model="visible" size="60%" destroy-on-close :close-on-click-modal="false" @closed="$emit('closed')">
	<el-main>
		<el-form ref="dialogForm" :model="form" :rules="rules" label-width="120px">
			<el-form-item label="模型标题" prop="title">
				<el-input v-model="form.title" placeholder="请输入模型标题"></el-input>
			</el-form-item>
			<el-form-item label="模型标识" prop="name">
				<el-input v-model="form.name" placeholder="请输入模型标识"></el-input>
			</el-form-item>
			<el-form-item label="模型图标" prop="icon">
				<sc-icon-select v-model="form.icon" clearable />
			</el-form-item>
			<el-form-item label="背景颜色" prop="bg_color">
				<el-input v-model="form.bg_color" placeholder="请输入背景颜色" />
			</el-form-item>
			<el-form-item label="分类描述" prop="description">
				<el-input type="textarea" v-model="form.description" :rows="4" placeholder="请输入分类描述" />
			</el-form-item>
			<el-form-item label="排序" prop="sort">
				<el-input type="number" v-model="form.sort" placeholder="请输入排序"></el-input>
			</el-form-item>
			<el-form-item label="状态" prop="status">
				<el-switch v-model="form.status" :active-value="1" :inactive-value="0"></el-switch>
			</el-form-item>
		</el-form>
	</el-main>
	<template #footer>
		<el-button type="primary" @click="onSubmit">确认提交</el-button>
	</template>
</el-dialog>
</template>

<script>
import scIconSelect from '@/components/scIconSelect'

export default {
	emits: ['success', 'closed'],
	components: {
		scIconSelect
	},
	data() {
		return {
			mode: "add",
			titleMap: {
				add: '新增',
				edit: '编辑'
			},
			form: {},
			rules: {
				title: [{required: true, message: '请输入标题'}],
				name: [{required: true, message: '模型必须'}, {validator: (rule, value, callback) => {
					if(!/^[a-zA-Z]+$/.test(value)){
						callback(new Error('模型标识只能是字母'))
					}else{
						callback()
					}
				}}]
			},
			modelList: [],
			categoryList: [],
			visible: false,
			isSaveing: false,
			cache: {}
		}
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
		//表单提交方法
		onSubmit(){
			this.$refs.dialogForm.validate(async (valid) => {
				if (valid) {
					this.isSaveing = true;
					let res
					if(this.form.id){
						res = await this.$API.cms.model.edit.post(this.form);
					}else{
						res = await this.$API.cms.model.add.post(this.form);
					}

					this.isSaveing = false;
					if(res.code == 1){
						this.$emit('success', res.data)
						this.$message.success("操作成功")
						this.$store.commit('UPDATA_MENU')
						this.visible = false;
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
			if(this.mode){
				this.form.sort = 0
				this.form.status = 1
			}
		}
	}
}
</script>
