<template>
	<el-dialog :title="titleMap[mode]" v-model="visible" :width="500" destroy-on-close :close-on-click-modal="false" @closed="$emit('closed')">
		<el-form :model="form" :rules="rules" :disabled="mode=='show'" ref="dialogForm" label-width="100px" label-position="left">
			<el-form-item label="头像" prop="avatar">
				<sc-upload v-model="form.avatar" :cropper="true" :aspectRatio="1" title="上传头像"></sc-upload>
			</el-form-item>
			<el-form-item label="登录账号" prop="username">
				<el-input v-model="form.username" placeholder="用于登录系统" clearable></el-input>
			</el-form-item>
			<el-form-item label="姓名" prop="nickname">
				<el-input v-model="form.nickname" placeholder="请输入完整的真实姓名" clearable></el-input>
			</el-form-item>
			<template v-if="mode=='add'">
				<el-form-item label="登录密码" prop="password">
					<el-input type="password" v-model="form.password" clearable show-password></el-input>
				</el-form-item>
				<el-form-item label="确认密码" prop="password2">
					<el-input type="password" v-model="form.password2" clearable show-password></el-input>
				</el-form-item>
			</template>
			<el-form-item label="所属部门" prop="group">
				<el-tree-select v-model="form.department_id" :data="department" :props="departmentProps" placeholder="请选择部门"  />
			</el-form-item>
			<el-form-item label="所属角色" prop="roles">
				<el-tree-select v-model="form.roles" :data="groups" :props="groupsProps" multiple placeholder="请选择角色"  />
			</el-form-item>
		</el-form>
		<template #footer>
			<el-button @click="visible=false" >取 消</el-button>
			<el-button v-if="mode!='show'" type="primary" :loading="isSaveing" @click="submit()">保 存</el-button>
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
					add: '新增用户',
					edit: '编辑用户',
					show: '查看'
				},
				visible: false,
				isSaveing: false,
				//表单数据
				form: { username: "", avatar: "", department_id: 0, roles: []},
				//验证规则
				rules: {
					// avatar:[
					// 	{required: true, message: '请上传头像'}
					// ],
					username: [{required: true, message: '请输入登录账号'}],
					nickname: [{required: true, message: '请输入真实姓名'}],
					password: [
						{required: true, message: '请输入登录密码'},
						{validator: (rule, value, callback) => {
							if (this.form.password2 !== '') {
								this.$refs.dialogForm.validateField('password2');
							}
							callback();
						}}
					],
					password2: [
						{required: true, message: '请再次输入密码'},
						{validator: (rule, value, callback) => {
							if (value !== this.form.password) {
								callback(new Error('两次输入密码不一致!'));
							}else{
								callback();
							}
						}}
					]
				},
				//所需数据选项
				department: [],
				departmentProps: {
					value: "id",
					label: "title",
					multiple: false,
					checkStrictly: true
				},
				groups: [],
				groupsProps: {
					value: "id",
					label: "title",
					multiple: false,
					checkStrictly: true
				}
			}
		},
		mounted() {
			this.getGroup()
			this.getDepartment()
		},
		methods: {
			//显示
			open(mode='add'){
				this.mode = mode;
				this.visible = true;
				return this
			},
			//加载树数据
			async getGroup(){
				var res = await this.$API.auth.role.list.get({is_tree: 1});
				this.groups = res.data;
			},
			async getDepartment(){
				var res = await this.$API.auth.department.list.get({is_tree: 1});
				this.department = res.data;
			},
			//表单提交方法
			submit(){
				this.$refs.dialogForm.validate(async (valid) => {
					if (valid) {
						this.isSaveing = true;
						var res = {};
						if(this.mode == 'add'){
							res = await this.$API.auth.users.add.post(this.form);
						}else{
							res = await this.$API.auth.users.edit.post(this.form);
						}

						this.isSaveing = false;
						if(res.code == 1){
							this.$emit('success', this.form, this.mode)
							this.visible = false;
							this.$message.success("操作成功")
						}else{
							this.$alert(res.message, "提示", {type: 'error'})
						}
					}else{
						return false;
					}
				})
			},
			//表单注入数据
			setData(data){
				this.form.uid = data.uid
				this.form.username = data.username
				this.form.avatar = data.avatar
				this.form.nickname = data.nickname
				this.form.department_id = data.department_id

				data.roles.map(item => {
					this.form.roles.push(item.id)
				})
			}
		}
	}
</script>

<style>
</style>
