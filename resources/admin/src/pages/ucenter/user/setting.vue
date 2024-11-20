<template>
<a-card>
	<template #title>
		<component :is="icon" />
		<span style="padding-left: 5px;">{{title}}</span>
	</template>
	<sent-form v-model="form" :fields="fields" :apiObj="apiObj" @onSuccess="onSuccess" />
</a-card>
</template>

<script>
export default {
	name: 'setting',
	props: {
		icon: {
			type: String,
			default: 'a-icon-setting'
		},
		title: {
			type: String,
			default: '个人设置'
		}
	},
	data(){
		return {
			form: {},
			fields: [],
			apiObj: this.$API.auth.user.setting,
			colorList: ['#409EFF', '#009688', '#536dfe', '#ff5c93', '#c62f2f', '#fd726d'],
			config: {
				lang: this.$TOOL.data.get('APP_LANG') || this.$CONFIG.LANG,
				dark: this.$TOOL.data.get('APP_DARK') || false,
				colorPrimary: this.$TOOL.data.get('APP_COLOR') || this.$CONFIG.COLOR || '#409EFF'
			}
		}
	},
	watch:{
		'config.dark'(val){
			if(val){
				document.documentElement.classList.add("dark")
				this.$TOOL.data.set("APP_DARK", val)
			}else{
				document.documentElement.classList.remove("dark")
				this.$TOOL.data.remove("APP_DARK")
			}
		},
		'config.lang'(val){
			this.$i18n.locale = val
			this.$TOOL.data.set("APP_LANG", val);
		},
		'config.colorPrimary'(val){
			document.documentElement.style.setProperty('--el-color-primary', val);
			for (let i = 1; i <= 9; i++) {
				document.documentElement.style.setProperty(`--el-color-primary-light-${i}`, colorTool.lighten(val,i/10));
			}
			for (let i = 1; i <= 9; i++) {
				document.documentElement.style.setProperty(`--el-color-primary-dark-${i}`, colorTool.darken(val,i/10));
			}
			this.$TOOL.data.set("APP_COLOR", val);
		}
	},
	mounted(){
	},
	methods:{
		onSuccess(){
		}
	}
}
</script>

<style scoped>
</style>
