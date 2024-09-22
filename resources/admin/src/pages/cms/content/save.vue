<template>
<el-drawer :title="titleMap[mode]" v-model="visible" size="80%" destroy-on-close :close-on-click-modal="false" @closed="$emit('closed')">
	<el-main>
		<el-form ref="dialogForm" :model="form" :rules="rules" label-width="120px">
			<el-form-item label="栏目选择" prop="category_id">
				<el-tree-select v-model="form.category_id" :data="categoryList" check-strictly :render-after-expand="false" :props="{label: 'title', value: 'id', children: 'children'}" clearable style="width: 240px" />
			</el-form-item>
			<template v-for="(item, index) in fields" :key="index">
			<el-form-item :label="item.title" :prop="item.name">
				<el-input v-model="form[item.name]" :placeholder="'请输入'+item.title" v-if="['string'].includes(item.type)" />
				<el-input type="textarea" v-model="form[item.name]" :placeholder="'请输入'+item.title" v-if="['text'].includes(item.type)" />
				<sc-upload v-model="form[item.name]" v-if="['image'].includes(item.type)" :title="item.title" />
				<sc-editor v-model="form[item.name]" v-if="['editor'].includes(item.type)" :placeholder="'请输入'+item.title" />
			</el-form-item>
			</template>
			<el-form-item label="状态" prop="status">
				<el-switch v-model="form.status" :active-value="1" :inactive-value="0"></el-switch>
			</el-form-item>
		</el-form>
	</el-main>
	<template #footer>
		<el-button type="primary" @click="onSubmit">确认提交</el-button>
	</template>
</el-drawer>
</template>

<script>
import scIconSelect from '@/components/scIconSelect'
import scEditor from '@/components/scEditor'

export default {
	emits: ['success', 'closed'],
	props: {
		fields: {
			type: Object,
			default: () => {}
		},
		category: {
			type: Object,
			default: () => {}
		},
		model: {
			type: String,
			default: ''
		}
	},
	components: {
		scIconSelect,
		scEditor
	},
	watch: {
		fields: {
			handler(val){
				val.map((item, index) => {
					if(item.required){
						this.rules[item.name] = [{required: true, message: '请输入'+item.title}]
					}
				})
			},
			immediate: true,
			deep: true
		},
		category: {
			handler(val){
				this.categoryList = val
			},
			immediate: true,
			deep: true
		},
		model: {
			handler(val){
				this.form.model = val
			},
			immediate: true,
			deep: true
		}
	},
	data() {
		return {
			mode: "add",
			titleMap: {
				add: '新增',
				edit: '编辑'
			},
			form: {},
			rules: {
				category_id: [{required: true, message: '请选择栏目'}]
			},
			modelList: [],
			categoryList: [],
			visible: false,
			isSaveing: false,
			cache: {}
		}
	},
	mounted() {
	},
	methods: {
		//显示
		open(mode='add'){
			this.mode = mode;
			this.visible = true;
			return this;
		},
		//表单提交方法
		onSubmit(){
			this.$refs.dialogForm.validate(async (valid) => {
				if (valid) {
					this.isSaveing = true;
					let res
					if(this.form.id){
						res = await this.$API.cms.content.edit.post(this.form);
					}else{
						res = await this.$API.cms.content.add.post(this.form);
					}

					this.isSaveing = false;
					if(res.code == 1){
						this.$emit('success', res.data)
						this.visible = false;
						this.$message.success("操作成功")
					}else{
						this.$message.error(res.message)
					}
				}
			})
		},
		//表单注入数据
		setData(data){
			this.loading = true
			Object.assign(this.form, data)
			if(this.mode){
				this.form.sort = 0
				this.form.status = 1
			}
		}
	}
}
</script>
