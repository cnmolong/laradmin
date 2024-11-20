<template>
<a-drawer v-model:open="visiable" :title="$t('layout.theme_setting')">
	<a-form :label-col="{ span: 8 }" :wrapper-col="{ span: 16 }">
		<a-form-item :label="$t('user.nightmode')">
			<a-switch v-model:checked="dark" />
		</a-form-item>
		<a-form-item :label="$t('user.language')">
			<a-select v-model:value="lang">
				<a-select-option value="zh-cn">简体中文</a-select-option>
				<a-select-option value="en">English</a-select-option>
			</a-select>
		</a-form-item>
		<a-divider />
		<a-form-item label="主题颜色">
			<a-input type="color" v-model:value="colorPrimary" :presets="colorList" />
		</a-form-item>
		<a-divider />
		<a-form-item label="框架布局">
			<a-select v-model:value="layout" placeholder="请选择">
				<a-select-option :value="item.value" v-for="item in [{label: '默认', value: 'default'}, {label: '通栏', value: 'header'}, {label: '经典', value: 'menu'}, {label: '功能坞', value: 'dock'}]">{{item.label}}</a-select-option>
			</a-select>
		</a-form-item>
		<a-form-item label="折叠菜单">
			<a-switch v-model:checked="menuIsCollapse" />
		</a-form-item>
		<a-form-item label="标签栏">
			<a-switch v-model:checked="layoutTags" />
		</a-form-item>
		<a-divider />
	</a-form>
</a-drawer>
</template>

<script>
import colorTool from '@/utils/color'

export default {
	data(){
		return {
			visiable: false,
			layout: this.$store.state.global.layout,
			menuIsCollapse: this.$store.state.global.menuIsCollapse,
			layoutTags: this.$store.state.global.layoutTags,
			lang: this.$TOOL.data.get('APP_LANG') || this.$CONFIG.LANG,
			dark: this.$TOOL.data.get('APP_DARK') || false,
			colorList: ['#409EFF', '#009688', '#536dfe', '#ff5c93', '#c62f2f', '#fd726d'],
			colorPrimary: this.$TOOL.data.get('APP_COLOR') || this.$CONFIG.COLOR || '#409EFF'
		}
	},
	watch: {
		layout(val) {
			this.$store.commit("SET_layout", val)
		},
		menuIsCollapse(){
			this.$store.commit("TOGGLE_menuIsCollapse")
		},
		layoutTags(){
			this.$store.commit("TOGGLE_layoutTags")
		},
		dark(val){
			if(val){
				document.documentElement.classList.add("dark")
				this.$TOOL.data.set("APP_DARK", val)
			}else{
				document.documentElement.classList.remove("dark")
				this.$TOOL.data.remove("APP_DARK")
			}
		},
		lang(val){
			this.$i18n.locale = val
			this.$TOOL.data.set("APP_LANG", val);
		},
		colorPrimary(val){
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
	methods:{
		open(){
			this.visiable = true
		}
	}
}
</script>

<style scoped>
</style>