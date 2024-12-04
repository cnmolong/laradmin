<template>
<el-drawer :title="detail.title + '菜单'" v-model="visible" size="60%" destroy-on-close :close-on-click-modal="false" @closed="$emit('closed')">
	<el-main>
	</el-main>
</el-drawer>
</template>

<script>
export default {
	emits: ['success', 'closed'],
	data(){
		return {
			detail: {},
			visible: false,
			isSaveing: false,
		}
	},
	mounted(){
	},
	methods:{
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
		//表单注入数据
		setData(data){
			this.loading = true
			this.detail = data
		}
	}
}
</script>

<style scoped>
</style>
