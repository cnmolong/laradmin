<template>
<div style="border: 1px solid #ccc">
	<Toolbar
	style="border-bottom: 1px solid #ccc"
	:editor="editorRef"
	:defaultConfig="toolbarConfig"
	:mode="mode"
	/>
	<Editor
	style="height: 500px; overflow-y: hidden;"
	v-model="defaultContent"
	:defaultConfig="editorConfig"
	:mode="mode"
	@onCreated="handleCreated"
	/>
</div>
</template>

<script>
import '@wangeditor/editor/dist/css/style.css'
import { shallowRef } from 'vue'
import { Editor, Toolbar } from '@wangeditor/editor-for-vue'

export default {
	name: 'Editor',
	props: {
		modelValue: {
			type: String,
			default: ''
		},
		placeholder: {
			type: String,
			default: '请输入……'
		},
		disabled: {
			type: Boolean,
			default: false
		}
	},
	components: { Editor, Toolbar },
	watch:{
		modelValue: {
			handler(newVal) {
				this.defaultContent = newVal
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
	},
	data(){
		return {
			editorRef: shallowRef(),
			defaultContent: '',
			mode: 'default',
			toolbarConfig: {
				// toolbarKeys: [ 'head', 'bold', 'fontSize', 'italic', 'underline', 'strikeThrough', 'indent', 'lineHeight', 'foreColor', 'backColor', 'link', 'list', 'justify', 'quote', 'emoticon', 'image', 'table', 'codeBlock', 'splitLine', 'undo', 'redo' ],
			},
			editorConfig: {
				placeholder: '请输入内容',
				onchange: (editor) => {
					this.defaultContent = editor.getHtml()
				}
			},
		}
	},
	mounted(){
	},
	methods:{
		handleCreated(editor){
			this.editorRef = editor
		}
	},
	beforeDestroy(){
	}
}
</script>

<style scoped>
</style>
