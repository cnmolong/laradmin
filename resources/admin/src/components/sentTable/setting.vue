<template>
<a-space>
	<div @click="refresh"><a-icon-sync-outlined /></div>
	<a-popover placement="topRight" arrow>
		<a-icon-control-outlined />
		<template #content>
			<a-form>
				<a-form-item label="表格尺寸">
					<a-radio-group v-model:value="config.size">
						<a-radio-button value="small">小</a-radio-button>
						<a-radio-button value="middle">中</a-radio-button>
						<a-radio-button value="large">大</a-radio-button>
					</a-radio-group>
				</a-form-item>
				<a-form-item label="表格样式">
					<a-checkbox v-model:checked="config.border">边框</a-checkbox>
					<a-checkbox v-model:checked="config.stripe">斑马纹</a-checkbox>
				</a-form-item>
			</a-form>
		</template>
	</a-popover>
	<a-popover placement="topRight" arrow>
		<a-icon-setting-outlined />
		<template #content>
			<a-flex gap="middle" vertical>
			<a-flex v-for="(item, index) in column" :key="index" justify="space-between" :gap="60">
				<a-flex :gap="10">
					<AIconDragOutlined />
					<a-checkbox v-model:checked="item.checked" :value="item.dataIndex">{{item.title}}</a-checkbox>
				</a-flex>
				<a-flex>
					<AIconVerticalRightOutlined :class="{ active: item.fixed === 'left' }" @click="handleColumnFixed(item, 'left')" />
					<AIconVerticalLeftOutlined :class="{ active: item.fixed === 'right' }" @click="handleColumnFixed(item, 'right')" />
				</a-flex>
			</a-flex>
			</a-flex>
		</template>
	</a-popover>
</a-space>
</template>

<script>
export default {
	props:{
		config: { type: Object, default: () => {} },
		column: { type: Array, default: () => [] },
	},
	data(){
		return {
			userColumn: []
		}
	},
	watch:{
		column:{
			handler(val){
				val.map(item => {
					item.hide = item.hide || false
					item.fixed = item.fixed || false
					item.checked = !item.hide
					this.userColumn.push(item)
				})
			},
			deep: true
		}
	},
	mounted(){
	},
	methods:{
		refresh(){
			this.$emit('refresh')
		},
		handleColumnFixed(item, type){
			item.fixed = type
		}
	}
}
</script>

<style scoped>
</style>
