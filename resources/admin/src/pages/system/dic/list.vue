<template>
<el-dialog :title="titleMap[mode]" v-model="visible" :width="400" destroy-on-close @closed="$emit('closed')">
	<el-form :model="form" :rules="rules" ref="dialogForm" label-width="100px" label-position="left">
		<el-form-item label="所属字典" prop="group_id">
			<el-cascader v-model="form.group_id" :options="dic" :props="dicProps" :show-all-levels="false" clearable></el-cascader>
		</el-form-item>
		<el-form-item label="项名称" prop="title">
			<el-input v-model="form.title" clearable></el-input>
		</el-form-item>
		<el-form-item label="键值" prop="values">
			<el-input v-model="form.values" clearable></el-input>
		</el-form-item>
		<el-form-item label="排序" prop="sort">
			<el-input v-model="form.sort" clearable></el-input>
		</el-form-item>
		<el-form-item label="是否有效" prop="status">
			<el-switch v-model="form.status" :active-value="'1'" :inactive-value="'0'"></el-switch>
		</el-form-item>
	</el-form>
	<template #footer>
		<el-button @click="visible=false" >取 消</el-button>
		<el-button type="primary" :loading="isSaveing" @click="submit()">保 存</el-button>
	</template>
</el-dialog>
</template>

<script>
export default {
	emits: ['success', 'closed'],
	data() {
		return {
			mode: "add",
			titleMap: {
				add: '新增项',
				edit: '编辑项'
			},
			visible: false,
			isSaveing: false,
			form: {id: "", group_id: "", title: "", values: "", sort: 0, status: "1"},
			rules: {
				group_id: [{required: true, message: '请选择所属字典'}],
				title: [{required: true, message: '请输入项名称'}],
				values: [{required: true, message: '请输入键值'}]
			},
			dic: [],
			dicProps: {
				value: "id",
				label: "title",
				emitPath: false,
				checkStrictly: true
			}
		}
	},
	mounted() {
		if(this.params){
			this.form.dic = this.params.code
		}
		this.getDic()
	},
	methods: {
		//显示
		open(mode='add'){
			this.mode = mode;
			this.visible = true;
			return this;
		},
		//获取字典列表
		async getDic(){
			var res = await this.$API.system.dictionary.category.get({is_tree: 1});
			this.dic = res.data;
		},
		//表单提交方法
		submit(){
			this.$refs.dialogForm.validate(async (valid) => {
				if (valid) {
					this.isSaveing = true;
					var res;
					if(this.mode == 'add'){
						res = await this.$API.system.dictionary.add.post(this.form);
					}else{
						res = await this.$API.system.dictionary.edit.post(this.form);
					}
					this.isSaveing = false;
					if(res.code == 1){
						this.$emit('success', this.form, this.mode)
						this.visible = false;
						this.$message.success("操作成功")
					}else{
						this.$alert(res.message, "提示", {type: 'error'})
					}
				}
			})
		},
		//表单注入数据
		setData(data){
			this.form.id = data.id
			this.form.title = data.title
			this.form.values = data.values
			this.form.sort = data.sort || 0
			this.form.status = data.status+"" || "1"
			this.form.group_id = parseInt(data.group_id)
			return this;
		}
	}
}
</script>

<style>
</style>
