<template>
<div class="sc-select">
	<a-select v-bind="$attrs" :loading="loading" @dropdownVisibleChange="visibleChange">
		<a-select-option v-for="(item, index) in options" :key="index" :value="objValueType ? item : item[props.value]">
			<slot name="options" :data="item">{{ item[props.label] }}</slot>
		</a-select-option>
	</a-select>
</div>
</template>

<script>
import config from "@/config/select";

export default {
	props: {
		apiObj: { type: Object, default: () => {} },
		dic: { type: String, default: "" },
		data: { type: Array, default: () => [] },
		objValueType: { type: Boolean, default: false },
		params: { type: Object, default: () => ({}) },
		props: { type: Object, default: () => ({
			label: config.props.label,
			value: config.props.value
		}) }
	},
	data() {
		return {
			dicParams: this.params,
			loading: false,
			options: [],
			initloading: false
		}
	},
	watch: {
		data: {
			handler(val){
				this.options = val
			},
			immediate: true
		}
	},
	created() {
		//如果有默认值就去请求接口获取options
		if(this.hasValue() && (this.dic || this.apiObj)){
			this.initloading = true
			this.getRemoteData()
		}
	},
	methods: {
		//选项显示隐藏事件
		visibleChange(ispoen){
			if(ispoen && this.options.length==0 && (this.dic || this.apiObj)){
				this.getRemoteData()
			}
		},
		//获取数据
		async getRemoteData(){
			this.loading = true
			this.dicParams[config.request.name] = this.dic
			var res = {}
			if(this.apiObj){
				res = await this.apiObj.get(this.params)
			}else if(this.dic){
				res = await config.dicApiObj.get(this.params)
			}
			var response = config.parseData(res)
			this.options = response.data
			this.loading = false
			this.initloading = false
		},
		//判断是否有回显默认值
		hasValue(){
			if(Array.isArray(this.$attrs.value) && this.$attrs.value.length <= 0){
				return false
			}else if(this.$attrs.value){
				return true
			}else{
				return false
			}
		}
	}
}
</script>

<style scoped>
</style>
