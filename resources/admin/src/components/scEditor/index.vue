<template>
<div>
	<ckeditor :editor="editor" v-model="editorData" :config="editorConfig" :disabled="disabled" @blur="onBlur" @focus="onFocus" style="height: 300px;"></ckeditor>
</div>
</template>

<script>
import CKEditor from '@ckeditor/ckeditor5-vue'
import Editor from 'tensent-ckeditor5'

export default {
	name: 'scCkeditor',
	props: {
		modelValue: {
			type: String,
			default: ''
		},
		placeholder: {
			type: String,
			default: '请输入……'
		},
		toolbar: {
			type: String,
			default: 'basic'
		},
		disabled: {
			type: Boolean,
			default: false
		}
	},
	components: {
		ckeditor: CKEditor.component
	},
	data(){
		return {
			editorData: '',
			editor: Editor,
			toolbars: {
				full: [
					'sourceEditing', 'undo', 'redo', 'heading', 'style',
					'|', 'superscript', 'subscript', 'removeFormat', 'bold', 'italic', 'underline', 'link', 'fontBackgroundColor', 'fontFamily', 'fontSize', 'fontColor',
					'|', 'numberedList', 'bulletedList', 'outdent', 'indent', 'alignment', 'todoList',
					'|', 'blockQuote', 'insertTable', 'imageInsert', 'mediaEmbed', 'highlight', 'horizontalLine', 'selectAll', 'showBlocks', 'specialCharacters', 'codeBlock', 'findAndReplace'
				],
				basic: [
					'sourceEditing', 'undo', 'redo', 'heading',
					'|', 'removeFormat', 'bold', 'italic', 'underline', 'link', 'fontBackgroundColor', 'fontFamily', 'fontSize', 'fontColor',
					'|', 'numberedList', 'bulletedList', 'outdent', 'indent', 'alignment', 'todoList',
					'|', 'insertTable', 'imageInsert', 'mediaEmbed'
				],
				simple: [
					'sourceEditing', 'undo', 'redo', 'heading',
					'|', 'removeFormat', 'bold', 'italic', 'underline', 'link', 'fontBackgroundColor', 'fontFamily', 'fontSize', 'fontColor',
					'|', 'insertTable', 'imageInsert', 'mediaEmbed'
				]
			},
			editorConfig: {
				toolbar: {shouldNotGroupWhenFull: true},
				placeholder: '',
				mediaEmbed: {
					previewsInData: true,
					providers: [
						{name: 'mp4', url: /\.(mp4|avi|mov|flv|wmv|mkv)$/i, html: match => {
								const url = match['input']
								return ('<video controls width="100%" height="100%" src="${url}"></video>')
							}
						}
					]
				},
				upload: {
					uploadUrl: this.$API.common.upload.url,
					withCredentials: false,
					headers: {
						Authorization: 'Bearer ' + this.$TOOL.data.get('TOKEN')
					}
				},
			}
		}
	},
	watch: {
		modelValue: {
			handler(newVal) {
				this.editorData = newVal
			},
			immediate: true,
			deep: true
		},
		placeholder: {
			handler(newVal) {
				this.editorConfig.placeholder = newVal
			},
			immediate: true,
			deep: true
		},
		toolbar: {
			handler(newVal) {
				this.editorConfig.toolbar.items = this.toolbars[newVal]
			},
			immediate: true,
			deep: true
		}
	},
	mounted() {
	},
	methods: {
		onBlur(event, editor) {
			this.editorData = this.editorData.replace(/<img[^>]*>/gi, (match) => {
				return match.replace(/width="[^"]*"/gi, '').replace(/height="[^"]*"/gi, '')
			})
			this.$emit('update:modelValue', this.editorData)
		},
		onFocus(event, editor) {
		}
	}
}
</script>

<style>
.ck-editor__editable { min-height: 200px; width: 100%; }
</style>
