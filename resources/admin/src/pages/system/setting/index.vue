<template>
<a-tabs v-model:activeKey="activeName" :tab-position="'top'" :style="{backgroundColor: '#ffffff', padding: '10px', margin: '10px', borderRadius: '4px'}">
	<template #rightExtra>
		<a-button type="primary" @click="addConfig" :style="{width: '100%'}"> <a-icon-plus-outlined /> 添加</a-button>
	</template>
	<a-tab-pane :key="item.values" :tab="item.title" v-for="(item, index) in configGroup" :style="{padding: '10px'}">
		<a-form :model="form" :label-col="{span: 4}" :wrapper-col="{span: 20}">
			<a-row :gutter="24">
				<template v-for="(item, index) in formField" :key="index">
					<a-col :span="22" :style="{marginBottom: '10px'}">
						<a-form-item :label="item.title" :name="item.name" :rules="item.rules" :style="{marginBottom: '0px'}">
							<a-input v-if="item.type == 'string'" v-model:value="form[item.name]" :placeholder="'请输入'+item.title" />
							<s-upload v-if="item.type == 'image'" v-model="form[item.name]" :title="item.title" />
							<a-radio-group v-if="item.type == 'radio'" v-model:value="form[item.name]" :disabled="item.disabled">
								<a-radio-button v-for="(option, i) in item.options?.options" :key="i" :value="option.value">{{ option.label }}</a-radio-button>
							</a-radio-group>
						</a-form-item>
					</a-col>
					<a-col :span="2">
						<a-space size="middle">
							<a-typography-link @click="table_edit(item)"><a-icon-edit-outlined /></a-typography-link>
							<a-typography-link @click="table_del(item, index)" type="danger"><a-icon-delete-outlined /></a-typography-link>
						</a-space>
					</a-col>
				</template>
				<a-col :span="22">
					<a-form-item :wrapper-col="{ offset: 4, span: 20 }">
						<a-button type="primary" :loading="loading" @click="handleSubmit">{{ $t('form.submit') }}</a-button>
					</a-form-item>
				</a-col>
			</a-row>
		</a-form>
	</a-tab-pane>
</a-tabs>
<save v-if="dialog.save" ref="saveDialog" @success="getConfigField" @closed="dialog.save = false" />
</template>

<script>
import save from './save'

export default {
	name: 'system.setting',
	components: { save },
	data(){
		return {
			dialog: {save: false},
			activeName: 'system',
			loading: false,
			form: {},
			formField: [],
			configGroup: this.$TOOL.data.get('cache_setting_group'),
		}
	},
	watch: {
		configGroup: {
			handler(val) {
				if(val && val.length > 0){
					this.activeName = val[0].values
				}
			},
			deep: true,
			immediate: true
		},
		activeName: {
			handler(val) {
				this.getConfigField()
				this.$nextTick(() => {
					this.getConfigList()
				})
			},
			deep: true,
			immediate: true
		}
	},
	mounted(){
	},
	methods:{
		async getConfigList(){
			let res = await this.$API.system.setting.list.get()
			if(res.code == 1){
				this.form = res.data;
				this.$TOOL.data.set('cache_config', res.data)
			}
		},
		async getConfigField(){
			this.dialog.save = false
			this.loading = true
			let res = await this.$API.system.setting.fields.get({group_name: this.activeName});
			if(res.code == 1){
				// this.formConfig.formItems = res.data;
				this.formField = res.data;
				this.loading = false
			}
		},
		async handleSubmit(){
			this.loading = true
			let res = await this.$API.system.setting.save.post(this.form)
			if(res.code == 1){
				this.$message.success(res.message);
				this.getConfigList()
				this.loading = false
			}else{
				this.$message.error(res.message);
			}
		},
		handleClick(e){
		},
		addConfig(){
			this.dialog.save = true
			this.$nextTick(() => {
				this.$refs.saveDialog.open('add').setData({group: this.activeName})
			})
		},
		table_edit(row){
			this.dialog.save = true
			this.$nextTick(() => {
				this.$refs.saveDialog.open('edit').setData(row)
			})
		},
		table_del(row, index){
			this.setting.splice(index, 1)
		},
	}
}
</script>

<style scoped>
.ant-col .ant-space{display: none;}
.ant-col:hover .ant-space{display: inline-flex;}
</style>
