<template>
<div>
	<a-select v-bind="$attrs" style="width: 240px;" :showSearch="true">
		<a-select-option v-for="(item, index) in options" :key="index" :value="item.value">
			<component :is="item.value" />&nbsp;&nbsp;{{item.label}}
		</a-select-option>
	</a-select>
</div>
</template>

<script>
import * as AIcons from '@ant-design/icons-vue';

export default {
	data(){
		return {
			options: []
		}
	},
	mounted(){
		for(let icon in AIcons){
			if(['default', 'createFromIconfontCN', 'getTwoToneColor', 'setTwoToneColor'].includes(icon)){
				continue
			}
			this.options.push({
				value: 'AIcon'+icon,
				label: icon
			})
		}
	},
	methods:{
	}
}
</script>

<style scoped>
</style>
