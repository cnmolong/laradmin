<template>
	<a-button type="primary" @click="open"><AIconCloudUploadOutlined /></a-button>
	<a-modal v-model:open="dialog" title="导入" :width="550" :footer="null" :maskClosable="false" destroyOnClose>
		<a-upload-dragger
			name="file"
			:showUploadList="false"
			:beforeUpload="before"
			:customRequest="request"
		>
			<p class="ant-upload-drag-icon">
			<a-icon-inbox-outlined />
			</p>
			<p class="ant-upload-text">将文件拖到此处或 <em>点击选择文件上传</em></p>
			<p class="ant-upload-hint">请上传小于或等于 {{maxSize}}M 的 {{accept}} 格式文件</p>
		</a-upload-dragger>
		<a-typography-link :href="templateUrl" target="_blank">下载导入模板</a-typography-link>
	</a-modal>
</template>

<script>
export default {
	props:{
		apiObj:{
			type: Object,
			default: () => {}
		},
		data: { type: Object, default: () => {} },
		accept: { type: String, default: ".xls, .xlsx" },
		maxSize: { type: Number, default: 10 },
		tip: { type: String, default: "" },
		templateUrl: { type: String, default: "" }
	},
	data(){
		return {
			dialog: false,
			loading: false,
			percentage: 0,
			formData: {}
		}
	},
	mounted(){
	},
	methods:{
		open(){
			this.dialog = true
			this.formData = {}
		},
		close(){
			this.dialog = false
		},
		before(file){
			const maxSize = file.size / 1024 / 1024 < this.maxSize;
			if (!maxSize) {
				this.$message.warning(`上传文件大小不能超过 ${this.maxSize}MB!`);
				return false;
			}
			this.loading = true
		},
		progress(e){
			this.percentage = e.percent
		},
		success(res, file){
			this.$refs.uploader.handleRemove(file)
			this.$refs.uploader.clearFiles()
			this.loading = false
			this.percentage = 0
			this.$emit('success', res, this.close)
		},
		error(err){
			this.loading = false
			this.percentage = 0
			this.$notify.error({
				title: '上传文件未成功',
				message: err
			})
		},
		request(param){
			Object.assign(param.data, this.formData)
			const data = new FormData();
			data.append(param.filename, param.file);
			for (const key in param.data) {
				data.append(key, param.data[key]);
			}
			this.apiObj.post(data, {
				onUploadProgress: e => {
					const complete = parseInt(((e.loaded / e.total) * 100) | 0, 10)
					param.onProgress({percent: complete})
				}
			}).then(res => {
				if(res.code == 1){
					param.onSuccess(res)
					this.$message.success(res.message)
				}else{
					this.$message.error(res.message)
					param.onError(res.message)
				}
			}).catch(err => {
				param.onError(err)
			})
		}
	}
}
</script>

<style scoped>
</style>
