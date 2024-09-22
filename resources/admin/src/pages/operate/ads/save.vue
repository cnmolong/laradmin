<template>
<el-drawer :title="titleMap[mode]" v-model="visible" size="50%" destroy-on-close @closed="$emit('closed')">
	<el-form :model="form" :rules="rules" ref="dialogForm" label-width="160px" style="padding: 10px">
		<el-form-item label="广告名称" prop="title">
			<el-input v-model="form.title" placeholder="广告名称" clearable />
		</el-form-item>
		<el-form-item label="广告名称（英文）" prop="title_en">
			<el-input v-model="form.title_en" placeholder="广告名称（英文）" clearable />
		</el-form-item>
		<el-form-item label="广告位" prop="code">
			<sc-select v-model="form.code" dic="ads_places" placeholder="请选择广告位" clearable />
		</el-form-item>
		<el-form-item label="广告位标识" prop="code">
			<el-input v-model="form.code" disabled clearable />
		</el-form-item>
		<el-form-item label="链接地址" prop="url">
			<el-input v-model="form.url" placeholder="链接地址" clearable />
		</el-form-item>
		<el-form-item label="图片" prop="img_url">
			<sc-upload title="单图上传" v-model="form.img_url" accept="image/jpg,image/png"></sc-upload>
		</el-form-item>
		<el-form-item label="内容(英文)" prop="content_en">
			<el-input type="textarea" v-model="form.content_en" placeholder="内容" clearable />
		</el-form-item>
		<el-form-item label="内容(中文)" prop="content">
			<el-input type="textarea" v-model="form.content" placeholder="内容" clearable />
		</el-form-item>
		<el-form-item label="排序" prop="sort">
			<el-input v-model="form.sort" placeholder="排序" clearable />
		</el-form-item>
	</el-form>
	<template #footer>
		<el-button type="primary" @click="onSubmit()">确认提交</el-button>
	</template>
</el-drawer>
</template>

<script>
export default {
	emits: ['success', 'closed'],
	data() {
		return {
			mode: "add",
			titleMap: {
				add: '新增',
				edit: '编辑',
				show: '查看'
			},
			visible: false,
			isSaveing: false,
			//表单数据
			form: {type: 1, status: 1},
			//验证规则
			rules: {
				title: [{required: true, message: '请输入广告位标题', trigger: 'blur'}],
				name: [{required: true, message: '请输入广告位标识', trigger: 'blur'}],
			},
			cache: {}
		}
	},
	mounted() {
		let cache = [];
		for(let item of cache) {
			this.cache[item] = this.$TOOL.data.get('cache_'+item)
		}
	},
	methods: {
		//显示
		open(mode='add'){
			this.mode = mode;
			this.visible = true;
			return this
		},
		//表单提交方法
		onSubmit(){
			this.$refs.dialogForm.validate(async (valid) => {
				if (valid) {
					this.isSaveing = true;
					var res = {}
					if(this.mode == 'add'){
						res = await this.$API.operate.ads.add.post(this.form);
					}else{
						res = await this.$API.operate.ads.edit.post(this.form);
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
			this.form = data
		}
	}
}
</script>
