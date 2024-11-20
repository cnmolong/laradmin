<template>
<div class="user-bar">
	<div class="panel-item hidden-sm-and-down" @click="search"><a-icon-search-outlined /></div>
	<div class="screen panel-item hidden-sm-and-down" @click="screen"><a-icon-fullscreen-outlined /></div>
	<div class="tasks panel-item" @click="tasks"><a-icon-swap-outlined style="transform: rotate(90deg);" /></div>
	<div class="msg panel-item" @click="showMsg">
		<a-badge :count="msgList.length" class="badge">
			<a-icon-message-outlined />
		</a-badge>
	</div>
	<a-dropdown class="user panel-item" :trigger="['click']">
		<div class="user-avatar">
			<a-avatar size="default" :style="{ verticalAlign: 'middle' }" :gap="10">{{ userNameF }}</a-avatar>
			<label>{{ userName || '管理员' }}</label>
			<a-icon-down-outlined :style="{'font-size': '14px'}" />
		</div>
		<template #overlay>
			<a-menu @click="handleUser">
				<a-menu-item key="uc">帐号信息</a-menu-item>
				<a-menu-item key="clearCache">清除缓存</a-menu-item>
				<a-menu-item key="outLogin">退出登录</a-menu-item>
			</a-menu>
		</template>
	</a-dropdown>
</div>
<a-modal v-model:open="searchVisible" title="搜索"><search @success="searchVisible=false"></search></a-modal>

</template>

<script>
import search from './search.vue'

export default {
	components: {
		search
	},
	data(){
		return {
				userName: "",
				userNameF: "",
				avatar: '',
				searchVisible: false,
				tasksVisible: false,
				msg: false,
				msgList: []
		}
	},
	created(){
		var userInfo = this.$TOOL.data.get("USER_INFO")
		this.userName = userInfo.nickname || userInfo.username
		this.userNameF = this.userName?.substring(0,1)
		this.avatar = userInfo.avatar
	},
	methods:{
		handleUser(e){
			if(e.key == "uc"){
				this.$router.push({path: '/ucenter'});
			}
			if(e.key == "cmd"){
				this.$router.push({path: '/cmd'});
			}
			if(e.key == "clearCache"){
				this.$confirm({
					title: "提示",
					content: "清除缓存会将系统初始化，包括登录状态、主题、语言设置等，是否继续？",
					onOk: async () => {
						let res = await this.$API.system.clearcache.post()
						if(res.code == 1){
							this.$TOOL.data.clear()
							this.$router.replace({path: '/login'})
							this.$message.success('清除缓存成功！')
						}else{
							this.$message.error(res.message)
						}
					},
					onCancel() {},
				})
			}
			if(e.key == "outLogin"){
				this.$confirm({
					title: "提示",
					content: "确认是否退出当前用户？",
					onOk: async () => {
						this.$TOOL.data.remove('TOKEN')
						this.$router.replace({path: '/login'})
					},
					onCancel() {},
				})
			}
		},
		search(){
			this.searchVisible = true
		},
		screen(){
			var element = document.documentElement;
			this.$TOOL.screen(element)
		},
		tasks(){},
		showMsg(){}
	}
}
</script>

<style scoped>
.user-bar {display: flex;align-items: center;height: 100%;}
.user-bar .panel-item {padding: 0 10px;cursor: pointer;height: 100%;display: flex;align-items: center;}
.user-bar .panel-item i, .user-bar .panel-item .anticon {font-size: 16px;}
.user-bar .panel-item:hover {background: rgba(0, 0, 0, 0.1);}
.user-bar .user-avatar {height:49px;display: flex;align-items: center;}
.user-bar .user-avatar label {display: inline-block;margin-left:5px;font-size: 12px;cursor:pointer;}

.msg-list li {border-top:1px solid #eee;}
.msg-list li a {display: flex;padding:20px;}
.msg-list li a:hover {background: #ecf5ff;}
.msg-list__icon {width: 40px;margin-right: 15px;}
.msg-list__main {flex: 1;}
.msg-list__main h2 {font-size: 15px;font-weight: normal;color: #333;}
.msg-list__main p {font-size: 12px;color: #999;line-height: 1.8;margin-top: 5px;}
.msg-list__time {width: 100px;text-align: right;color: #999;}

.dark .msg-list__main h2 {color: #d0d0d0;}
.dark .msg-list li {border-top:1px solid #363636;}
.dark .msg-list li a:hover {background: #383838;}
</style>
