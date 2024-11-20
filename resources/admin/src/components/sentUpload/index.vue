<template>
<a-upload
	ref="upload"
	name="file"
	v-model:file-list="fileList"
	list-type="picture-card"
	:max-count="multiple ? limit : 1"
	:multiple="multiple"
	:showUploadList="multiple ? true : true"
	:customRequest="request"
	@preview="handlePreview"
	@change="handleChange"
	@remove="handleRemove"
	:before-upload="beforeUpload"
	:disabled="disabled"
>
	<div v-if="multiple || (!multiple && fileList.length == 0)">
		<a-icon-loading-outlined v-if="loading"></a-icon-loading-outlined>
		<a-icon-plus-outlined v-else></a-icon-plus-outlined>
		<div class="ant-upload-text">{{title}}</div>
	</div>
</a-upload>
<a-modal :open="previewVisible" title="图片预览" :footer="null" @cancel="handleCancel">
	<img style="width: 100%" :src="previewImage" />
</a-modal>
</template>

<script>
import config from "@/config/upload"

export default {
	name: 'upload-image',
	props:{
		modelValue: {
			type: [String, Array],
			default: ''
		},
		title: {
			type: String,
			default: '图片上传'
		},
		multiple: {
			type: Boolean,
			default: true
		},
		limit: {
			type: Number,
			default: 2
		},
		maxSize: {
			type: Number,
			default: config.maxSize
		},
		disabled: {
			type: Boolean,
			default: false
		}
	},
	emits: ['update:modelValue'],
	data(){
		return {
			fileList: [],
			defaultValue: null,
			loading: false,
			previewVisible: false,
			previewImage: ''
		}
	},
	watch:{
		modelValue: {
			handler(val){
				if(this.multiple){
					if(val != null && val.length > 0){
						this.fileList = val.map((item, index) => {
							return {uid: this.getId(5), name: item, status: 'done', url: item, response: item}
						})
					}else{
						this.fileList = []
					}
				}else{
					if(val !== null && val != ''){
						this.fileList = [{uid: 1, name: val, status: 'done', url: val, response: val}]
					}
				}
			},
			immediate: true,
			deep: true
		},
		defaultValue: {
			handler(val){
				this.$emit('update:modelValue', val)
			},
			deep: true
		}
	},
	mounted(){
	},
	methods:{
		getId(length){
			return Number(Math.random().toString().substr(3, length) + Date.now()).toString(36)
		},
		async handlePreview(file){
			if (!file.url && !file.preview) {
				file.preview = await this.getBase64(file.originFileObj)
			}
			this.previewImage = file.url || file.preview
			this.previewVisible = true
		},
		handleCancel(){
			this.previewVisible = false
		},
		handleChange({file, fileList}){
			this.fileList = fileList
		},
		handleRemove(file){
			this.fileList = this.fileList.filter(item => item.uid !== file.uid)
			if(this.multiple){
				this.defaultValue = this.fileList.map(item => item.response)
			}else{
				this.defaultValue = ''
			}
			return true
		},
		beforeUpload(file){
			const isJpgOrPng = file.type === 'image/jpeg' || file.type === 'image/png';
			if (!isJpgOrPng) {
				this.$message.error('上传图片只能是 JPG/PNG 格式!');
			}
			const isLt2M = file.size / 1024 / 1024 < this.maxSize;
			if (!isLt2M) {
				this.$message.error('上传图片大小不能超过 '+this.maxSize+'!');
			}
			return isJpgOrPng && isLt2M
		},
		request(param){
			var apiObj = config.apiObj;
			if(this.apiObj){
				apiObj = this.apiObj;
			}
			const data = new FormData();
			data.append(param.filename, param.file);
			for (const key in param.data) {
				data.append(key, param.data[key]);
			}
			apiObj.post(data, {
				onUploadProgress: e => {
					const complete = parseInt(((e.loaded / e.total) * 100) | 0, 10)
					param.onProgress({percent: complete})
				}
			}).then(res => {
				var response = config.parseData(res);
				if(response.code == config.successCode){
					if(this.multiple){
						if(this.defaultValue == null){
							this.defaultValue = []
						}
						this.defaultValue.push(response.src)
					}else{
						this.defaultValue = response.src
					}
					param.onSuccess(response.src)
				}else{
					param.onError(response.message)
				}
			}).catch(err => {
				param.onError(err)
				this.$message.error(err)
			})
		},
		getBase64(file){
			return new Promise((resolve, reject) => {
				const reader = new FileReader()
				reader.readAsDataURL(file)
				reader.onload = () => resolve(reader.result)
				reader.onerror = error => reject(error)
			});
		}
	}
}
</script>

<style scoped>
.ant-upload-select-picture-card .anticon {
  font-size: 32px;
  color: #999;
}

.ant-upload-select-picture-card .ant-upload-text {
  margin-top: 8px;
  color: #666;
}
.sc-upload-image{width: 100%; height: 100%; object-fit: contain; display: block; position: static;}
</style>
