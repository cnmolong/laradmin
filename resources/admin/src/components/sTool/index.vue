<template>
<a-layout-header class="admin-tools">
	<div class="left-panel">
		<template v-for="(item, index) in searchFields" :key="index">
			<template v-if="index <= 1">
				<a-input v-model:value="search[item.key]" :placeholder="'请输入'+item.title" :style="{width: item.width || '200px'}" v-if="item.type == 'string'" allowClear />
				<a-select v-model:value="search[item.key]" :placeholder="item.title" :style="{width: item.width || '200px'}" v-if="item.type == 'select'" allowClear>
					<a-select-option v-for="(item, index) in item.options" :key="index" :value="item.value">{{ item.label }}</a-select-option>
				</a-select>
				<s-select v-model:value="search[item.key]" :placeholder="item.title" :apiObj="item.apiObj" :dic="item.dic" :params="item.params" :multiple="item.multiple" v-if="item.type == 'sSelect'" allowClear />
				<s-select-tree v-model:value="search[item.key]" :placeholder="item.title" :apiObj="item.apiObj" :props="item.props" :multiple="item.multiple" v-if="item.type == 'sSelectTree'" style="width: 240px;" allowClear />
			</template>
		</template>
		<a-button-group>
			<a-button type="primary" @click="upsearch" v-if="searchFields.length > 0"><template #icon><a-icon-search-outlined /></template></a-button>
			<a-button type="primary" @click="moreSearch" danger v-if="searchFields.length > 1"><template #icon><a-icon-zoom-in-outlined /></template></a-button>
		</a-button-group>
	</div>
	<div class="right-panel">
		<a-button-group>
			<a-button :type="item.type" @click="actionClick(item, index)" v-for="(item, index) in actions"><template #icon><component :is="item.icon" /></template>{{ item.title }}</a-button>
			<sFileImport ref="import" v-if="file.import.apiObj" :apiObj="file.import.apiObj" :templateUrl="file.import.templateUrl" :tip="file.import.tip" :maxSize="file.import.maxSize" :formData="file.import.formData" />
			<sFileExport ref="export" v-if="file.export.apiObj" :apiObj="file.export.apiObj" />
		</a-button-group>
	</div>
</a-layout-header>
<template v-if="searchFields.length > 1">
	<a-drawer v-model:open="openMore" :title="$t('layout.more_search')">
		<a-form :label-col="{ span: 4 }" :wrapper-col="{ span: 20 }">
			<template v-for="(item, index) in searchFields" :key="index">
				<a-form-item :label="item.title">
					<template v-if="item.type == 'string'">
						<a-input v-model:value="search[item.key]" :placeholder="'请输入'+item.title" :style="{width: item.width || '100%'}" allowClear />
					</template>
					<template v-if="item.type == 'select'">
						<a-select v-model:value="search[item.key]" :placeholder="item.title" :style="{width: item.width || '100%'}" allowClear>
							<a-select-option v-for="(item, index) in item.options" :key="index" :value="item.value">{{ item.label }}</a-select-option>
						</a-select>
					</template>
					<template v-if="item.type == 'sSelect'">
						<s-select v-model:value="search[item.key]" :placeholder="item.title" :apiObj="item.apiObj" :dic="item.dic" :params="item.params" :multiple="item.multiple" allowClear />
					</template>
				</a-form-item>
			</template>
		</a-form>
		<template #footer>
			<div style="text-align: right;">
				<a-button-group>
					<a-button type="primary" @click="moreUpsearch">确定</a-button>
					<a-button @click="openMore = false">取消</a-button>
				</a-button-group>
			</div>
		</template>
	</a-drawer>
</template>
</template>

<script>
import sFileImport from '@/components/sFileImport'
import sFileExport from '@/components/sFileExport'

export default {
	emits: ['search', 'moreSearch', 'actionClick', 'update:modelValue'],
	props:{
		modelValue:{
			type: Object,
			default: () => {}
		},
		searchFields:{
			type: Array,
			default: () => []
		},
		actions:{
			type: Object,
			default: () => {}
		},
		file: {
			type: Object,
			default: () => {
				return {import: {}, export: {}}
			}
		}
	},
	components:{
		sFileImport,
		sFileExport
	},
	data(){
		return {
			search: {},
			openMore: false
		}
	},
	watch:{
		modelValue:{
			handler(val){
				this.search = val
			},
			immediate: true
		},
		search:{
			handler(val){
				this.$emit("update:modelValue", val)
			}
		}
	},
	mounted(){
	},
	methods:{
		upsearch(){
			this.$emit('search')
		},
		moreSearch(){
			this.openMore = true
		},
		moreUpsearch(){
			this.$emit('moreSearch', this.search)
			this.openMore = false
		},
		actionClick(){
			this.$emit('actionClick', arguments[0], arguments[1])
		}
	}
}
</script>

<style scoped>
.admin-tools{
	background-color: #ffffff; height: 50px; padding: 0 10px; display: flex; align-items: center; justify-content: space-between; box-sizing: border-box; line-height: normal; border-bottom: 1px solid #efefef;
}
.left-panel{display: flex; gap: 10px;}
</style>
