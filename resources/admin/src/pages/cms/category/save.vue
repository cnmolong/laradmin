<template>
<el-drawer :title="titleMap[mode]" v-model="visible" size="60%" destroy-on-close :close-on-click-modal="false" @closed="$emit('closed')">
	<el-main>
		<el-form ref="dialogForm" :model="form" :rules="rules" label-width="120px">
			<el-form-item label="栏目标题" prop="title">
				<el-input v-model="form.title" placeholder="请输入栏目标题"></el-input>
			</el-form-item>
			<el-form-item label="栏目标识" prop="name">
				<el-input v-model="form.name" placeholder="请输入栏目标识"></el-input>
			</el-form-item>
			<el-form-item label="关键词" prop="keywords">
				<el-input v-model="form.keywords" placeholder="请输入栏目关键词，多个关键词用英文“,”隔开"></el-input>
			</el-form-item>
			<el-form-item label="所属模型" prop="model_id">
				<el-select v-model="form.model_id" placeholder="请选择所属模型" style="width: 180px;" clearable>
					<el-option v-for="item in modelList" :key="item.id" :label="item.title" :value="item.id" />
				</el-select>
			</el-form-item>
			<el-form-item label="上级分类" prop="parent_id">
				<el-tree-select v-model="form.parent_id" :data="categoryList" check-strictly :render-after-expand="false" :props="{label: 'title', value: 'id', children: 'children'}" clearable style="width: 240px" />
			</el-form-item>
			<el-form-item label="分类图标" prop="icon">
				<sc-icon-select v-model="form.icon" clearable />
			</el-form-item>
			<el-form-item label="分类封面" prop="cover">
				<sc-upload v-model="form.cover" />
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
</el-drawer>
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
				name: [{required: true, message: '请输入标识'}],
				model_id: [{required: true, message: '模型必须'}]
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
						res = await this.$API.cms.category.edit.post(this.form);
					}else{
						res = await this.$API.cms.category.add.post(this.form);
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
		async getCategoryList(){
			let res = await this.$API.cms.category.list.get({})
			if(res.code == 1){
				this.categoryList = res.data.map((item) => {
					item.disabled = item.id == this.form.id ? true : false
					return item
				})
				this.categoryList.unshift({
					id: 0,
					title: '顶级分类',
					disabled: false
				})
			}else{
				this.$message.error(res.message)
			}
		},
		async getModelList(){
			let res = await this.$API.cms.model.list.get({})
			if(res.code == 1){
				this.modelList = res.data
			}else{
				this.$message.error(res.message)
			}
		},
		//表单注入数据
		setData(data){
			this.loading = true
			Object.assign(this.form, data)
			if(this.mode){
				this.form.sort = 0
				this.form.status = 1
			}
			this.getCategoryList()
			this.getModelList()
		}
	}
}
</script>
