<template>
<a-config-provider :locale="locale" :theme="theme" :componentSize="componentSize" :getPopupContainer="getPopupContainer">
	<router-view />
</a-config-provider>
</template>

<script>
import dayjs from 'dayjs';
import 'dayjs/locale/zh-cn';
dayjs.locale('zh-cn');

export default{
	data(){
		return {
			theme: {
				token: {
					// borderRadius: 5,
					// paddingLG: 10,
					// padding: 10,
					// paddingSM: 6,
					// paddingXS: 5,
				},
				components: {
				}
			},
			componentSize: 'middle'
		}
	},
	computed: {
		locale(){
			return this.$i18n.messages[this.$i18n.locale].a
		},
	},
	mounted(){
	},
	methods: {
		getPopupContainer(el, dialogContext) {
			if (dialogContext) {
				return dialogContext.getDialogWrap();
			} else {
				return document.body;
			}
		}
	}
}
</script>

<style lang="scss">
@import "@/assets/style/global.scss";
</style>
