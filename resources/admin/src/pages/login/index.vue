<template>
	<div class="login-container" @keyup.enter="login('loginData')">
		<div class="login-weaper animated bounceInDown">
			<div class="login-left">
				<div class="login-time" style="text-shadow: 0 0 5px rgba(0, 0, 0, 0.7); font-weight: bold;">
					{{ time }}
				</div>
				<img class="img" src="/static/images/logo.png" alt="" style="border-radius: 20px; box-shadow: 0 0 20px 4px rgba(0, 0, 0, 0.3); background-color: #ffffff;" />
				<p class="title" style="text-shadow: 0 0 5px rgba(0, 0, 0, 0.7); font-weight: bold;">{{ systemName }}</p>
			</div>
			<div class="login-border">
				<div class="login-main">
					<h4 class="login-title">系统登录</h4>
					<a-form ref="loginForm" :model="form" :rules="rules">
						<a-form-item name="user">
							<a-input v-model:value="form.user" allowClear :placeholder="$t('login.userPlaceholder')">
								<template #prefix><a-icon-user-outlined /></template>
							</a-input>
						</a-form-item>
						<a-form-item name="password">
							<a-input-password v-model:value="form.password" allowClear :placeholder="$t('login.PWPlaceholder')">
								<template #prefix><a-icon-lock-outlined /></template>
							</a-input-password>
						</a-form-item>
						<a-form-item style="margin-bottom: 10px;" v-if="false">
								<a-col :span="12">
									<a-checkbox :label="$t('login.rememberMe')" v-model:checked="form.autologin"></a-checkbox>
								</a-col>
								<a-col :span="12" class="login-forgot">
									<router-link to="/reset_password">{{ $t('login.forgetPassword') }}？</router-link>
								</a-col>
						</a-form-item>
						<a-form-item>
							<a-button type="primary" style="width: 100%;" :loading="islogin" round @click="login">{{ $t('login.signIn') }}</a-button>
						</a-form-item>
					</a-form>
				</div>
			</div>
		</div>
	</div>
</template>

<script>
import tool from '@/utils/tool.js'

export default{
	name: 'login',
	data () {
		return {
			time: '',
			systemName: this.$CONFIG.APP_NAME,
			redirect: '',
			form: {
				user: "",
				password: "",
				autologin: false
			},
			rules: {
				user: [
					{required: true, message: this.$t('login.userError'), trigger: 'blur'}
				],
				password: [
					{required: true, message: this.$t('login.PWError'), trigger: 'blur'}
				]
			},
			islogin: false,
		}
	},
	created(){
		this.getTime();
		setInterval(() => {
			this.getTime();
		}, 1000);
		this.redirect = this.$route.query.redirect;
		if (this.$electron) {
			this.$electron.remote.getCurrentWindow().setSize(470, 370);
			this.$electron.remote.getCurrentWindow().center();
		}
	},
	methods: {
		getTime: function(){
			this.time = tool.dateFormat(new Date())
		},
		async login(){

			var validate = await this.$refs.loginForm.validate().catch(()=>{})
			if(!validate){ return false }

			this.islogin = true
			var data = {
				username: this.form.user,
				// password: this.$TOOL.crypto.BASE64.encrypt(this.ruleForm.password)
				password: this.form.password
			}
			//获取token
			var user = await this.$API.auth.login.post(data)
			if(user.code == 1){
				this.$TOOL.data.set("TOKEN", user.data.access_token)
				this.$TOOL.data.set("USER_INFO", user.data)
			}else{
				this.islogin = false
				this.$message.warning(user.message)
				return false
			}
			//获取菜单
			var menu = null
			menu = await this.$API.auth.menu.myMenus.get()
			if(menu.code == 1){
				if(menu.data.menu.length==0){
					this.islogin = false
					this.$notification.error({
						message: '无权限访问',
						description: '当前用户无任何菜单权限，请联系系统管理员',
					})
					return false
				}
				this.$TOOL.data.set("MENU", menu.data.menu)
				this.$TOOL.data.set("PERMISSIONS", menu.data.permissions)
			}else{
				this.islogin = false
				this.$message.warning(menu.msg)
				return false
			}

			this.$router.replace({
				path: '/'
			})
			this.$message.success("登录成功")
			this.islogin = false
		}
	}
}
</script>

<style lang="scss" scoped>
@import "@/assets/style/login.scss";
body{background: #efefef;}
.login-box{margin: 50px auto;}
.login-box .ivu-card-body{padding: 10px 40px;}
.login-box .title{line-height: 45px; font-size: 20px; text-align: center; padding-bottom: 20px;}
</style>
